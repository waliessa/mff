<?php

namespace App\Http\Controllers;

use App\Models\AchievementAward;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchievementAwardController extends Controller
{
    /**
     * Display a paginated listing of achievements and awards (9 per page).
     */
    public function index(Request $request): View
    {
        $query = AchievementAward::query()->active();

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

        $achievements = $query->ordered()->paginate(9)->withQueryString();

        $categories = AchievementAward::query()
            ->active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        return view('achievements.index', [
            'achievements' => $achievements,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'siteSettings' => $siteSettings,
        ]);
    }
}
