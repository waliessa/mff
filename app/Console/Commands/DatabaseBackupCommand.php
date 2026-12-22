<?php

namespace App\Console\Commands;

use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class DatabaseBackupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup
                            {--no-compress : Generate an uncompressed raw .sql file instead of .sql.gz}
                            {--clean : Clean up older backups according to retention policy}
                            {--keep=10 : Minimum number of recent backups to retain}
                            {--days=30 : Delete backups older than this number of days}
                            {--note= : Optional note or label for this backup}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a secure, encrypted or gzip-compressed database backup of the application';

    /**
     * Execute the console command.
     */
    public function handle(DatabaseBackupService $backupService): int
    {
        $this->info('Starting database backup for Mehnaz Fatima Foundation...');

        $compress = ! $this->option('no-compress');
        $note = (string) ($this->option('note') ?: 'Manual CLI Backup');

        try {
            $metadata = $backupService->createBackup($compress, $note, 'Artisan CLI');

            $this->info('✓ Database backup completed successfully!');
            $this->table(
                ['Property', 'Value'],
                [
                    ['Filename', $metadata['filename']],
                    ['Database', $metadata['database']],
                    ['Size', $metadata['size_formatted']],
                    ['Dump Method', $metadata['method']],
                    ['Tables Count', (string) $metadata['tables_count']],
                    ['Duration', $metadata['duration_seconds'].'s'],
                    ['SHA-256 Checksum', substr($metadata['sha256'], 0, 16).'...'],
                    ['Location', $metadata['path']],
                ]
            );

            if ($this->option('clean')) {
                $keepCount = (int) $this->option('keep');
                $keepDays = (int) $this->option('days');
                $deleted = $backupService->cleanOldBackups($keepCount, $keepDays);
                $this->comment("Retention cleanup: deleted {$deleted} old backup(s).");
            }

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Failed to create database backup: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
