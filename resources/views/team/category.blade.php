@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->team_hero_bg_image_url ?? $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $metaDescription = $teamCategory->description ?: "Meet our {$teamCategory->name} at Mehnaz Fatima Foundation.";
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $teamCategory->name }} — Our Team — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($metaDescription, 160) }}">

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
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $teamCategory->name }} — Mehnaz Fatima Foundation"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex flex-wrap items-center gap-1.5 text-[11px] text-white/90 px-2.5 py-0.5 rounded-full bg-black/25 backdrop-blur-sm border border-white/20 font-medium" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-white">Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('team') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>Our Team</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $teamCategory->name }}</span>
                        </nav>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $teamCategory->name }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: CATEGORY SWITCHER BAR ================= -->
        @if ($allCategories->count() > 1)
            <div class="bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-center">
                    <div
                        class="inline-flex flex-wrap items-center justify-center gap-1.5 p-1.5 rounded-2xl bg-slate-100/90 dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800 shadow-xs"
                        aria-label="Team categories"
                    >
                        <a
                            href="{{ route('team') }}"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/80 dark:hover:bg-slate-800/80 transition-all duration-200 !no-underline"
                        >
                            All Categories
                        </a>

                        @foreach ($allCategories as $catItem)
                            @php
                                $isCurrent = $catItem->id === $teamCategory->id;
                            @endphp
                            <a
                                href="{{ route('team.category', $catItem->slug) }}"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 !no-underline {{ $isCurrent ? 'bg-[#EF7F2E] text-white shadow-sm' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/80 dark:hover:bg-slate-800/80' }}"
                                @if ($isCurrent) aria-current="page" @endif
                            >
                                <span>{{ $catItem->name }}</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[11px] font-bold leading-none {{ $isCurrent ? 'bg-white/25 text-white' : 'bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                    {{ $catItem->team_members_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- ================= SECTION 3: CATEGORY MEMBERS GRID ================= -->
        <section class="py-12 sm:py-16 lg:py-20 bg-[#F8F5F1] dark:bg-slate-900/40 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Category Editorial Header -->
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8 sm:mb-10">
                    <div class="space-y-2.5 max-w-2xl">
                        <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                            <span class="w-6 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>Team Category</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                                {{ $teamCategory->name }}
                            </h2>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-orange-100/90 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-300 border border-orange-200/60 dark:border-orange-900/50">
                                {{ $members->count() }} {{ \Illuminate\Support\Str::plural('Member', $members->count()) }}
                            </span>
                        </div>
                        @if (filled($teamCategory->description))
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                {{ $teamCategory->description }}
                            </p>
                        @endif
                    </div>

                    <a
                        href="{{ route('team') }}"
                        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#d96b1d] transition-colors !no-underline shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>View Full Team</span>
                    </a>
                </div>

                @if ($members->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                        @foreach ($members as $member)
                            @include('team.partials.member-card', ['member' => $member])
                        @endforeach
                    </div>
                @else
                    <div class="max-w-xl mx-auto text-center">
                        <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 sm:p-10 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">No Members Listed Yet</h3>
                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                Team members under {{ $teamCategory->name }} will appear here once published.
                            </p>
                            <div class="pt-2">
                                <a
                                    href="{{ route('team') }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#EF7F2E] hover:bg-[#d96b1d] text-white text-xs sm:text-sm font-bold transition-colors !no-underline"
                                >
                                    <span>Browse All Team Categories</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
