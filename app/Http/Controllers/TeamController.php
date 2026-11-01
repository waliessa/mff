<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use App\Models\OrganogramNode;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class TeamController extends Controller
{
    /**
     * Display the public Team page.
     */
    public function index(): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $allMembers = TeamMember::query()
            ->active()
            ->ordered()
            ->get();

        $patrons = $allMembers->filter(
            fn (TeamMember $m) => in_array(TeamMember::CATEGORY_PATRONS, $m->all_categories, true)
        )->values();

        $boardMembers = $allMembers->filter(
            fn (TeamMember $m) => in_array(TeamMember::CATEGORY_BOARD, $m->all_categories, true)
        )->values();

        $foundingMembers = $allMembers->filter(
            fn (TeamMember $m) => in_array(TeamMember::CATEGORY_FOUNDING, $m->all_categories, true)
        )->values();

        $leadership = $allMembers->filter(
            fn (TeamMember $m) => in_array(TeamMember::CATEGORY_LEADERSHIP, $m->all_categories, true)
        )->values();

        $faculty = $allMembers->filter(
            fn (TeamMember $m) => in_array(TeamMember::CATEGORY_FACULTY, $m->all_categories, true)
        )->values();

        $staff = $allMembers->filter(
            fn (TeamMember $m) => in_array(TeamMember::CATEGORY_STAFF, $m->all_categories, true)
        )->values();

        // Additional bottom sections shown in the mockup
        $organogramNodes = rescue(
            fn () => OrganogramNode::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $annualReports = rescue(
            fn () => AnnualReport::query()->active()->ordered()->get(),
            collect(),
            false
        );

        return view('team.index', compact(
            'siteSettings',
            'allMembers',
            'patrons',
            'boardMembers',
            'foundingMembers',
            'leadership',
            'faculty',
            'staff',
            'organogramNodes',
            'annualReports'
        ));
    }
}
