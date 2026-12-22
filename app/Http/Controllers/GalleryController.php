<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use App\Models\GalleryImage;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the public campus & activities image gallery.
     */
    public function index(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);

        $categories = GalleryCategory::query()
            ->active()
            ->ordered()
            ->withCount(['images' => fn ($q) => $q->active()])
            ->get();

        $images = GalleryImage::query()
            ->with('category')
            ->active()
            ->ordered()
            ->get();

        $imagesPayload = $images->map(function ($img) {
            return [
                'id' => $img->id,
                'title' => (string) $img->title,
                'caption' => (string) ($img->caption ?? ''),
                'image_url' => $img->image_url,
                'alt_text' => (string) ($img->alt_text ?: $img->title),
                'category_id' => $img->gallery_category_id,
                'category_name' => (string) ($img->category?->name ?? 'General'),
                'category_slug' => (string) ($img->category?->slug ?? 'general'),
                'date_taken' => $img->date_taken ? $img->date_taken->format('M d, Y') : null,
                'location' => (string) ($img->location ?? ''),
                'is_featured' => (bool) $img->is_featured,
            ];
        })->values();

        $activeCategory = $request->query('category', 'all');

        return view('gallery.index', compact('categories', 'images', 'imagesPayload', 'activeCategory', 'siteSettings'));
    }
}
