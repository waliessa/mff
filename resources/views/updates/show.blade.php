<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $update->title }} - Mehnaz Fatima Foundation</title>
    <meta name="description" content="{{ Str::limit($update->excerpt, 160) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ rescue(fn () => \App\Models\SiteSetting::current()->favicon_url, asset('images/logo.png'), false) }}">
    <link rel="shortcut icon" href="{{ rescue(fn () => \App\Models\SiteSetting::current()->favicon_url, asset('images/logo.png'), false) }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-[#EF7F2E] selection:text-white bg-white dark:bg-slate-950">
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">
        @php
            $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
            $heroBgImage = $update->breadcrumb_image_url ?? $siteSettings?->blog_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
        @endphp

        <!-- Hero & Breadcrumb Banner -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $update->title }}"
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
                            <a href="{{ route('updates.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors font-medium !no-underline drop-shadow-xs">
                                News &amp; Events
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs line-clamp-1 max-w-xs sm:max-w-md">
                                {{ $update->title }}
                            </span>
                        </nav>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $update->title }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- Main Body: Two-Column Article Layout -->
        <section class="py-10 sm:py-14 bg-white dark:bg-slate-950 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                    <!-- Article Content Column -->
                    <article class="lg:col-span-8 space-y-6">
                        <!-- Featured Cover Image -->
                        @if ($update->image_url)
                            <div class="aspect-[16/10] sm:aspect-[16/9] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 shadow-md border border-slate-200/80 dark:border-slate-800">
                                <img
                                    src="{{ $update->image_url }}"
                                    alt="{{ $update->title }}"
                                    class="w-full h-full object-cover"
                                >
                            </div>
                        @endif

                        <!-- Lead Excerpt Callout -->
                        @if ($update->excerpt)
                            <div class="p-5 sm:p-6 rounded-2xl bg-orange-50/60 dark:bg-orange-950/20 border-l-4 border-[#EF7F2E] border-y border-r border-orange-100/60 dark:border-orange-900/30">
                                <p class="text-sm sm:text-base font-medium text-slate-800 dark:text-slate-200 leading-relaxed italic">
                                    {{ $update->excerpt }}
                                </p>
                            </div>
                        @endif

                        <!-- Full Rich Text Article Body -->
                        <div class="page-rich-content patron-rich-content text-slate-700 dark:text-slate-300 leading-relaxed text-sm sm:text-base max-w-none overflow-x-auto pt-2">
                            {!! $update->content ?: ('<p>'.nl2br(e($update->excerpt)).'</p>') !!}
                        </div>

                        <!-- Article Footer: Navigation & Share -->
                        <div class="pt-8 mt-8 border-t border-slate-200/80 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
                            <a
                                href="{{ route('updates.index') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition !no-underline"
                            >
                                <span>&larr;</span>
                                <span>Back to All News &amp; Events</span>
                            </a>

                            <div class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                                <span>Share:</span>
                                <a
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white flex items-center justify-center transition-colors !no-underline text-slate-700 dark:text-slate-300"
                                    title="Share on Facebook"
                                >
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                                <a
                                    href="https://twitter.com/intent/tweet?text={{ urlencode($update->title) }}&url={{ urlencode(request()->fullUrl()) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white flex items-center justify-center transition-colors !no-underline text-slate-700 dark:text-slate-300"
                                    title="Share on X"
                                >
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Sidebar Column -->
                    <aside class="lg:col-span-4 space-y-6">
                        <!-- Event / Article Details Card -->
                        <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 space-y-4">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 dark:text-white">
                                Event Information
                            </h3>
                            <dl class="space-y-3 text-xs sm:text-sm">
                                @if ($update->category)
                                    <div class="flex justify-between py-1.5 border-b border-slate-200/60 dark:border-slate-800">
                                        <dt class="text-slate-500 dark:text-slate-400">Category</dt>
                                        <dd class="font-semibold text-slate-900 dark:text-white">{{ $update->category }}</dd>
                                    </div>
                                @endif
                                @if ($update->formatted_date)
                                    <div class="flex justify-between py-1.5 border-b border-slate-200/60 dark:border-slate-800">
                                        <dt class="text-slate-500 dark:text-slate-400">Date</dt>
                                        <dd class="font-semibold text-slate-900 dark:text-white">{{ $update->formatted_date }}</dd>
                                    </div>
                                @endif
                                @if ($update->location)
                                    <div class="flex justify-between py-1.5 border-b border-slate-200/60 dark:border-slate-800">
                                        <dt class="text-slate-500 dark:text-slate-400">Location</dt>
                                        <dd class="font-semibold text-slate-900 dark:text-white text-right">{{ $update->location }}</dd>
                                    </div>
                                @endif
                                <div class="flex justify-between py-1.5">
                                    <dt class="text-slate-500 dark:text-slate-400">Organization</dt>
                                    <dd class="font-semibold text-slate-900 dark:text-white text-right">Mehnaz Fatima Foundation</dd>
                                </div>
                            </dl>
                        </div>

                        <!-- Support Our Cause CTA Box (Theme Colors) -->
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-[#EF7F2E]/10 via-orange-50/50 to-transparent dark:from-[#EF7F2E]/20 dark:via-slate-900 dark:to-slate-900 border border-[#EF7F2E]/30 space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-[#EF7F2E] text-white flex items-center justify-center font-bold text-sm shadow-md">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                Support Inclusive Education
                            </h4>
                            <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                Join hands with Mehnaz Fatima Foundation to empower students with and without special needs across Gilgit-Baltistan.
                            </p>
                            <a
                                href="{{ route('donate') }}"
                                class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm transition !no-underline hover:!no-underline"
                            >
                                <span>Support Our Cause &rarr;</span>
                            </a>
                        </div>

                        <!-- Related Recent Updates -->
                        @if ($relatedUpdates->isNotEmpty())
                            <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 space-y-4">
                                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 dark:text-white">
                                    More Recent Updates
                                </h3>
                                <div class="space-y-4">
                                    @foreach ($relatedUpdates as $rel)
                                        <a
                                            href="{{ route('updates.show', $rel->slug) }}"
                                            class="flex gap-3 items-center group !no-underline"
                                        >
                                            <div class="w-16 h-12 rounded-lg overflow-hidden shrink-0 bg-slate-200 dark:bg-slate-800">
                                                <img
                                                    src="{{ $rel->image_url }}"
                                                    alt="{{ $rel->title }}"
                                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                                                >
                                            </div>
                                            <div class="min-w-0">
                                                <h4 class="text-xs font-semibold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors line-clamp-2 leading-snug">
                                                    {{ $rel->title }}
                                                </h4>
                                                @if ($rel->formatted_date)
                                                    <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 block">
                                                        {{ $rel->formatted_date }}
                                                    </span>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </aside>
                </div>
            </div>
        </section>
    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
