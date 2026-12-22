@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $pageTitle = 'School Facilities';
    $pageSubtitle = 'Purpose-built, barrier-free, and therapeutically equipped facilities empowering every learner with dignity, discovery, and holistic development.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $pageSubtitle }}">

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
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $pageTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation & Badge (Inline) -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex items-center gap-1.5 text-xs text-slate-200 px-2.5 py-1 rounded-md bg-gradient-to-r from-black/80 via-slate-900/60 to-black/30 border border-white/15 font-medium drop-shadow-xs" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-white">Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ url('/about') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>About Us</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">School Facilities</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            Campus &amp; Infrastructure
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $pageTitle }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                        {{ $pageSubtitle }}
                    </p>
                </div>
            </div>
        </section>
        </section>

        <!-- ================= SECTION 2: FACILITIES GRID ================= -->
        <section class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Category Filter & Search Bar -->
                @if ($categories && $categories->isNotEmpty())
                    <div class="mb-8 sm:mb-12 space-y-4">
                        <!-- Mobile Filter & Search (< md) -->
                        <div class="block md:hidden space-y-3">
                            <form method="GET" action="{{ route('facilities.index') }}" class="w-full">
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
                                        placeholder="Search facilities..."
                                        class="w-full pl-10 pr-24 py-2.5 text-xs sm:text-sm rounded-xl bg-white dark:bg-slate-900 border-2 border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                                    >
                                    <div class="absolute inset-y-1 right-1 flex items-center gap-1">
                                        @if (request('search'))
                                            <a
                                                href="{{ route('facilities.index', request()->only('category')) }}"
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
                                <label for="mobile-facility-category" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                                    </svg>
                                    <span>Filter by Wing / Category</span>
                                </label>
                                <div class="relative">
                                    <select
                                        id="mobile-facility-category"
                                        onchange="if (this.value) window.location.href = this.value"
                                        class="w-full px-3.5 py-2.5 text-xs sm:text-sm font-semibold rounded-xl bg-white dark:bg-slate-900 border-2 border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all appearance-none cursor-pointer pr-10"
                                    >
                                        <option value="{{ route('facilities.index', request()->only('search')) }}" {{ empty($selectedCategory) ? 'selected' : '' }}>
                                            All Facilities ({{ $categories->sum('count') }})
                                        </option>
                                        @foreach ($categories as $cat)
                                            <option
                                                value="{{ route('facilities.index', array_merge(request()->only('search'), ['category' => $cat->category])) }}"
                                                {{ $selectedCategory === $cat->category ? 'selected' : '' }}
                                            >
                                                {{ $cat->category }} ({{ $cat->count }})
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

                        <!-- Desktop & Tablet Category Tabs (>= md) -->
                        <div class="hidden md:flex items-center justify-between gap-6 border-b border-slate-200 dark:border-slate-800">
                            <!-- Clean Underline Tabs -->
                            <nav class="flex items-center gap-6 lg:gap-8 overflow-x-auto no-scrollbar -mb-px" aria-label="Facilities Categories">
                                <a
                                    href="{{ route('facilities.index', request()->only('search')) }}"
                                    class="inline-flex items-center gap-2 pb-3.5 border-b-2 text-xs lg:text-sm whitespace-nowrap transition-all !no-underline {{ empty($selectedCategory) ? 'border-[#EF7F2E] font-bold text-[#EF7F2E]' : 'border-transparent font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:border-slate-300 dark:hover:border-slate-700' }}"
                                >
                                    <span>All Facilities</span>
                                    <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ empty($selectedCategory) ? 'bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E]' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                        {{ $categories->sum('count') }}
                                    </span>
                                </a>
                                @foreach ($categories as $cat)
                                    <a
                                        href="{{ route('facilities.index', array_merge(request()->only('search'), ['category' => $cat->category])) }}"
                                        class="inline-flex items-center gap-2 pb-3.5 border-b-2 text-xs lg:text-sm whitespace-nowrap transition-all !no-underline {{ $selectedCategory === $cat->category ? 'border-[#EF7F2E] font-bold text-[#EF7F2E]' : 'border-transparent font-medium text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:border-slate-300 dark:hover:border-slate-700' }}"
                                    >
                                        <span>{{ $cat->category }}</span>
                                        <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $selectedCategory === $cat->category ? 'bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E]' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                            {{ $cat->count }}
                                        </span>
                                    </a>
                                @endforeach
                            </nav>

                            <!-- Desktop Search Input -->
                            <form method="GET" action="{{ route('facilities.index') }}" class="w-72 lg:w-80 shrink-0 pb-3">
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
                                        placeholder="Search facilities..."
                                        class="w-full pl-10 pr-24 py-2 text-xs sm:text-sm rounded-xl bg-white dark:bg-slate-900 border-2 border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 shadow-xs focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                                    >
                                    <div class="absolute inset-y-1 right-1 flex items-center gap-1">
                                        @if (request('search'))
                                            <a
                                                href="{{ route('facilities.index', request()->only('category')) }}"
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
                                @if (request('category'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E] dark:text-orange-300 font-semibold text-[11px] border border-orange-200 dark:border-orange-800">
                                        <span>Category: {{ request('category') }}</span>
                                        <a href="{{ route('facilities.index', request()->only('search')) }}" class="hover:text-black dark:hover:text-white !no-underline font-black text-xs leading-none">&times;</a>
                                    </span>
                                @endif
                                @if (request('search'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-semibold text-[11px]">
                                        <span>Search: "{{ request('search') }}"</span>
                                        <a href="{{ route('facilities.index', request()->only('category')) }}" class="hover:text-black dark:hover:text-white !no-underline font-black text-xs leading-none">&times;</a>
                                    </span>
                                @endif
                                <a href="{{ route('facilities.index') }}" class="text-[#EF7F2E] hover:underline font-semibold text-[11px] ml-1 !no-underline">
                                    Clear all
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Facilities Grid -->
                @if ($facilities->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($facilities as $facility)
                            <article class="bg-white dark:bg-slate-900 rounded-3xl p-5 sm:p-6 shadow-xs hover:shadow-xl border border-slate-200/80 dark:border-slate-800 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group">
                                <div>
                                    <!-- Facility Photograph with Link -->
                                    <a href="{{ route('facilities.show', $facility->slug) }}" class="block relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 mb-5 !no-underline">
                                        <img
                                            src="{{ $facility->image_url }}"
                                            alt="{{ $facility->title }}"
                                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
                                            loading="lazy"
                                        >
                                        @if ($facility->category)
                                            <div class="absolute top-3.5 left-3.5">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/95 dark:bg-slate-900/95 text-[#EF7F2E] backdrop-blur-xs shadow-xs">
                                                    {{ $facility->category }}
                                                </span>
                                            </div>
                                        @endif
                                    </a>

                                    <!-- Facility Title -->
                                    <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug mb-3 group-hover:text-[#EF7F2E] transition-colors">
                                        <a href="{{ route('facilities.show', $facility->slug) }}" class="!no-underline hover:!no-underline text-inherit">
                                            {{ $facility->title }}
                                        </a>
                                    </h2>

                                    <!-- Rich Editor Rendered Content -->
                                    @if ($facility->description)
                                        <div class="page-rich-content text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-4 line-clamp-4">
                                            {!! $facility->description !!}
                                        </div>
                                    @endif
                                </div>

                                <!-- Card Action Footer -->
                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                                    <a
                                        href="{{ route('facilities.show', $facility->slug) }}"
                                        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors !no-underline group/link"
                                    >
                                        <span>View Details &amp; Amenities</span>
                                        <span class="transition-transform group-hover/link:translate-x-1">&rarr;</span>
                                    </a>

                                    <span class="text-[11px] font-semibold text-slate-400 dark:text-slate-500">
                                        Campus Jutial
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if ($facilities->hasPages())
                        <div class="mt-12 pt-8 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                Showing <span class="font-semibold text-slate-900 dark:text-white">{{ $facilities->firstItem() }}</span> to <span class="font-semibold text-slate-900 dark:text-white">{{ $facilities->lastItem() }}</span> of <span class="font-semibold text-slate-900 dark:text-white">{{ $facilities->total() }}</span> facilities
                            </p>

                            <div class="flex items-center gap-1.5">
                                @if ($facilities->onFirstPage())
                                    <span class="px-3 py-1.5 rounded-lg text-xs font-medium text-slate-400 dark:text-slate-600 bg-slate-100 dark:bg-slate-900 cursor-not-allowed select-none">
                                        &larr; Prev
                                    </span>
                                @else
                                    <a href="{{ $facilities->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 transition !no-underline">
                                        &larr; Prev
                                    </a>
                                @endif

                                @foreach ($facilities->getUrlRange(1, $facilities->lastPage()) as $page => $url)
                                    @if ($page == $facilities->currentPage())
                                        <span class="w-8 h-8 rounded-lg text-xs font-bold bg-[#EF7F2E] text-white flex items-center justify-center shadow-xs">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="w-8 h-8 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition !no-underline">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                @if ($facilities->hasMorePages())
                                    <a href="{{ $facilities->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800 transition !no-underline">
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">No Facilities Found</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mb-6">There are no school facilities matching your search or category filter. Please try a different query.</p>
                        <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#EF7F2E] text-white font-semibold text-xs hover:bg-[#D96B1D] transition-colors !no-underline shadow-xs">
                            View All School Facilities
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 3: CAMPUS TOUR / CALL TO ACTION BANNER ================= -->
        @if ($cta)
            <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 transition-colors border-t border-slate-200/80 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="relative overflow-hidden rounded-3xl {{ $cta->background_classes ?? 'bg-gradient-to-r from-[#EF7F2E] via-[#E26F1E] to-[#2AAC59]' }} text-white p-8 sm:p-12 lg:p-16 shadow-xl">
                        <div class="absolute inset-0 bg-[radial-gradient(#ffffff18_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none opacity-60"></div>
                        <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

                        <div class="relative z-10 max-w-3xl space-y-4">
                            @if (!empty($cta->badge_text))
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    <span>{{ $cta->badge_text }}</span>
                                </span>
                            @endif

                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                                {{ $cta->heading }}
                            </h2>

                            <p class="text-sm sm:text-base text-white/95 leading-relaxed font-medium">
                                {{ $cta->description }}
                            </p>

                            @if (!empty($cta->primary_button_text) || !empty($cta->secondary_button_text))
                                <div class="flex flex-wrap items-center gap-3 pt-3">
                                    @if (!empty($cta->primary_button_text))
                                        <a
                                            href="{{ str_starts_with($cta->primary_button_url, 'http') ? $cta->primary_button_url : url($cta->primary_button_url ?: '/#involved') }}"
                                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-[#212529] font-bold text-xs sm:text-sm hover:bg-slate-100 transition shadow-md !no-underline"
                                        >
                                            <span>{{ $cta->primary_button_text }}</span>
                                            <span>&rarr;</span>
                                        </a>
                                    @endif

                                    @if (!empty($cta->secondary_button_text))
                                        <a
                                            href="{{ str_starts_with($cta->secondary_button_url, 'http') ? $cta->secondary_button_url : url($cta->secondary_button_url ?: '/contact') }}"
                                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-black/20 hover:bg-black/30 border border-white/40 text-white font-bold text-xs sm:text-sm transition !no-underline"
                                        >
                                            <span>{{ $cta->secondary_button_text }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
