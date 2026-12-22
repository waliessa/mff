<?php

namespace App\Http\Controllers;

use App\Models\CallToAction;
use App\Models\SchoolFacility;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolFacilityController extends Controller
{
    /**
     * Display a listing of school facilities with category filters and search.
     */
    public function index(Request $request): View
    {
        $query = SchoolFacility::query()->active();

        $selectedCategory = $request->query('category');
        if (filled($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        $search = trim((string) $request->query('search'));
        if (filled($search)) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $facilities = $query->ordered()->paginate(9)->withQueryString();

        $categories = SchoolFacility::query()
            ->active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $cta = rescue(
            fn () => CallToAction::query()->active()->forPage('about')->ordered()->first(),
            null,
            false
        );

        return view('facilities.index', compact(
            'facilities',
            'categories',
            'selectedCategory',
            'siteSettings',
            'cta'
        ));
    }

    /**
     * Display the specified school facility detail.
     */
    public function show(SchoolFacility $facility): View
    {
        abort_unless($facility->is_active, 404);

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $relatedFacilities = SchoolFacility::query()
            ->active()
            ->where('id', '!=', $facility->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('facilities.show', compact('facility', 'relatedFacilities', 'siteSettings'));
    }
}
