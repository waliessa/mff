@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->team_hero_bg_image_url ?? $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Our Team — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="Meet our dedicated team of educators, therapists, and professionals driving Mehnaz Fatima Foundation's mission forward across Gilgit-Baltistan.">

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
    <main class="flex-1" x-data="{ selectedCategory: 'all' }">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="Mehnaz Fatima Foundation Team Banner"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Our Team</span>
                        </nav>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $siteSettings?->team_hero_title ?: 'Our Team' }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: MODERN INTRO & CATEGORY FILTER BAR ================= -->
        <section class="relative overflow-hidden py-12 sm:py-16 bg-white dark:bg-slate-950 transition-colors">
            <!-- Subtle Editorial Accent Glow -->
            <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[36rem] h-[16rem] rounded-full bg-gradient-to-r from-[#EF7F2E]/10 via-[#FFB82E]/10 to-[#2AAC59]/10 blur-3xl"></div>

            <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-orange-50 text-[#EF7F2E] border border-orange-200/70 dark:bg-orange-950/50 dark:text-orange-400 dark:border-orange-900/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                    <span>Leadership &amp; Faculty</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                    {{ $siteSettings?->team_hero_subtitle ?: 'The People Behind MFF' }}
                </h2>

                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl mx-auto">
                    {{ $siteSettings?->team_hero_description ?: 'Our dedicated team of educators, therapists, and professionals drives Mehnaz Fatima Foundation’s mission forward. With passion, expertise, and compassion, they work every day to create inclusive learning spaces, empower persons with disabilities, and build a stronger, more equitable future for Gilgit-Baltistan.' }}
                </p>

                @if ($teamCategories->count() > 1)
                    <div class="pt-3 flex justify-center">
                        <div
                            class="inline-flex flex-wrap items-center justify-center gap-1.5 p-1.5 rounded-2xl bg-slate-100/90 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs"
                            role="tablist"
                            aria-label="Filter team by category"
                        >
                            <button
                                type="button"
                                @click="selectedCategory = 'all'"
                                :class="selectedCategory === 'all'
                                    ? 'bg-[#EF7F2E] text-white shadow-sm'
                                    : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/80 dark:hover:bg-slate-800/80'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
                            >
                                All Categories
                            </button>

                            @foreach ($teamCategories as $categoryFilter)
                                <button
                                    type="button"
                                    @click="selectedCategory = '{{ $categoryFilter->slug }}'"
                                    :class="selectedCategory === '{{ $categoryFilter->slug }}'
                                        ? 'bg-[#EF7F2E] text-white shadow-sm'
                                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/80 dark:hover:bg-slate-800/80'"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
                                >
                                    <span>{{ $categoryFilter->name }}</span>
                                    <span
                                        :class="selectedCategory === '{{ $categoryFilter->slug }}'
                                            ? 'bg-white/25 text-white'
                                            : 'bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400'"
                                        class="px-1.5 py-0.5 rounded-md text-[11px] font-bold leading-none"
                                    >
                                        {{ $categoryFilter->teamMembers->count() }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= DYNAMIC TEAM CATEGORY SECTIONS ================= -->
        @forelse ($teamCategories as $teamCategory)
            <section
                id="{{ $teamCategory->slug }}"
                x-show="selectedCategory === 'all' || selectedCategory === '{{ $teamCategory->slug }}'"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="py-12 sm:py-16 lg:py-20 {{ $loop->even ? 'bg-white dark:bg-slate-950' : 'bg-[#F8F5F1] dark:bg-slate-900/40' }} border-t border-slate-200/70 dark:border-slate-800/80 transition-colors"
            >
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Editorial Section Header -->
                    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10 sm:mb-12">
                        <div class="space-y-2.5 max-w-2xl">
                            <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                <span class="w-6 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>Team Category</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                    {{ $teamCategory->name }}
                                </h2>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100/90 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-300 border border-orange-200/60 dark:border-orange-900/50">
                                    {{ $teamCategory->teamMembers->count() }} {{ \Illuminate\Support\Str::plural('Member', $teamCategory->teamMembers->count()) }}
                                </span>
                            </div>
                            @if (filled($teamCategory->description))
                                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                    {{ $teamCategory->description }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Modern 3-Column Card Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($teamCategory->teamMembers as $member)
                            @include('team.partials.member-card', ['member' => $member])
                        @endforeach
                    </div>
                </div>
            </section>
        @empty
            <section class="py-16 sm:py-20 bg-[#F8F5F1] dark:bg-slate-900/40 border-t border-slate-200/70 dark:border-slate-800">
                <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 sm:p-10 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Team Directory Coming Soon</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Team member profiles will appear here once published.
                        </p>
                    </div>
                </div>
            </section>
        @endforelse

        <!-- ================= ORGANOGRAM ================= -->
        @if (($siteSettings?->team_show_organogram ?? true) && $organogramNodes->isNotEmpty())
            <div class="border-t border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-950">
                <x-organogram-chart :nodes="$organogramNodes" />
            </div>
        @endif

        <!-- ================= ANNUAL REPORTS / GOVERNANCE ================= -->
        @if (($siteSettings?->team_show_annual_reports ?? true) && $annualReports->isNotEmpty())
            <div class="border-t border-slate-200/80 dark:border-slate-800">
                <x-annual-reports-table :reports="$annualReports" class="bg-[#F8F5F1] dark:bg-slate-950" />
            </div>
        @endif
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
