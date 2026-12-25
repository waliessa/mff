<?php

namespace App\Http\Controllers;

use App\Models\AnnualReport;
use App\Models\OrganogramNode;
use App\Models\SiteSetting;
use App\Models\TeamCategory;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class TeamController extends Controller
{
    /**
     * Display the public Team page.
     */
    public function index(): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $teamCategories = TeamCategory::query()
            ->active()
            ->ordered()
            ->with([
                'teamMembers' => fn ($query) => $query
                    ->active()
                    ->ordered()
                    ->with('teamCategories'),
            ])
            ->get()
            ->filter(fn (TeamCategory $category): bool => $category->teamMembers->isNotEmpty())
            ->values();

        // Additional bottom sections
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
            'teamCategories',
            'organogramNodes',
            'annualReports'
        ));
    }

    /**
     * Display team members belonging to a specific team category.
     */
    public function category(TeamCategory $teamCategory): View
    {
        abort_unless($teamCategory->is_active, 404);

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $members = $teamCategory->teamMembers()
            ->active()
            ->ordered()
            ->with([
                'teamCategories' => fn ($query) => $query->active()->ordered(),
            ])
            ->get();

        $allCategories = TeamCategory::query()
            ->active()
            ->ordered()
            ->withCount(['teamMembers' => fn ($query) => $query->active()])
            ->get()
            ->filter(fn (TeamCategory $category): bool => $category->team_members_count > 0 || $category->id === $teamCategory->id)
            ->values();

        return view('team.category', compact(
            'teamCategory',
            'members',
            'allCategories',
            'siteSettings'
        ));
    }

    /**
     * Display an individual team member's profile page.
     */
    public function show(TeamMember $teamMember): View
    {
        abort_unless($teamMember->is_active, 404);

        $teamMember->load([
            'teamCategories' => fn ($query) => $query->active()->ordered(),
        ]);

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $categoryIds = $teamMember->teamCategories->pluck('id')->all();

        $relatedMembers = TeamMember::query()
            ->active()
            ->where('id', '!=', $teamMember->id)
            ->when(
                $categoryIds !== [],
                fn (Builder $query): Builder => $query->whereHas(
                    'teamCategories',
                    fn (Builder $categoryQuery): Builder => $categoryQuery->whereIn('team_categories.id', $categoryIds)
                )
            )
            ->with([
                'teamCategories' => fn ($query) => $query->active()->ordered(),
            ])
            ->ordered()
            ->take(4)
            ->get();

        if ($relatedMembers->count() < 4) {
            $excludedIds = array_merge([$teamMember->id], $relatedMembers->pluck('id')->all());

            $additionalMembers = TeamMember::query()
                ->active()
                ->whereNotIn('id', $excludedIds)
                ->with([
                    'teamCategories' => fn ($query) => $query->active()->ordered(),
                ])
                ->ordered()
                ->take(4 - $relatedMembers->count())
                ->get();

            $relatedMembers = $relatedMembers->concat($additionalMembers)->values();
        }

        return view('team.show', compact(
            'teamMember',
            'relatedMembers',
            'siteSettings'
        ));
    }
}
