<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\AnnualReport;
use App\Models\CustomPage;
use App\Models\Download;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    /**
     * Display the public downloads repository page.
     * Focuses on downloadable files and application forms (e.g. Admission Form, Job Form, Academic Circulars).
     */
    public function index(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $selectedCategory = $request->query('category');
        $searchQuery = trim((string) $request->query('search', ''));

        // All active downloadable forms & documents ordered by priority
        $allDownloads = Download::query()
            ->active()
            ->ordered()
            ->get();

        // Also retrieve active annual reports & governance audits
        $allReports = AnnualReport::query()
            ->active()
            ->ordered()
            ->get();

        // Retrieve academic events with downloadable attachments/circulars
        $academicCirculars = rescue(
            fn () => AcademicEvent::query()
                ->active()
                ->whereNotNull('attachment_path')
                ->ordered()
                ->get(),
            collect(),
            false
        );

        // Retrieve custom pages that have downloadable files attached
        $customPageDownloads = rescue(
            fn () => CustomPage::query()
                ->active()
                ->where('has_download', true)
                ->whereNotNull('file_path')
                ->ordered()
                ->get(),
            collect(),
            false
        );

        // Dynamically compute category filters
        $defaultCategories = [
            'All',
            Download::CATEGORY_ADMISSION,
            Download::CATEGORY_JOB,
            Download::CATEGORY_ACADEMIC,
            Download::CATEGORY_CIRCULAR,
            Download::CATEGORY_PROCUREMENT,
            'Institutional Reports',
        ];

        $dbCategories = $allDownloads->pluck('category')->filter()->unique()->values()->all();
        $categories = array_values(array_unique(array_merge($defaultCategories, $dbCategories)));

        $isFiltered = ($selectedCategory && $selectedCategory !== 'All') || $searchQuery !== '';

        // Filter downloads collection
        $downloads = $allDownloads->when($selectedCategory && $selectedCategory !== 'All', function ($collection) use ($selectedCategory) {
            if ($selectedCategory === 'Institutional Reports') {
                return collect();
            }

            return $collection->filter(function (Download $download) use ($selectedCategory) {
                return strcasecmp($download->category, $selectedCategory) === 0;
            });
        })->when($searchQuery !== '', function ($collection) use ($searchQuery) {
            $term = mb_strtolower($searchQuery);

            return $collection->filter(function (Download $download) use ($term) {
                return str_contains(mb_strtolower($download->title), $term)
                    || str_contains(mb_strtolower($download->description ?? ''), $term)
                    || str_contains(mb_strtolower($download->category), $term)
                    || str_contains(mb_strtolower($download->version ?? ''), $term);
            });
        })->values();

        // Filter annual reports collection
        $reports = $allReports->when($selectedCategory && $selectedCategory !== 'All', function ($collection) use ($selectedCategory) {
            if ($selectedCategory === 'Institutional Reports') {
                return $collection;
            }

            return $collection->filter(function (AnnualReport $report) use ($selectedCategory) {
                return strcasecmp($report->category, $selectedCategory) === 0;
            });
        })->when($searchQuery !== '', function ($collection) use ($searchQuery) {
            $term = mb_strtolower($searchQuery);

            return $collection->filter(function (AnnualReport $report) use ($term) {
                return str_contains(mb_strtolower($report->title), $term)
                    || str_contains(mb_strtolower($report->description ?? ''), $term)
                    || str_contains(mb_strtolower($report->year), $term)
                    || str_contains(mb_strtolower($report->category), $term);
            });
        })->values();

        // Spotlight featured items: priority to featured downloads (Admission Form, Job Form, etc.)
        $featuredDownloads = $isFiltered
            ? collect()
            : $allDownloads->where('is_featured', true)->take(3)->values();

        if (! $isFiltered && $featuredDownloads->isEmpty()) {
            $featuredDownloads = $allDownloads->take(3);
        }

        // Prepare unified client payload for instant Alpine.js search and category switching
        $downloadsForPayload = $isFiltered ? $downloads : $allDownloads;
        $downloadsPayload = $downloadsForPayload->map(function (Download $item) {
            return [
                'id' => 'dl-'.$item->id,
                'title' => $item->title,
                'category' => $item->category,
                'description' => $item->description,
                'version' => $item->version,
                'file_format' => $item->file_type_badge,
                'file_size' => $item->formatted_file_size,
                'download_count' => $item->download_count,
                'download_url' => $item->download_url,
                'view_url' => $item->view_url,
                'has_file' => $item->has_file,
                'is_featured' => $item->is_featured,
                'is_pdf' => $item->is_pdf,
                'is_external' => $item->isExternalLink(),
            ];
        });

        // Also merge reports into payload if user searches across reports
        $reportsForPayload = $isFiltered ? $reports : $allReports;
        $reportsPayload = $reportsForPayload->map(function (AnnualReport $report) {
            return [
                'id' => 'rep-'.$report->id,
                'title' => $report->title,
                'category' => 'Institutional Reports',
                'description' => $report->description,
                'version' => $report->year,
                'file_format' => $report->file ? strtoupper(pathinfo($report->file, PATHINFO_EXTENSION) ?: 'PDF') : 'PDF',
                'file_size' => '',
                'download_count' => 0,
                'download_url' => $report->download_url,
                'view_url' => $report->view_url,
                'has_file' => $report->has_file,
                'is_featured' => false,
                'is_pdf' => true,
            ];
        });

        $combinedPayload = $downloadsPayload->concat($reportsPayload)->values();

        return view('downloads.index', compact(
            'siteSettings',
            'downloads',
            'allDownloads',
            'featuredDownloads',
            'reports',
            'allReports',
            'categories',
            'selectedCategory',
            'searchQuery',
            'isFiltered',
            'academicCirculars',
            'customPageDownloads',
            'combinedPayload'
        ));
    }

    /**
     * Download an uploaded form or document file.
     */
    public function download(string $download): StreamedResponse|BinaryFileResponse|RedirectResponse
    {
        $record = $this->resolveDownload($download);

        if (! $record->is_active) {
            abort(404, 'The requested document is not currently available for download.');
        }

        // Increment download counter
        $record->increment('download_count');

        // Check if file is stored on public disk
        if (filled($record->file_path) && Storage::disk('public')->exists($record->file_path)) {
            $extension = $record->file_extension ?: (pathinfo($record->file_path, PATHINFO_EXTENSION) ?: 'pdf');
            $cleanName = Str::slug($record->title).'.'.$extension;
            $downloadName = $record->file_name ?: $cleanName;

            return Storage::disk('public')->download($record->file_path, $downloadName);
        }

        // Direct external / Google Drive URL redirect
        if (filled($record->external_url)) {
            return redirect()->away($record->resolved_external_download_url ?? $record->external_url);
        }

        // Legacy external URL stored directly in file_path
        if (filled($record->file_path) && (str_starts_with($record->file_path, 'http://') || str_starts_with($record->file_path, 'https://'))) {
            return redirect()->away($record->resolved_external_download_url ?? $record->file_path);
        }

        abort(404, 'Download file could not be located on the server.');
    }

    /**
     * Preview an uploaded document inline in the browser (e.g. PDF view).
     */
    public function view(string $download): BinaryFileResponse|RedirectResponse
    {
        $record = $this->resolveDownload($download);

        if (! $record->is_active) {
            abort(404, 'The requested document is not available.');
        }

        if (filled($record->file_path) && Storage::disk('public')->exists($record->file_path)) {
            return response()->file(Storage::disk('public')->path($record->file_path));
        }

        if (filled($record->external_url)) {
            return redirect()->away($record->external_url);
        }

        if (filled($record->file_path) && (str_starts_with($record->file_path, 'http://') || str_starts_with($record->file_path, 'https://'))) {
            return redirect()->away($record->file_path);
        }

        abort(404, 'Document preview not found.');
    }

    /**
     * Resolve a Download record by slug or numeric ID.
     */
    protected function resolveDownload(string $identifier): Download
    {
        return Download::query()
            ->where('slug', $identifier)
            ->orWhere('id', is_numeric($identifier) ? (int) $identifier : 0)
            ->firstOrFail();
    }
}
