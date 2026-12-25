<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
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

        // All active downloads ordered by priority
        $allDownloads = Download::query()
            ->active()
            ->ordered()
            ->get();

        // Academic events with downloadable attachments/circulars (shown only if present)
        $academicCirculars = rescue(
            fn () => AcademicEvent::query()
                ->active()
                ->whereNotNull('attachment_path')
                ->ordered()
                ->get(),
            collect(),
            false
        );

        // Only show categories that actually have downloads (keeps the page clean & uncluttered)
        $dbCategories = $allDownloads->pluck('category')->filter()->unique()->values()->all();
        $categories = count($dbCategories) > 1
            ? array_values(array_merge(['All'], $dbCategories))
            : ['All'];

        $isFiltered = ($selectedCategory && $selectedCategory !== 'All') || $searchQuery !== '';

        // Filter downloads collection
        $downloads = $allDownloads->when($selectedCategory && $selectedCategory !== 'All', function ($collection) use ($selectedCategory) {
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

        // Prepare clean client payload for instant search and category filtering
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
        })->values();

        return view('downloads.index', [
            'siteSettings' => $siteSettings,
            'downloads' => $downloads,
            'allDownloads' => $allDownloads,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'searchQuery' => $searchQuery,
            'isFiltered' => $isFiltered,
            'academicCirculars' => $academicCirculars,
            'combinedPayload' => $downloadsPayload,
        ]);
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
