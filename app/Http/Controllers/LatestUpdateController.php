<?php

namespace App\Http\Controllers;

use App\Models\LatestUpdate;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LatestUpdateController extends Controller
{
    /**
     * Display a paginated listing of news and event updates (9 per page).
     */
    public function index(Request $request): View
    {
        $query = LatestUpdate::query()->active();

        $selectedCategory = $request->query('category');
        if (filled($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }

        $search = $request->query('search');
        if (filled($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $updates = $query->ordered()->paginate(9)->withQueryString();

        $categories = LatestUpdate::query()
            ->active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        return view('updates.index', [
            'updates' => $updates,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'siteSettings' => $siteSettings,
        ]);
    }

    /**
     * Display the specified news/event update detail page.
     */
    public function show(LatestUpdate $update): View
    {
        abort_unless($update->is_active, 404);

        $relatedUpdates = LatestUpdate::query()
            ->active()
            ->where('id', '!=', $update->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('updates.show', [
            'update' => $update,
            'relatedUpdates' => $relatedUpdates,
        ]);
    }
}
