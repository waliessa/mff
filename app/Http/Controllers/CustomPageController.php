<?php

namespace App\Http\Controllers;

use App\Models\CustomPage;
use App\Models\ImpactMetric;
use App\Models\ImpactStory;
use App\Models\InvolvementOpportunity;
use App\Models\LatestInsight;
use App\Models\LatestUpdate;
use App\Models\Partner;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class CustomPageController extends Controller
{
    /**
     * Display the specified dynamic custom page.
     */
    public function show(CustomPage $page): View
    {
        abort_unless($page->is_published, 404);

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $components = collect($page->appended_components ?? []);

        // Lazily load data only for components selected on this page
        $impactMetrics = $components->contains('impact_metrics')
            ? rescue(fn () => ImpactMetric::query()->active()->ordered()->get(), collect(), false)
            : collect();

        $impactStories = $components->contains('impact_stories')
            ? rescue(fn () => ImpactStory::query()->active()->ordered()->get(), collect(), false)
            : collect();

        $latestUpdates = $components->contains('latest_updates')
            ? rescue(fn () => LatestUpdate::query()->active()->ordered()->take(3)->get(), collect(), false)
            : collect();

        $programs = $components->contains('programs_grid')
            ? rescue(fn () => Program::query()->active()->ordered()->get(), collect(), false)
            : collect();

        $displayInsights = $components->contains('insights_gallery')
            ? rescue(fn () => LatestInsight::query()->active()->ordered()->take(5)->get(), collect(), false)
            : collect();

        $partners = $components->contains('partners_slider')
            ? rescue(fn () => Partner::query()->active()->ordered()->get(), collect(), false)
            : collect();

        $involvementOpportunities = $components->contains('volunteer_callout')
            ? rescue(fn () => InvolvementOpportunity::query()->active()->ordered()->get(), collect(), false)
            : collect();

        // Recent updates for sidebar widget if enabled
        $sidebarRecentUpdates = in_array('recent_updates', $page->sidebar_widgets ?? [])
            ? rescue(fn () => LatestUpdate::query()->active()->ordered()->take(3)->get(), collect(), false)
            : collect();

        return view('pages.show', [
            'page' => $page,
            'siteSettings' => $siteSettings,
            'impactMetrics' => $impactMetrics,
            'impactStories' => $impactStories,
            'latestUpdates' => $latestUpdates,
            'programs' => $programs,
            'displayInsights' => $displayInsights,
            'partners' => $partners,
            'involvementOpportunities' => $involvementOpportunities,
            'sidebarRecentUpdates' => $sidebarRecentUpdates,
        ]);
    }

    /**
     * Download the file attachment for the custom page.
     */
    public function download(CustomPage $page): Response
    {
        abort_unless($page->is_published, 404);
        abort_unless($page->has_file_attachment, 404);

        $file = $page->file_attachment;

        // External URL redirect
        if (str_starts_with($file, 'http://') || str_starts_with($file, 'https://')) {
            return redirect()->away($file);
        }

        $extension = pathinfo($file, PATHINFO_EXTENSION) ?: 'pdf';
        $cleanLabel = $page->file_attachment_label
            ? Str::slug($page->file_attachment_label)
            : Str::slug($page->title.'-attachment');
        $downloadName = $cleanLabel.'.'.$extension;

        if (Storage::disk('public')->exists($file)) {
            return Storage::disk('public')->download($file, $downloadName);
        }

        if (Storage::disk('local')->exists($file)) {
            return Storage::disk('local')->download($file, $downloadName);
        }

        if (file_exists(public_path($file))) {
            return response()->download(public_path($file), $downloadName);
        }

        abort(404, 'Attachment file not found on server.');
    }
}
