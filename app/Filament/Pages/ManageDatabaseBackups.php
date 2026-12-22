<?php

namespace App\Filament\Pages;

use App\Services\DatabaseBackupService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use UnitEnum;

class ManageDatabaseBackups extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Database Backups';

    protected static ?string $title = 'Database Backups & Security';

    protected static ?string $slug = 'database-backups';

    protected string $view = 'filament.pages.manage-database-backups';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('Super Admin')) {
            return true;
        }

        return $user->can('manage_database_backups')
            || $user->can('view_database_backups')
            || (method_exists($user, 'hasRole') && $user->hasRole('admin'));
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('createBackup')
                ->label('Create Backup Now')
                ->icon(Heroicon::OutlinedPlus)
                ->color('primary')
                ->schema([
                    Toggle::make('compress')
                        ->label('Enable Gzip Compression (.sql.gz)')
                        ->helperText('Highly recommended. Compresses database dump by ~80-90% to save disk space and enable faster downloads.')
                        ->default(true),
                    TextInput::make('note')
                        ->label('Backup Note / Label')
                        ->placeholder('e.g. Pre-deployment backup, Monthly archive')
                        ->maxLength(100),
                ])
                ->action(function (array $data, DatabaseBackupService $service): void {
                    try {
                        $compress = (bool) ($data['compress'] ?? true);
                        $note = ! empty($data['note']) ? (string) $data['note'] : null;

                        $result = $service->createBackup($compress, $note, auth()->user()?->name ?? 'Admin');

                        Notification::make()
                            ->title('Database Backup Created Successfully')
                            ->body("Generated {$result['filename']} ({$result['size_formatted']}, {$result['tables_count']} tables in {$result['duration_seconds']}s).")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Database Backup Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('cleanOld')
                ->label('Clean Old Backups')
                ->icon(Heroicon::OutlinedTrash)
                ->color('gray')
                ->requiresConfirmation()
                ->modalHeading('Run Retention Policy Cleanup')
                ->modalDescription('This will remove backups older than 30 days while always keeping at least the 10 most recent backups.')
                ->modalSubmitActionLabel('Clean Up Old Files')
                ->action(function (DatabaseBackupService $service): void {
                    $deleted = $service->cleanOldBackups(10, 30);

                    Notification::make()
                        ->title('Retention Cleanup Completed')
                        ->body($deleted > 0 ? "Safely removed {$deleted} outdated backup file(s)." : 'No outdated backups needed removal. All current backups are retained.')
                        ->info()
                        ->send();
                }),
        ];
    }

    /**
     * Download a backup file securely.
     */
    public function download(string $filename): BinaryFileResponse
    {
        /** @var DatabaseBackupService $service */
        $service = app(DatabaseBackupService::class);

        return $service->downloadBackup($filename);
    }

    /**
     * Delete a single backup.
     */
    public function delete(string $filename): void
    {
        /** @var DatabaseBackupService $service */
        $service = app(DatabaseBackupService::class);

        if ($service->deleteBackup($filename)) {
            Notification::make()
                ->title('Backup Deleted')
                ->body("Backup {$filename} was permanently removed.")
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('Delete Failed')
                ->body("Could not delete backup {$filename}.")
                ->danger()
                ->send();
        }
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function getBackupsProperty(): Collection
    {
        /** @var DatabaseBackupService $service */
        $service = app(DatabaseBackupService::class);

        return $service->getBackups();
    }

    /**
     * @return array<string, mixed>
     */
    public function getStatsProperty(): array
    {
        /** @var DatabaseBackupService $service */
        $service = app(DatabaseBackupService::class);

        return $service->getDatabaseStats();
    }
}
