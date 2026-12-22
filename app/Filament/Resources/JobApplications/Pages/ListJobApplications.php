<?php

namespace App\Filament\Resources\JobApplications\Pages;

use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Services\JobApplicationExporter;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListJobApplications extends ListRecords
{
    protected static string $resource = JobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export_excel')
                ->label('Export to Excel')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('success')
                ->modalHeading('Export Job Applications to Excel')
                ->modalDescription('Download an Excel spreadsheet (.xlsx) of job applications. You can export all records or apply filters below.')
                ->modalSubmitActionLabel('Download Spreadsheet')
                ->form([
                    Select::make('job_listing_id')
                        ->label('Target Job Vacancy')
                        ->placeholder('All Vacancies (Active & Closed)')
                        ->options(function (): array {
                            return JobListing::orderBy('title')->get()->mapWithKeys(function (JobListing $job) {
                                $tag = $job->isClosed() ? '[Closed]' : '['.ucfirst($job->status).']';

                                return [$job->id => "{$tag} {$job->title} ({$job->department})"];
                            })->toArray();
                        })
                        ->searchable(),

                    Grid::make(2)
                        ->schema([
                            Select::make('status')
                                ->label('Hiring Status')
                                ->placeholder('All Statuses')
                                ->options(JobApplication::statusOptions()),

                            Select::make('job_state')
                                ->label('Job Listing State')
                                ->placeholder('All States')
                                ->options([
                                    'open' => 'Active & Open Vacancies Only',
                                    'closed' => 'Closed / Expired Vacancies Only',
                                    'archived' => 'Archived Vacancies Only',
                                ]),
                        ]),

                    Select::make('recency')
                        ->label('Application Period / Recency')
                        ->placeholder('All Time')
                        ->options([
                            'today' => 'Applied Today',
                            'past_3_days' => 'Past 3 Days',
                            'this_week' => 'Past 7 Days (This Week)',
                            'this_month' => 'Past 30 Days (This Month)',
                            'custom' => 'Custom Date Range',
                        ])
                        ->live(),

                    Grid::make(2)
                        ->schema([
                            DatePicker::make('from')
                                ->label('Applied From'),
                            DatePicker::make('until')
                                ->label('Applied Until'),
                        ])
                        ->visible(fn ($get) => $get('recency') === 'custom'),
                ])
                ->action(function (array $data, JobApplicationExporter $exporter) {
                    $query = JobApplication::query()->with('jobListing')->ordered();

                    if (! empty($data['job_listing_id'])) {
                        $query->where('job_listing_id', $data['job_listing_id']);
                    }

                    if (! empty($data['status'])) {
                        $query->where('status', $data['status']);
                    }

                    if (! empty($data['job_state'])) {
                        match ($data['job_state']) {
                            'open' => $query->whereHas('jobListing', fn (Builder $q) => $q->open()),
                            'closed' => $query->whereHas('jobListing', fn (Builder $q) => $q->where(fn ($sub) => $sub->where('status', 'closed')->orWhere(fn ($d) => $d->whereNotNull('closing_date')->where('closing_date', '<', today())))),
                            'archived' => $query->whereHas('jobListing', fn (Builder $q) => $q->where('status', 'archived')),
                            default => null,
                        };
                    }

                    if (! empty($data['recency'])) {
                        match ($data['recency']) {
                            'today' => $query->whereDate('created_at', today()),
                            'past_3_days' => $query->where('created_at', '>=', now()->subDays(3)),
                            'this_week' => $query->where('created_at', '>=', now()->subDays(7)),
                            'this_month' => $query->where('created_at', '>=', now()->subDays(30)),
                            'custom' => $query
                                ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                                ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date)),
                            default => null,
                        };
                    }

                    $applications = $query->get();

                    return $exporter->export($applications);
                }),

            CreateAction::make(),
        ];
    }
}
