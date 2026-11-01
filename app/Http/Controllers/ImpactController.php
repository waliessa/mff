<?php

namespace App\Http\Controllers;

use App\Models\AchievementAward;
use App\Models\ImpactMetric;
use App\Models\LatestUpdate;
use App\Models\SiteSetting;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class ImpactController extends Controller
{
    public function index(): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $metrics = rescue(
            fn () => ImpactMetric::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $successStories = rescue(
            fn () => SuccessStory::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $testimonials = rescue(
            fn () => Testimonial::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $achievements = rescue(
            fn () => AchievementAward::query()->active()->ordered()->take(6)->get(),
            collect(),
            false
        );

        $latestUpdates = rescue(
            fn () => LatestUpdate::query()->active()->ordered()->get(),
            collect(),
            false
        );

        return view('impact', compact(
            'siteSettings',
            'metrics',
            'successStories',
            'testimonials',
            'achievements',
            'latestUpdates'
        ));
    }
}
