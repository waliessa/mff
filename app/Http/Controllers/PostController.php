<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a paginated listing of blog posts and articles.
     */
    public function index(Request $request): View
    {
        $siteSettings = SiteSetting::current();
        $heroBgImage = $siteSettings?->blog_hero_bg_image_url;

        $categories = PostCategory::query()
            ->active()
            ->ordered()
            ->withCount(['posts' => fn ($q) => $q->active()])
            ->get();

        $selectedCategory = null;
        if ($request->filled('category')) {
            $selectedCategory = PostCategory::query()
                ->where('slug', $request->query('category'))
                ->first();
        }

        $query = Post::query()
            ->with('category')
            ->active();

        if ($selectedCategory) {
            $query->where('post_category_id', $selectedCategory->id);
        }

        if ($request->filled('search')) {
            $searchTerm = trim((string) $request->query('search'));
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                    ->orWhere('subtitle', 'like', "%{$searchTerm}%")
                    ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $posts = $query->ordered()->paginate(9)->withQueryString();

        return view('posts.index', compact(
            'posts',
            'categories',
            'selectedCategory',
            'siteSettings',
            'heroBgImage'
        ));
    }

    /**
     * Display the specified post details.
     */
    public function show(Post $post): View
    {
        if (! $post->is_active) {
            abort(404);
        }

        $post->load('category');
        $siteSettings = SiteSetting::current();

        $heroBgImage = $post->breadcrumb_image_url
            ?? $post->category?->breadcrumb_image_url
            ?? $siteSettings?->blog_hero_bg_image_url;

        // Fetch related posts from same category or latest
        $relatedPosts = Post::query()
            ->active()
            ->with('category')
            ->where('id', '!=', $post->id)
            ->when($post->post_category_id, fn ($q) => $q->where('post_category_id', $post->post_category_id))
            ->ordered()
            ->take(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $additional = Post::query()
                ->active()
                ->with('category')
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->ordered()
                ->take(3 - $relatedPosts->count())
                ->get();

            $relatedPosts = $relatedPosts->concat($additional);
        }

        $categories = PostCategory::query()
            ->active()
            ->ordered()
            ->withCount(['posts' => fn ($q) => $q->active()])
            ->get();

        return view('posts.show', compact(
            'post',
            'relatedPosts',
            'categories',
            'siteSettings',
            'heroBgImage'
        ));
    }
}
