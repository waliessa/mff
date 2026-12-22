<?php

namespace App\Filament\Resources\JobApplications\Tables;

use App\Models\JobApplication;
use App\Models\JobListing;
use App\Services\JobApplicationExporter;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class JobApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('applicant_name')
                    ->label('Candidate')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->description(fn (JobApplication $record): string => trim(($record->current_position ?: '').' &bull; '.($record->city ?: ''), ' &bull;')),

                TextColumn::make('jobListing.title')
                    ->label('Position Applied')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable()
                    ->default('General Application')
                    ->description(function (JobApplication $record): ?string {
                        if (! $record->jobListing) {
                            return 'Direct / General Submission';
                        }
                        $job = $record->jobListing;
                        $dept = $job->department ?? 'General';
                        $state = $job->isClosed() ? 'Closed / Expired' : ucfirst($job->status);

                        return "{$dept} &bull; {$state}";
                    }),

                TextColumn::make('jobListing.status')
                    ->label('Job State')
                    ->badge()
                    ->state(function (JobApplication $record): string {
                        if (! $record->jobListing) {
                            return 'General';
                        }

                        return $record->jobListing->isClosed() ? 'Closed' : ucfirst($record->jobListing->status);
                    })
                    ->color(function (string $state): string {
                        return match ($state) {
                            'Open' => 'success',
                            'Closed' => 'danger',
                            'Archived' => 'gray',
                            default => 'info',
                        };
                    })
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),

                TextColumn::make('status')
                    ->label('Hiring Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => JobApplication::statusOptions()[$state] ?? ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'shortlisted' => 'success',
                        'reviewed' => 'info',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Applied On')
                    ->dateTime('M d, Y')
                    ->description(fn (JobApplication $record): string => $record->created_at?->diffForHumans() ?? '')
                    ->sortable(),

                TextColumn::make('recency')
                    ->label('Recency')
                    ->badge()
                    ->state(function (JobApplication $record): string {
                        if (! $record->created_at) {
                            return 'Unknown';
                        }
                        if ($record->created_at->isToday()) {
                            return 'Today';
                        }
                        if ($record->created_at->diffInDays(now()) <= 7) {
                            return 'This Week';
                        }
                        if ($record->created_at->diffInDays(now()) <= 30) {
                            return 'This Month';
                        }

                        return 'Older';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'Today' => 'success',
                        'This Week' => 'info',
                        'This Month' => 'gray',
                        default => 'secondary',
                    }),
            ])
            ->filters([
                SelectFilter::make('job_listing_id')
                    ->label('Target Vacancy')
                    ->options(function (): array {
                        return JobListing::orderBy('title')->get()->mapWithKeys(function (JobListing $job) {
                            $tag = $job->isClosed() ? '[Closed]' : '['.ucfirst($job->status).']';

                            return [$job->id => "{$tag} {$job->title} ({$job->department})"];
                        })->toArray();
                    })
                    ->searchable()
                    ->preload(),

                SelectFilter::make('job_vacancy_state')
                    ->label('Vacancy State')
                    ->options([
                        'open' => 'Active & Open Vacancies',
                        'closed' => 'Closed / Deadline Passed',
                        'archived' => 'Archived Vacancies',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (blank($value)) {
                            return $query;
                        }

                        return match ($value) {
                            'open' => $query->whereHas('jobListing', fn (Builder $q) => $q->open()),
                            'closed' => $query->whereHas('jobListing', fn (Builder $q) => $q->where(fn ($sub) => $sub->where('status', 'closed')->orWhere(fn ($d) => $d->whereNotNull('closing_date')->where('closing_date', '<', today())))),
                            'archived' => $query->whereHas('jobListing', fn (Builder $q) => $q->where('status', 'archived')),
                            default => $query,
                        };
                    }),

                SelectFilter::make('recency')
                    ->label('Application Recency')
                    ->options([
                        'today' => 'Applied Today',
                        'past_3_days' => 'Past 3 Days',
                        'this_week' => 'Past 7 Days (This Week)',
                        'this_month' => 'Past 30 Days (This Month)',
                        'older' => 'Older than 30 Days',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;
                        if (blank($value)) {
                            return $query;
                        }

                        return match ($value) {
                            'today' => $query->whereDate('created_at', today()),
                            'past_3_days' => $query->where('created_at', '>=', now()->subDays(3)),
                            'this_week' => $query->where('created_at', '>=', now()->subDays(7)),
                            'this_month' => $query->where('created_at', '>=', now()->subDays(30)),
                            'older' => $query->where('created_at', '<', now()->subDays(30)),
                            default => $query,
                        };
                    }),

                SelectFilter::make('status')
                    ->label('Hiring Status')
                    ->options(JobApplication::statusOptions()),

                Filter::make('date_range')
                    ->form([
                        DatePicker::make('from')->label('Applied From'),
                        DatePicker::make('until')->label('Applied Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->recordActions([
                Action::make('download_cv')
                    ->label('View CV')
                    ->icon(Heroicon::OutlinedArrowDownTray)
                    ->color('success')
                    ->url(fn (JobApplication $record): ?string => $record->resume_url, shouldOpenInNewTab: true)
                    ->visible(fn (JobApplication $record): bool => filled($record->resume_path)),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('export_selected')
                        ->label('Export Selected to Excel')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->color('success')
                        ->action(function (Collection $records) {
                            return app(JobApplicationExporter::class)->export(
                                $records,
                                'mff-selected-applications-'.now()->format('Y-m-d').'.xlsx'
                            );
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
