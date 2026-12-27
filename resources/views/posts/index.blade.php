@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $heroBgImage ?? $siteSettings?->blog_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteSettings?->blog_hero_title ?: 'Our Blogs & Articles' }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $siteSettings?->blog_hero_subtitle ?: 'Discover inspiring stories, expert insights, and awareness articles that highlight our mission to empower children with special needs and promote inclusive education across communities.' }}">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER WITH IMAGE ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $siteSettings?->blog_hero_title ?: 'Our Blogs & Articles' }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex flex-wrap items-center gap-1.5 text-[11px] text-white/90 px-2.5 py-0.5 rounded-full bg-black/25 backdrop-blur-sm border border-white/20 font-medium" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-white">Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Blogs &amp; Articles</span>
                        </nav>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $siteSettings?->blog_hero_title ?: 'Our Blogs & Articles' }}
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $siteSettings?->blog_hero_subtitle ?: 'Discover inspiring stories, expert insights, and awareness articles that highlight our mission to empower children with special needs and promote inclusive education across communities.' }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: ARTICLES GRID & CATEGORY FILTERS ================= -->
        <section class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Category Filter & Search Bar (Clean Underline Editorial Style) -->
                @if ($categories && $categories->isNotEmpty())
                    <div class="mb-8 sm:mb-12 space-y-4">
                        <!-- Mobile Category Filter & Search (< md) -->
                        <div class="block md:hidden space-y-3">
                            <!-- Mobile Search -->
                            <form method="GET" action="{{ route('blogs.index') }}" class="w-full">
                                @if (request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                <div class="relative flex items-center">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#EF7F2E]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Search articles by title or keyword..."
                                        class="w-full pl-10 pr-24 py-2.5 text-xs sm:text-sm rounded-xl bg-white dark:bg-slate-900 border-2 border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                                    >
                                    <div class="absolute inset-y-1 right-1 flex items-center gap-1">
                                        @if (request('search'))
                                            <a
                                                href="{{ route('blogs.index', request()->only('category')) }}"
                                                class="px-2 py-1 text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors !no-underline"
                                                title="Clear search"
                                            >
                                                &times;
                                            </a>
                                        @endif
                                        <button
                                            type="submit"
                                            class="px-3.5 py-1.5 rounded-lg bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs font-bold transition-all shadow-xs hover:shadow-md active:scale-95 cursor-pointer"
                                        >
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Mobile Category Select Dropdown -->
                            <div>
                                <label for="mobile-category-select" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                    </svg>
                                    <span>Filter by Category</span>
                                </label>
                                <div class="relative">
                                    <select
                                        id="mobile-category-select"
                                        onchange="if (this.value) window.location.href = this.value"
                                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm font-semibold rounded-xl bg-white dark:bg-slate-900 border-2 border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all appearance-none cursor-pointer pr-10"
                                    >
                                        <option value="{{ route('blogs.index', request()->only('search')) }}" {{ empty(request('category')) ? 'selected' : '' }}>
                                            All Articles ({{ $categories->sum('posts_count') }})
                                        </option>
                                        @foreach ($categories as $cat)
                                            <option
                                                value="{{ route('blogs.index', array_merge(request()->only('search'), ['category' => $cat->slug])) }}"
                                                {{ request('category') === $cat->slug ? 'selected' : '' }}
                                            >
                                                {{ $cat->title }} ({{ $cat->posts_count }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Desktop & Tablet Editorial Underline Tab Bar (>= md) -->
                        <div class="hidden md:flex items-center justify-between gap-6 border-b border-slate-200 dark:border-slate-800">
                            <!-- Clean Underline Tabs -->
                            <nav class="flex items-center gap-6 lg:gap-8 overflow-x-auto no-scrollbar -mb-px" aria-label="Article Categories">
                                <a
                                    href="{{ route('blogs.index', request()->only('search')) }}"
                                    class="inline-flex items-center gap-2 pb-3.5 border-b-2 text-xs lg:text-sm whitespace-nowrap transition-all !no-underline {{ empty(request('category')) ? 'border-[#EF7F2E] font-bold text-[#EF7F2E]' : 'border-transparent font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:border-slate-300 dark:hover:border-slate-700' }}"
                                >
                                    <span>All Articles</span>
                                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ empty(request('category')) ? 'bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E]' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                        {{ $categories->sum('posts_count') }}
                                    </span>
                                </a>
                                @foreach ($categories as $cat)
                                    <a
                                        href="{{ route('blogs.index', array_merge(request()->only('search'), ['category' => $cat->slug])) }}"
                                        class="inline-flex items-center gap-2 pb-3.5 border-b-2 text-xs lg:text-sm whitespace-nowrap transition-all !no-underline {{ request('category') === $cat->slug ? 'border-[#EF7F2E] font-bold text-[#EF7F2E]' : 'border-transparent font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:border-slate-300 dark:hover:border-slate-700' }}"
                                    >
                                        <span>{{ $cat->title }}</span>
                                        @if ($cat->posts_count > 0)
                                            <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ request('category') === $cat->slug ? 'bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E]' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                                {{ $cat->posts_count }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </nav>

                            <!-- Desktop Search Input (Prominent, Attractive & High-Contrast) -->
                            <form method="GET" action="{{ route('blogs.index') }}" class="w-72 lg:w-80 shrink-0 pb-3">
                                @if (request('category'))
                                    <input type="hidden" name="category" value="{{ request('category') }}">
                                @endif
                                <div class="relative flex items-center">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#EF7F2E]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input
                                        type="text"
                                        name="search"
                                        value="{{ request('search') }}"
                                        placeholder="Search articles by title or keyword..."
                                        class="w-full pl-10 pr-24 py-2 text-xs sm:text-sm rounded-xl bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                                    >
                                    <div class="absolute inset-y-1 right-1 flex items-center gap-1">
                                        @if (request('search'))
                                            <a
                                                href="{{ route('blogs.index', request()->only('category')) }}"
                                                class="px-2 py-1 text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors !no-underline"
                                                title="Clear search"
                                            >
                                                &times;
                                            </a>
                                        @endif
                                        <button
                                            type="submit"
                                            class="px-3.5 py-1.5 rounded-lg bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs font-bold transition-all shadow-xs hover:shadow-md active:scale-95 cursor-pointer"
                                        >
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Active Filter Indicators -->
                        @if (request('category') || request('search'))
                            <div class="flex flex-wrap items-center gap-1.5 pt-1 text-xs">
                                <span class="text-slate-500 dark:text-slate-400 font-medium text-[11px]">Active filters:</span>
                                @if (request('category') && $selectedCategory)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E] dark:text-orange-300 font-semibold text-[11px] border border-orange-200 dark:border-orange-800">
                                        <span>Category: {{ $selectedCategory->title }}</span>
                                        <a href="{{ route('blogs.index', request()->only('search')) }}" class="hover:text-black dark:hover:text-white !no-underline font-black text-xs leading-none">&times;</a>
                                    </span>
                                @endif
                                @if (request('search'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-semibold text-[11px]">
                                        <span>Search: "{{ request('search') }}"</span>
                                        <a href="{{ route('blogs.index', request()->only('category')) }}" class="hover:text-black dark:hover:text-white !no-underline font-black text-xs leading-none">&times;</a>
                                    </span>
                                @endif
                                <a href="{{ route('blogs.index') }}" class="text-[#EF7F2E] hover:underline font-semibold text-[11px] ml-1 !no-underline">
                                    Clear all
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- 3-Column Articles Grid (Matching Mockup Exactly) -->
                @if ($posts && $posts->isNotEmpty())
                    <div
                        x-data="{
                            nextPageUrl: '{{ $posts->hasMorePages() ? $posts->nextPageUrl() : '' }}',
                            loading: false,
                            async loadMore() {
                                if (!this.nextPageUrl || this.loading) return;
                                this.loading = true;
                                try {
                                    const res = await fetch(this.nextPageUrl);
                                    const html = await res.text();
                                    const parser = new DOMParser();
                                    const doc = parser.parseFromString(html, 'text/html');
                                    const newArticles = doc.querySelectorAll('#articles-grid > article');
                                    const grid = document.getElementById('articles-grid');
                                    newArticles.forEach(el => grid.appendChild(el));
                                    const nextBtn = doc.querySelector('[data-next-page-url]');
                                    this.nextPageUrl = nextBtn ? nextBtn.getAttribute('data-next-page-url') : '';
                                } catch (err) {
                                    window.location.href = this.nextPageUrl;
                                } finally {
                                    this.loading = false;
                                }
                            }
                        }"
                    >
                        <div id="articles-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
                            @foreach ($posts as $post)
                                @php
                                    $postUrl = route('blogs.show', $post->slug);
                                    $postDate = $post->date ? $post->date->format('d M, Y') : now()->format('d M, Y');
                                    $excerpt = Str::limit(strip_tags($post->subtitle ?: $post->description), 140);
                                @endphp
                                <article class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between group">
                                    <div>
                                        <!-- Card Image with Link -->
                                        <a href="{{ $postUrl }}" class="block aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800 relative !no-underline group">
                                            <img
                                                src="{{ $post->image_url }}"
                                                alt="{{ $post->title }}"
                                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
                                                loading="lazy"
                                            >
                                            @if ($post->category)
                                                <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-black/80 backdrop-blur-xs text-white uppercase tracking-wider shadow-sm border border-white/20">
                                                    {{ $post->category->title }}
                                                </span>
                                            @endif
                                        </a>

                                        <!-- Card Content -->
                                        <div class="p-5 sm:p-6">
                                            <!-- Category Badge & Date Row -->
                                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                                @if ($post->category)
                                                    <a
                                                        href="{{ route('blogs.index', ['category' => $post->category->slug]) }}"
                                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-orange-50 dark:bg-orange-950/70 text-[#EF7F2E] border border-orange-200/80 dark:border-orange-800/80 hover:bg-[#EF7F2E] hover:text-white transition-colors !no-underline"
                                                    >
                                                        {{ $post->category->title }}
                                                    </a>
                                                @endif
                                                <div class="text-xs font-semibold text-slate-500 dark:text-slate-400 flex items-center gap-1.5 ml-auto">
                                                    <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    <span>{{ $postDate }}</span>
                                                </div>
                                            </div>

                                            <!-- Title / Headline -->
                                            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-2 mb-2">
                                                <a href="{{ $postUrl }}" class="hover:text-[#EF7F2E] transition-colors !no-underline text-inherit">
                                                    {{ $post->title }}
                                                </a>
                                            </h3>

                                            <!-- Excerpt -->
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">
                                                {{ $excerpt }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Card Bottom Action Button (Matching mockup style) -->
                                    <div class="px-5 sm:px-6 pb-5 pt-1">
                                        <a
                                            href="{{ $postUrl }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-[#EF7F2E]/30 bg-[#FAF7F2] dark:bg-slate-800/80 text-xs font-semibold text-[#EF7F2E] hover:bg-[#EF7F2E] hover:text-white hover:border-[#EF7F2E] transition-all !no-underline group/btn"
                                        >
                                            <span>Read more</span>
                                            <span class="group-hover/btn:translate-x-0.5 transition-transform">&rarr;</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <!-- Centered "View more" Button (Loads more posts without page reload) -->
                        <div class="mt-12 sm:mt-16 text-center" x-show="nextPageUrl">
                            <button
                                type="button"
                                @click="loadMore()"
                                :disabled="loading"
                                data-next-page-url="{{ $posts->nextPageUrl() }}"
                                class="inline-flex items-center gap-2 px-8 py-2.5 rounded-lg border border-[#EF7F2E]/40 text-[#EF7F2E] bg-white dark:bg-slate-900 hover:bg-[#EF7F2E] hover:text-white font-semibold text-sm transition-all shadow-xs cursor-pointer disabled:opacity-60"
                            >
                                <span x-show="!loading">View more</span>
                                <span x-show="!loading" class="text-sm">&rarr;</span>
                                <span x-show="loading" class="inline-flex items-center gap-2">
                                    <svg class="animate-spin -ml-1 mr-1 h-4 w-4 text-current" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Loading...
                                </span>
                            </button>
                        </div>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16 max-w-md mx-auto">
                        <div class="w-16 h-16 rounded-full bg-orange-100 dark:bg-slate-800 text-[#EF7F2E] flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">No Articles Found</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">There are no published articles in this category yet. Please check back soon or browse all categories.</p>
                        <a href="{{ route('blogs.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-[#EF7F2E] text-white font-semibold text-sm hover:bg-[#D96B1D] transition-colors !no-underline shadow-xs">
                            View All Articles
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
