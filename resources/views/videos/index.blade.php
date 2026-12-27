@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->video_gallery_hero_bg_image_url ?? $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $pageTitle = 'Video Gallery & Latest Insights';
    $pageDescription = 'Watch video stories, campus celebrations, documentaries, and educational awareness initiatives from ' . $schoolName . '.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} — {{ $schoolName }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta property="og:title" content="{{ $pageTitle }} — {{ $schoolName }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body
    class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="{
        activeVideoModal: null,
        closeVideoModal() {
            this.activeVideoModal = null;
            document.body.classList.remove('overflow-hidden');
        },
        openVideoModal(video) {
            this.activeVideoModal = video;
            document.body.classList.add('overflow-hidden');
        }
    }"
    @keydown.escape.window="closeVideoModal()"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image (Raw & Vivid) -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $schoolName }} Video Gallery"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Soft & Light for High Photo Visibility) -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation & Category Badge (Inline) -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Video Gallery</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Documentaries, Stories &amp; Events
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        Video Gallery &amp; Latest Insights
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        Watch video stories, campus celebrations, documentaries, and educational awareness initiatives from {{ $schoolName }} across Gilgit-Baltistan.
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: TOOLBAR & CONTROLS ================= -->
        <section class="py-4 sm:py-5 bg-slate-50 dark:bg-slate-900/40 border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <!-- Left: Media Switcher & Count -->
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-[#EF7F2E] text-white shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Videos</span>
                            <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-white/25 text-white">
                                {{ $videos->total() }}
                            </span>
                        </span>

                        <a
                            href="{{ route('gallery.index') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] hover:text-[#EF7F2E] border border-slate-200 dark:border-slate-700 transition-all inline-flex items-center gap-1.5 !no-underline"
                            title="Browse Campus Photo Gallery"
                        >
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Campus Photo Gallery</span>
                            <span class="text-[11px]">&rarr;</span>
                        </a>
                    </div>

                    <!-- Right: Search Form -->
                    <form method="GET" action="{{ route('videos.index') }}" class="w-full md:w-72 lg:w-80">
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
                                placeholder="Search video titles..."
                                class="w-full pl-10 pr-24 py-2 text-xs sm:text-sm rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                            >
                            <div class="absolute inset-y-1 right-1 flex items-center gap-1">
                                @if (request('search'))
                                    <a
                                        href="{{ route('videos.index') }}"
                                        class="px-2 py-1 text-xs text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors !no-underline"
                                        title="Clear search"
                                    >
                                        &times;
                                    </a>
                                @endif
                                <button
                                    type="submit"
                                    class="px-3.5 py-1.5 rounded-lg bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs font-bold transition-all shadow-xs hover:shadow-md cursor-pointer"
                                >
                                    Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Active Filter Pill -->
                @if (request('search'))
                    <div class="flex items-center gap-2 pt-3 text-xs">
                        <span class="text-slate-500 dark:text-slate-400 font-medium text-[11px]">Filtered by:</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E] dark:text-orange-300 font-semibold text-[11px] border border-orange-200 dark:border-orange-800">
                            <span>"{{ request('search') }}"</span>
                            <a href="{{ route('videos.index') }}" class="hover:text-black dark:hover:text-white !no-underline font-black text-xs leading-none">&times;</a>
                        </span>
                        <a href="{{ route('videos.index') }}" class="text-[#EF7F2E] hover:underline font-semibold text-[11px] ml-1 !no-underline">
                            Clear filter
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 3: VIDEO GALLERY GRID ================= -->
        <section id="videos-grid-section" class="py-8 sm:py-12 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if ($videos->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                        @foreach ($videos as $video)
                            <article
                                class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between cursor-pointer"
                                @click="openVideoModal({
                                    id: {{ $video->id }},
                                    title: {{ json_encode($video->title) }},
                                    duration: {{ json_encode($video->duration ?? '') }},
                                    thumbnail_url: {{ json_encode($video->thumbnail_url) }},
                                    embed_url: {{ json_encode($video->embed_url) }},
                                    video_url: {{ json_encode($video->video_url) }}
                                })"
                            >
                                <div>
                                    <!-- Video Poster Thumbnail with Hover Play Button -->
                                    <div class="relative aspect-video w-full overflow-hidden bg-slate-950">
                                        <img
                                            src="{{ $video->thumbnail_url }}"
                                            alt="{{ $video->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 brightness-95"
                                            loading="lazy"
                                        >

                                        <!-- Ambient Gradient Overlay -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-60 group-hover:opacity-85 transition-opacity"></div>

                                        <!-- Duration Badge -->
                                        @if (!empty($video->duration))
                                            <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 text-[11px] font-bold rounded-md bg-black/85 text-white tracking-wide shadow-sm flex items-center gap-1 z-10">
                                                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="10" stroke-width="2"/>
                                                    <polyline points="12 6 12 12 16 14" stroke-width="2"/>
                                                </svg>
                                                <span>{{ $video->duration }}</span>
                                            </span>
                                        @endif

                                        <!-- Center Play Button with MFF Accent -->
                                        <div class="absolute inset-0 flex items-center justify-center z-10">
                                            <div class="w-12 h-12 rounded-full bg-white/95 text-[#EF7F2E] flex items-center justify-center shadow-xl group-hover:bg-[#EF7F2E] group-hover:text-white group-hover:scale-110 transition-all duration-300">
                                                <svg class="w-5 h-5 fill-current ml-0.5" viewBox="0 0 24 24">
                                                    <polygon points="5 3 19 12 5 21 5 3" />
                                                </svg>
                                            </div>
                                        </div>

                                        <!-- Top Left Badge -->
                                        <div class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md bg-black/60 backdrop-blur-xs text-[10px] font-bold text-white uppercase tracking-wider">
                                            Video
                                        </div>
                                    </div>

                                    <!-- Video Info -->
                                    <div class="p-4 sm:p-5">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors line-clamp-2 leading-snug">
                                            {{ $video->title }}
                                        </h3>
                                    </div>
                                </div>

                                <!-- Card Footer Action -->
                                <div class="px-4 pb-4 sm:px-5 sm:pb-5 pt-0 flex items-center justify-between border-t border-slate-100 dark:border-slate-800/80 mt-2">
                                    <span class="text-xs font-semibold text-[#EF7F2E] inline-flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                        <span>Watch video</span>
                                        <span>&rarr;</span>
                                    </span>
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500 font-medium">
                                        Click to play
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- ================= SECTION 4: PAGINATION ================= -->
                    @if ($videos->hasPages())
                        <div class="mt-12 pt-8 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <!-- Results Counter -->
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                Showing <span class="font-semibold text-slate-900 dark:text-white">{{ $videos->firstItem() }}</span> to <span class="font-semibold text-slate-900 dark:text-white">{{ $videos->lastItem() }}</span> of <span class="font-semibold text-slate-900 dark:text-white">{{ $videos->total() }}</span> videos
                            </p>

                            <!-- Pagination Controls -->
                            <div class="flex items-center gap-1.5">
                                {{-- Previous Page Link --}}
                                @if ($videos->onFirstPage())
                                    <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-900 cursor-not-allowed select-none">
                                        &larr; Prev
                                    </span>
                                @else
                                    <a href="{{ $videos->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 transition !no-underline">
                                        &larr; Prev
                                    </a>
                                @endif

                                {{-- Page Number Links --}}
                                @foreach ($videos->getUrlRange(1, $videos->lastPage()) as $page => $url)
                                    @if ($page == $videos->currentPage())
                                        <span class="w-8 h-8 rounded-lg text-xs font-bold bg-[#EF7F2E] text-white flex items-center justify-center shadow-xs">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition !no-underline">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($videos->hasMorePages())
                                    <a href="{{ $videos->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 transition !no-underline">
                                        Next &rarr;
                                    </a>
                                @else
                                    <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-900 cursor-not-allowed select-none">
                                        Next &rarr;
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16 px-4 bg-slate-50 dark:bg-slate-900/60 rounded-3xl border border-dashed border-slate-300 dark:border-slate-800 max-w-xl mx-auto">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">No Videos Found</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">
                            @if (request('search'))
                                No video titles matched "{{ request('search') }}". Please try different keywords or clear your search filter.
                            @else
                                There are currently no published videos in the gallery. Please check back soon for new updates!
                            @endif
                        </p>
                        @if (request('search'))
                            <a href="{{ route('videos.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#EF7F2E] text-white font-semibold text-xs hover:bg-[#D96B1D] transition-colors !no-underline shadow-xs">
                                View All Videos
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 5: VIDEO MODAL LIGHTBOX ================= -->
        <div
            x-show="activeVideoModal !== null"
            x-cloak
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-6 lg:p-8 bg-slate-950/85 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div
                class="bg-white dark:bg-slate-900 rounded-3xl max-w-4xl lg:max-w-5xl w-full flex flex-col shadow-2xl border border-slate-200/90 dark:border-slate-800 overflow-hidden transform transition-all"
                @click.outside="closeVideoModal()"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-3"
            >
                <!-- Modal Sticky Header -->
                <div class="px-5 sm:px-7 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-4 bg-slate-50 dark:bg-slate-900/90">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-lg bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 fill-current ml-0.5" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3" /></svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white truncate" x-text="activeVideoModal?.title"></h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium flex items-center gap-2">
                                <span>{{ $schoolName }}</span>
                                <template x-if="activeVideoModal?.duration">
                                    <span class="inline-flex items-center gap-1">
                                        &bull;
                                        <span x-text="'Duration: ' + activeVideoModal?.duration"></span>
                                    </span>
                                </template>
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="closeVideoModal()"
                        class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-700 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer focus:outline-none shrink-0"
                        aria-label="Close modal"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Video Iframe Canvas (16:9) -->
                <div class="relative aspect-video w-full bg-black">
                    <template x-if="activeVideoModal?.embed_url">
                        <iframe
                            :src="activeVideoModal?.embed_url"
                            :title="activeVideoModal?.title"
                            class="w-full h-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </template>
                </div>

                <!-- Modal Footer -->
                <div class="px-5 sm:px-7 py-3.5 bg-slate-50 dark:bg-slate-900/90 border-t border-slate-200 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        Press <kbd class="px-1.5 py-0.5 text-[10px] font-semibold bg-slate-200 dark:bg-slate-800 rounded border border-slate-300 dark:border-slate-700">ESC</kbd> or click outside to close
                    </div>

                    <div class="flex items-center gap-2">
                        <template x-if="activeVideoModal?.video_url">
                            <a
                                :href="activeVideoModal?.video_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-white bg-[#EF7F2E] hover:bg-[#D96B1D] shadow-xs transition !no-underline"
                            >
                                <span>Watch on YouTube / External</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </template>

                        <button
                            type="button"
                            @click="closeVideoModal()"
                            class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition cursor-pointer"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
