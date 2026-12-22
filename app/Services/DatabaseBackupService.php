<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PDO;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Process;

class DatabaseBackupService
{
    protected ?string $customBackupDirectory = null;

    /**
     * Override backup directory (useful for test isolation).
     */
    public function setBackupDirectory(?string $directory): self
    {
        $this->customBackupDirectory = $directory;

        return $this;
    }

    /**
     * Get the directory path where database backups are securely stored.
     */
    public function getBackupDirectory(): string
    {
        $path = $this->customBackupDirectory ?: storage_path('app/private/backups');

        if (! File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true, true);
        }

        return $path;
    }

    /**
     * Locate mysqldump binary on the system.
     */
    public function findMysqldumpPath(): ?string
    {
        $configuredPath = config('database.connections.mysql.dump.dump_binary_path')
            ?: env('MYSQLDUMP_PATH');

        if ($configuredPath && File::isExecutable($configuredPath)) {
            return $configuredPath;
        }

        $candidates = [
            'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
            'C:\\Program Files\\MySQL\\MySQL Server 8.4\\bin\\mysqldump.exe',
            'C:\\Program Files\\MySQL\\MySQL Workbench 8.0\\mysqldump.exe',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\laragon\\bin\\mysql\\current\\bin\\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
            '/usr/local/mysql/bin/mysqldump',
        ];

        foreach ($candidates as $candidate) {
            if (File::exists($candidate)) {
                return $candidate;
            }
        }

        // Try searching PATH
        $command = PHP_OS_FAMILY === 'Windows' ? 'where.exe mysqldump' : 'which mysqldump';
        try {
            $process = Process::fromShellCommandline($command);
            $process->run();
            if ($process->isSuccessful()) {
                $output = trim(explode("\n", trim($process->getOutput()))[0] ?? '');
                if ($output && File::exists($output)) {
                    return $output;
                }
            }
        } catch (Exception) {
            // Silently fall through
        }

        return null;
    }

    /**
     * Create a new database backup.
     *
     * @return array{
     *     filename: string,
     *     path: string,
     *     size_bytes: int,
     *     size_formatted: string,
     *     compressed: bool,
     *     method: string,
     *     sha256: string,
     *     tables_count: int,
     *     duration_seconds: float,
     *     created_at: string
     * }
     */
    public function createBackup(bool $compress = true, ?string $note = null, ?string $createdBy = null): array
    {
        $startTime = microtime(true);
        $directory = $this->getBackupDirectory();
        $connection = config('database.default', 'mysql');
        $database = (string) config("database.connections.{$connection}.database", 'database');
        $safeDatabase = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $database);
        $safeDatabase = trim(preg_replace('/_+/', '_', (string) $safeDatabase), '_');
        if (empty($safeDatabase)) {
            $safeDatabase = 'database';
        }

        $timestamp = now()->format('Y-m-d_H-i-s');
        $randomSuffix = Str::lower(Str::random(4));
        $baseFilename = "mff_{$safeDatabase}_{$timestamp}_{$randomSuffix}";
        $rawSqlPath = $directory.DIRECTORY_SEPARATOR."{$baseFilename}.sql";

        $methodUsed = 'mysqldump';
        $mysqldumpPath = $this->findMysqldumpPath();

        $dumpSuccess = false;
        if ($mysqldumpPath && $connection === 'mysql') {
            try {
                $dumpSuccess = $this->dumpWithMysqldump($mysqldumpPath, $connection, $rawSqlPath);
            } catch (Exception) {
                $dumpSuccess = false;
            }
        }

        if (! $dumpSuccess) {
            $methodUsed = 'php-pdo';
            $this->dumpWithPhpPdo($connection, $rawSqlPath);
        }

        $finalPath = $rawSqlPath;
        $finalFilename = "{$baseFilename}.sql";
        $isCompressed = false;

        if ($compress && extension_loaded('zlib')) {
            $gzPath = $directory.DIRECTORY_SEPARATOR."{$baseFilename}.sql.gz";
            $this->compressFile($rawSqlPath, $gzPath);
            File::delete($rawSqlPath);
            $finalPath = $gzPath;
            $finalFilename = "{$baseFilename}.sql.gz";
            $isCompressed = true;
        }

        $sizeBytes = (int) File::size($finalPath);
        $sha256 = hash_file('sha256', $finalPath);
        $duration = round(microtime(true) - $startTime, 2);
        $tablesCount = $this->getTablesCount($connection);

        $metadata = [
            'filename' => $finalFilename,
            'path' => $finalPath,
            'size_bytes' => $sizeBytes,
            'size_formatted' => $this->formatBytes($sizeBytes),
            'compressed' => $isCompressed,
            'method' => $methodUsed,
            'sha256' => $sha256,
            'tables_count' => $tablesCount,
            'duration_seconds' => $duration,
            'database' => $database,
            'connection' => $connection,
            'note' => $note,
            'created_by' => $createdBy ?: (auth()->user()?->name ?? 'System CLI'),
            'created_at' => now()->toIso8601String(),
        ];

        // Save companion metadata file for fast listing without re-reading huge hashes
        $metaPath = $directory.DIRECTORY_SEPARATOR."{$finalFilename}.meta.json";
        File::put($metaPath, json_encode($metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $metadata;
    }

    /**
     * Dump database using the native mysqldump binary.
     */
    protected function dumpWithMysqldump(string $binaryPath, string $connection, string $outputPath): bool
    {
        $dbConfig = config("database.connections.{$connection}", []);
        $host = (string) ($dbConfig['host'] ?? '127.0.0.1');
        $port = (string) ($dbConfig['port'] ?? 3306);
        $database = (string) ($dbConfig['database'] ?? '');
        $username = (string) ($dbConfig['username'] ?? 'root');
        $password = (string) ($dbConfig['password'] ?? '');

        // Create temporary option file for security (avoids password in command line/process listing)
        $tempCnf = tempnam(sys_get_temp_dir(), 'mff_my_');
        $cnfContent = "[client]\nuser = \"{$username}\"\nhost = \"{$host}\"\nport = \"{$port}\"\n";
        if ($password !== '') {
            $cnfContent .= "password = \"{$password}\"\n";
        }
        File::put($tempCnf, $cnfContent);

        try {
            $command = [
                $binaryPath,
                "--defaults-extra-file={$tempCnf}",
                '--default-character-set=utf8mb4',
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                $database,
            ];

            $process = new Process($command);
            $process->setTimeout(300);

            $fileHandle = fopen($outputPath, 'wb');
            if (! $fileHandle) {
                return false;
            }

            $process->run(function ($type, $buffer) use ($fileHandle) {
                if ($type === Process::OUT) {
                    fwrite($fileHandle, $buffer);
                }
            });

            fclose($fileHandle);

            return $process->isSuccessful() && File::exists($outputPath) && File::size($outputPath) > 0;
        } finally {
            if (File::exists($tempCnf)) {
                File::delete($tempCnf);
            }
        }
    }

    /**
     * Fallback database dumper using pure PHP PDO connection.
     */
    protected function dumpWithPhpPdo(string $connection, string $outputPath): void
    {
        $fileHandle = fopen($outputPath, 'wb');
        if (! $fileHandle) {
            throw new Exception("Unable to open output file for database backup: {$outputPath}");
        }

        $pdo = DB::connection($connection)->getPdo();
        $database = config("database.connections.{$connection}.database");
        $driver = config("database.connections.{$connection}.driver", 'mysql');

        fwrite($fileHandle, "-- ============================================================\n");
        fwrite($fileHandle, "-- Mehnaz Fatima Foundation Database Backup\n");
        fwrite($fileHandle, "-- Database: {$database}\n");
        fwrite($fileHandle, '-- Generated At: '.now()->toRfc2822String()."\n");
        fwrite($fileHandle, "-- Engine: Laravel Pure PDO Dumper ({$driver})\n");
        fwrite($fileHandle, "-- ============================================================\n\n");

        if ($driver === 'sqlite') {
            fwrite($fileHandle, "PRAGMA foreign_keys = OFF;\n\n");

            $tablesStatement = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' AND sql IS NOT NULL");
            $tables = $tablesStatement->fetchAll(PDO::FETCH_ASSOC);

            foreach ($tables as $tableInfo) {
                $table = $tableInfo['name'];
                $escapedTable = '"'.str_replace('"', '""', $table).'"';

                fwrite($fileHandle, "-- ------------------------------------------------------------\n");
                fwrite($fileHandle, "-- Table structure for table {$escapedTable}\n");
                fwrite($fileHandle, "-- ------------------------------------------------------------\n");
                fwrite($fileHandle, "DROP TABLE IF EXISTS {$escapedTable};\n");
                fwrite($fileHandle, $tableInfo['sql'].";\n\n");

                fwrite($fileHandle, "-- ------------------------------------------------------------\n");
                fwrite($fileHandle, "-- Records of {$escapedTable}\n");
                fwrite($fileHandle, "-- ------------------------------------------------------------\n");

                $countStmt = $pdo->query("SELECT COUNT(*) FROM {$escapedTable}");
                $totalRows = (int) $countStmt->fetchColumn();

                if ($totalRows > 0) {
                    $batchSize = 250;
                    $offset = 0;

                    while ($offset < $totalRows) {
                        $rowsStmt = $pdo->query("SELECT * FROM {$escapedTable} LIMIT {$batchSize} OFFSET {$offset}");
                        $rows = $rowsStmt->fetchAll(PDO::FETCH_ASSOC);

                        if (empty($rows)) {
                            break;
                        }

                        $columns = array_keys($rows[0]);
                        $quotedCols = array_map(fn ($c) => '"'.str_replace('"', '""', $c).'"', $columns);
                        $insertPrefix = "INSERT INTO {$escapedTable} (".implode(', ', $quotedCols).') VALUES';

                        $valueLines = [];
                        foreach ($rows as $row) {
                            $values = [];
                            foreach ($row as $val) {
                                if ($val === null) {
                                    $values[] = 'NULL';
                                } elseif (is_numeric($val) && ! is_string($val)) {
                                    $values[] = $val;
                                } else {
                                    $values[] = $pdo->quote((string) $val);
                                }
                            }
                            $valueLines[] = '('.implode(', ', $values).')';
                        }

                        fwrite($fileHandle, $insertPrefix."\n".implode(",\n", $valueLines).";\n");
                        $offset += $batchSize;
                    }

                    fwrite($fileHandle, "\n");
                }
            }

            fwrite($fileHandle, "PRAGMA foreign_keys = ON;\n");
            fwrite($fileHandle, "-- End of backup\n");
            fclose($fileHandle);

            return;
        }

        fwrite($fileHandle, "SET NAMES utf8mb4;\n");
        fwrite($fileHandle, "SET FOREIGN_KEY_CHECKS = 0;\n");
        fwrite($fileHandle, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
        fwrite($fileHandle, "SET time_zone = \"+00:00\";\n\n");

        $tablesStatement = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
        $tables = $tablesStatement->fetchAll(PDO::FETCH_COLUMN, 0);

        foreach ($tables as $table) {
            $escapedTable = '`'.str_replace('`', '``', $table).'`';

            fwrite($fileHandle, "-- ------------------------------------------------------------\n");
            fwrite($fileHandle, "-- Table structure for table {$escapedTable}\n");
            fwrite($fileHandle, "-- ------------------------------------------------------------\n");
            fwrite($fileHandle, "DROP TABLE IF EXISTS {$escapedTable};\n");

            $createStmt = $pdo->query("SHOW CREATE TABLE {$escapedTable}");
            $createRow = $createStmt->fetch(PDO::FETCH_NUM);
            if (! empty($createRow[1])) {
                fwrite($fileHandle, $createRow[1].";\n\n");
            }

            // Dump rows in batches
            fwrite($fileHandle, "-- ------------------------------------------------------------\n");
            fwrite($fileHandle, "-- Records of {$escapedTable}\n");
            fwrite($fileHandle, "-- ------------------------------------------------------------\n");

            $countStmt = $pdo->query("SELECT COUNT(*) FROM {$escapedTable}");
            $totalRows = (int) $countStmt->fetchColumn();

            if ($totalRows > 0) {
                $batchSize = 250;
                $offset = 0;

                while ($offset < $totalRows) {
                    $rowsStmt = $pdo->query("SELECT * FROM {$escapedTable} LIMIT {$batchSize} OFFSET {$offset}");
                    $rows = $rowsStmt->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($rows)) {
                        break;
                    }

                    $columns = array_keys($rows[0]);
                    $quotedCols = array_map(fn ($c) => '`'.str_replace('`', '``', $c).'`', $columns);
                    $insertPrefix = "INSERT INTO {$escapedTable} (".implode(', ', $quotedCols).') VALUES';

                    $valueLines = [];
                    foreach ($rows as $row) {
                        $values = [];
                        foreach ($row as $val) {
                            if ($val === null) {
                                $values[] = 'NULL';
                            } elseif (is_numeric($val) && ! is_string($val)) {
                                $values[] = $val;
                            } else {
                                $values[] = $pdo->quote((string) $val);
                            }
                        }
                        $valueLines[] = '('.implode(', ', $values).')';
                    }

                    fwrite($fileHandle, $insertPrefix."\n".implode(",\n", $valueLines).";\n");
                    $offset += $batchSize;
                }

                fwrite($fileHandle, "\n");
            }
        }

        fwrite($fileHandle, "SET FOREIGN_KEY_CHECKS = 1;\n");
        fwrite($fileHandle, "-- End of backup\n");

        fclose($fileHandle);
    }

    /**
     * Compress a file using gzip streaming in chunks.
     */
    public function compressFile(string $sourcePath, string $destinationPath): void
    {
        $gz = gzopen($destinationPath, 'wb9');
        if (! $gz) {
            throw new Exception("Unable to open gzip destination: {$destinationPath}");
        }

        $fp = fopen($sourcePath, 'rb');
        if (! $fp) {
            gzclose($gz);
            throw new Exception("Unable to open source file for compression: {$sourcePath}");
        }

        while (! feof($fp)) {
            $buffer = fread($fp, 512 * 1024);
            if ($buffer !== false && $buffer !== '') {
                gzwrite($gz, $buffer);
            }
        }

        fclose($fp);
        gzclose($gz);
    }

    /**
     * Retrieve all existing backups sorted from newest to oldest.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getBackups(): Collection
    {
        $directory = $this->getBackupDirectory();
        $files = File::files($directory);

        $backups = collect();

        foreach ($files as $file) {
            $filename = $file->getFilename();

            // We only care about .sql and .sql.gz files
            if (str_ends_with($filename, '.meta.json') || (! str_ends_with($filename, '.sql') && ! str_ends_with($filename, '.sql.gz'))) {
                continue;
            }

            $metaPath = $directory.DIRECTORY_SEPARATOR."{$filename}.meta.json";
            $metadata = [];

            if (File::exists($metaPath)) {
                $decoded = json_decode((string) File::get($metaPath), true);
                if (is_array($decoded)) {
                    $metadata = $decoded;
                }
            }

            $sizeBytes = (int) $file->getSize();
            $mtime = $file->getMTime();
            $createdAt = $metadata['created_at'] ?? Carbon::createFromTimestamp($mtime)->toIso8601String();

            $backups->push([
                'filename' => $filename,
                'path' => $file->getPathname(),
                'size_bytes' => $sizeBytes,
                'size_formatted' => $this->formatBytes($sizeBytes),
                'compressed' => str_ends_with($filename, '.sql.gz'),
                'extension' => str_ends_with($filename, '.sql.gz') ? 'sql.gz' : 'sql',
                'method' => $metadata['method'] ?? 'unknown',
                'sha256' => $metadata['sha256'] ?? null,
                'tables_count' => $metadata['tables_count'] ?? null,
                'duration_seconds' => $metadata['duration_seconds'] ?? null,
                'database' => $metadata['database'] ?? config('database.connections.mysql.database', 'Database'),
                'note' => $metadata['note'] ?? null,
                'created_by' => $metadata['created_by'] ?? 'System',
                'created_at' => $createdAt,
                'created_at_human' => Carbon::parse($createdAt)->diffForHumans(),
                'timestamp' => Carbon::parse($createdAt)->timestamp,
            ]);
        }

        return $backups->sortByDesc('timestamp')->values();
    }

    /**
     * Download a backup file securely.
     */
    public function downloadBackup(string $filename): BinaryFileResponse
    {
        $cleanFilename = basename($filename);

        if (! preg_match('/^[a-zA-Z0-9_\-\.]+\.(sql|sql\.gz)$/', $cleanFilename)) {
            abort(400, 'Invalid backup filename.');
        }

        $fullPath = $this->getBackupDirectory().DIRECTORY_SEPARATOR.$cleanFilename;

        if (! File::exists($fullPath)) {
            abort(404, 'Backup file not found.');
        }

        return response()->download($fullPath, $cleanFilename, [
            'Content-Type' => str_ends_with($cleanFilename, '.gz') ? 'application/gzip' : 'application/sql',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Delete a backup file and its metadata companion.
     */
    public function deleteBackup(string $filename): bool
    {
        $cleanFilename = basename($filename);

        if (! preg_match('/^[a-zA-Z0-9_\-\.]+\.(sql|sql\.gz)$/', $cleanFilename)) {
            return false;
        }

        $directory = $this->getBackupDirectory();
        $fullPath = $directory.DIRECTORY_SEPARATOR.$cleanFilename;
        $metaPath = $directory.DIRECTORY_SEPARATOR."{$cleanFilename}.meta.json";

        $deleted = false;
        if (File::exists($fullPath)) {
            $deleted = File::delete($fullPath);
        }

        if (File::exists($metaPath)) {
            File::delete($metaPath);
        }

        return $deleted;
    }

    /**
     * Retention policy: Delete older backups beyond keepCount or older than keepDays.
     */
    public function cleanOldBackups(int $keepCount = 10, int $keepDays = 30): int
    {
        $backups = $this->getBackups();
        $deletedCount = 0;
        $cutoffDate = now()->subDays($keepDays);

        foreach ($backups as $index => $backup) {
            // Keep at least the latest $keepCount backups regardless of age
            if ($index < $keepCount) {
                continue;
            }

            $createdAt = Carbon::parse($backup['created_at']);
            if ($createdAt->lt($cutoffDate)) {
                $this->deleteBackup((string) $backup['filename']);
                $deletedCount++;
            }
        }

        return $deletedCount;
    }

    /**
     * Get database system health and sizing metrics.
     *
     * @return array<string, mixed>
     */
    public function getDatabaseStats(): array
    {
        $connection = config('database.default', 'mysql');
        $database = (string) config("database.connections.{$connection}.database", '');
        $host = (string) config("database.connections.{$connection}.host", '127.0.0.1');
        $port = (string) config("database.connections.{$connection}.port", '3306');

        $tablesCount = $this->getTablesCount($connection);
        $sizeMb = 0.0;

        try {
            if ($connection === 'mysql') {
                $row = DB::selectOne(
                    'SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                     FROM information_schema.TABLES
                     WHERE table_schema = ?',
                    [$database]
                );
                $sizeMb = (float) ($row->size_mb ?? 0.0);
            }
        } catch (Exception) {
            $sizeMb = 0.0;
        }

        $backups = $this->getBackups();
        $totalBackupSizeBytes = $backups->sum('size_bytes');

        return [
            'database' => $database,
            'connection' => $connection,
            'host' => $host,
            'port' => $port,
            'tables_count' => $tablesCount,
            'database_size_mb' => $sizeMb,
            'total_backups_count' => $backups->count(),
            'total_backup_size_formatted' => $this->formatBytes($totalBackupSizeBytes),
            'latest_backup' => $backups->first(),
            'mysqldump_available' => $this->findMysqldumpPath() !== null,
            'mysqldump_path' => $this->findMysqldumpPath(),
            'zlib_available' => extension_loaded('zlib'),
            'storage_directory' => $this->getBackupDirectory(),
        ];
    }

    /**
     * Count the total base tables in the active database.
     */
    public function getTablesCount(string $connection): int
    {
        try {
            $driver = config("database.connections.{$connection}.driver", 'mysql');

            if ($driver === 'sqlite') {
                $tables = DB::connection($connection)->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");

                return count($tables);
            }

            $tables = DB::connection($connection)->select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');

            return count($tables);
        } catch (Exception) {
            return 0;
        }
    }

    /**
     * Format bytes into human-readable string.
     */
    public function formatBytes(int $bytes, int $precision = 2): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $base = log($bytes, 1024);
        $floor = floor($base);

        return round(pow(1024, $base - $floor), $precision).' '.($units[$floor] ?? 'B');
    }
}
