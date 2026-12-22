<?php

namespace App\Http\Controllers;

use App\Models\LatestInsight;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class VideoGalleryController extends Controller
{
    /**
     * Display a paginated listing of the video gallery (12 per page).
     */
    public function index(Request $request): View
    {
        $query = LatestInsight::query()->active();

        $search = $request->query('search');
        if (filled($search)) {
            $query->where('title', 'like', "%{$search}%");
        }

        $videos = $query->ordered()->paginate(12)->withQueryString();

        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        return view('videos.index', [
            'videos' => $videos,
            'search' => $search,
            'siteSettings' => $siteSettings,
        ]);
    }
}
