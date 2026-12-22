<?php

namespace App\Services;

use App\Models\JobApplication;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class JobApplicationExporter
{
    /**
     * Export applications into a styled XLSX Excel file.
     *
     * @param  iterable<JobApplication>|Builder|Collection  $records
     */
    public function export(iterable|Builder|Collection $records, ?string $filename = null): BinaryFileResponse
    {
        if ($records instanceof Builder) {
            $records = $records->with('jobListing')->get();
        } elseif ($records instanceof Collection) {
            $records->loadMissing('jobListing');
        }

        $filename = $filename ?: 'mff-job-applications-'.now()->format('Y-m-d-His').'.xlsx';
        if (! str_ends_with(strtolower($filename), '.xlsx')) {
            $filename .= '.xlsx';
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'mff_apps_').'.xlsx';

        $options = new Options;
        $options->DEFAULT_COLUMN_WIDTH = 20;

        // Custom column widths
        $options->setColumnWidth(8, 1);    // ID
        $options->setColumnWidth(14, 2);   // Applied Date
        $options->setColumnWidth(12, 3);   // Applied Time
        $options->setColumnWidth(24, 4);   // Candidate Name
        $options->setColumnWidth(28, 5);   // Email
        $options->setColumnWidth(18, 6);   // Phone
        $options->setColumnWidth(18, 7);   // City
        $options->setColumnWidth(26, 8);   // Current Position
        $options->setColumnWidth(16, 9);   // Experience
        $options->setColumnWidth(28, 10);  // Target Job
        $options->setColumnWidth(22, 11);  // Department
        $options->setColumnWidth(16, 12);  // Job Status
        $options->setColumnWidth(16, 13);  // Job Deadline
        $options->setColumnWidth(18, 14);  // Hiring Status
        $options->setColumnWidth(40, 15);  // Cover Letter
        $options->setColumnWidth(30, 16);  // HR Notes
        $options->setColumnWidth(45, 17);  // CV Link

        $writer = new Writer($options);
        $writer->openToFile($tempPath);

        // Header style: bold, white text, MFF brand orange (#EF7F2E)
        $headerStyle = (new Style)
            ->setFontBold()
            ->setFontSize(11)
            ->setFontColor(Color::WHITE)
            ->setBackgroundColor('EF7F2E');

        $headers = [
            'ID',
            'Applied Date',
            'Applied Time',
            'Candidate Name',
            'Email Address',
            'Phone Number',
            'City',
            'Current Position',
            'Experience',
            'Target Job Title',
            'Department',
            'Job State',
            'Application Deadline',
            'Hiring Status',
            'Cover Letter / Statement',
            'HR Review Notes',
            'Resume / CV URL',
        ];

        $writer->addRow(Row::fromValues($headers, $headerStyle));

        $statusLabels = JobApplication::statusOptions();

        foreach ($records as $app) {
            $job = $app->jobListing;

            $jobState = 'General';
            if ($job) {
                if ($job->isClosed()) {
                    $jobState = 'Closed / Expired';
                } else {
                    $jobState = ucfirst($job->status ?? 'open');
                }
            }

            $deadline = $job?->closing_date instanceof CarbonInterface
                ? $job->closing_date->format('Y-m-d')
                : ($job?->closing_date ? (string) $job->closing_date : 'Open');

            $appliedDate = $app->created_at instanceof CarbonInterface
                ? $app->created_at->format('Y-m-d')
                : ($app->created_at ? (string) $app->created_at : '');

            $appliedTime = $app->created_at instanceof CarbonInterface
                ? $app->created_at->format('h:i A')
                : '';

            $rowValues = [
                '#'.$app->id,
                $appliedDate,
                $appliedTime,
                $app->applicant_name ?? '',
                $app->email ?? '',
                $app->phone ?? '',
                $app->city ?? '',
                $app->current_position ?? '',
                $app->experience_years ?? '',
                $job?->title ?? 'General Application',
                $job?->department ?? 'General',
                $jobState,
                $deadline,
                $statusLabels[$app->status] ?? ucfirst($app->status ?? 'pending'),
                trim(strip_tags((string) ($app->cover_letter ?? ''))),
                trim((string) ($app->admin_notes ?? '')),
                $app->resume_url ?? 'N/A',
            ];

            $writer->addRow(Row::fromValues($rowValues));
        }

        $writer->close();

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
