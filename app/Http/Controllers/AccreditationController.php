<?php

namespace App\Http\Controllers;

use App\Models\Accreditation;
use App\Models\AchievementAward;
use App\Models\CallToAction;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class AccreditationController extends Controller
{
    /**
     * Display the Accreditations & Achievements page.
     */
    public function index(): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $accreditations = rescue(
            fn () => Accreditation::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $achievements = rescue(
            fn () => AchievementAward::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $cta = rescue(
            fn () => CallToAction::query()->active()->forPage('about')->ordered()->first(),
            null,
            false
        );

        return view('accreditations', compact(
            'siteSettings',
            'accreditations',
            'achievements',
            'cta'
        ));
    }
}
