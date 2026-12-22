<?php

namespace App\Filament\Resources\JobListings\Tables;

use App\Models\JobListing;
use App\Services\JobApplicationExporter;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class JobListingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->columns([
                TextColumn::make('title')
                    ->label('Role Title')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->description(fn (JobListing $record): string => ($record->department ?: '').' &bull; '.($record->employment_type ?: '').' &bull; '.($record->location ?: '')),

                TextColumn::make('department')
                    ->label('Department')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('closing_date')
                    ->label('Application Deadline')
                    ->date('M d, Y')
                    ->sortable()
                    ->description(function (JobListing $record): string {
                        if ($record->isClosed()) {
                            return 'Expired / Closed';
                        }
                        $days = $record->daysRemaining();

                        return $days === 0 ? 'Closes today!' : "{$days} days remaining";
                    })
                    ->color(fn (JobListing $record): string => $record->isClosed() ? 'danger' : 'success'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(function (string $state, JobListing $record): string {
                        if ($record->isClosed() && $state === 'open') {
                            return 'Deadline Passed';
                        }

                        return JobListing::statusOptions()[$state] ?? ucfirst($state);
                    })
                    ->color(function (string $state, JobListing $record): string {
                        if ($record->isClosed() || $state === 'closed') {
                            return 'danger';
                        }
                        if ($state === 'archived') {
                            return 'gray';
                        }

                        return 'success';
                    })
                    ->sortable(),

                TextColumn::make('applications_count')
                    ->label('Applicants')
                    ->counts('applications')
                    ->badge()
                    ->color('warning')
                    ->alignCenter(),

                ToggleColumn::make('is_featured')
                    ->label('Featured')
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->label('Department')
                    ->options(JobListing::departmentOptions()),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options(JobListing::statusOptions()),

                Filter::make('open_jobs')
                    ->label('Active & Open Only')
                    ->query(fn (Builder $query): Builder => $query->open()),

                Filter::make('closed_or_archived')
                    ->label('Archived & Expired Only')
                    ->query(fn (Builder $query): Builder => $query->closedOrArchived()),

                TernaryFilter::make('is_active')
                    ->label('Published'),
            ])
            ->recordActions([
                Action::make('archive_job')
                    ->label('Archive')
                    ->icon(Heroicon::OutlinedArchiveBox)
                    ->color('warning')
                    ->visible(fn (JobListing $record): bool => $record->status === 'open')
                    ->requiresConfirmation()
                    ->action(function (JobListing $record): void {
                        $record->update(['status' => 'archived']);
                        Notification::make()
                            ->title('Job Moved to Archive')
                            ->body("{$record->title} has been marked as archived.")
                            ->success()
                            ->send();
                    }),

                Action::make('reopen_job')
                    ->label('Re-open')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->color('success')
                    ->visible(fn (JobListing $record): bool => $record->status !== 'open' || $record->isClosed())
                    ->form([
                        DatePicker::make('new_closing_date')
                            ->label('New Closing Date')
                            ->default(now()->addDays(20))
                            ->required(),
                    ])
                    ->action(function (JobListing $record, array $data): void {
                        $record->update([
                            'status' => 'open',
                            'closing_date' => $data['new_closing_date'],
                            'is_active' => true,
                        ]);
                        Notification::make()
                            ->title('Job Re-opened')
                            ->body("{$record->title} is now open until {$data['new_closing_date']}.")
                            ->success()
                            ->send();
                    }),

                Action::make('view_public')
                    ->label('Preview')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (JobListing $record): string => url("/careers/{$record->slug}"), shouldOpenInNewTab: true),

                Action::make('export_applicants')
                    ->label('Export Applicants')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('info')
                    ->visible(fn (JobListing $record): bool => $record->applications()->count() > 0)
                    ->tooltip('Download Excel file of all applicants for this vacancy')
                    ->action(function (JobListing $record, JobApplicationExporter $exporter) {
                        $applications = $record->applications()->with('jobListing')->ordered()->get();
                        $slug = Str::slug($record->title);

                        return $exporter->export(
                            $applications,
                            "mff-applicants-{$slug}-".now()->format('Y-m-d').'.xlsx'
                        );
                    }),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
