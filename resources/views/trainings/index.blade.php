@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $setting->breadcrumb_image_url;
    $pageTitle = $setting->hero_title ?: 'Trainings & Professional Development';
    $pageSubtitle = $setting->hero_subtitle ?: 'Trainings & Professional Development at Mehnaz Fatima Foundation.';
    $breadcrumbLabel = $setting->hero_breadcrumb_label ?: 'Trainings & Professional Development';
    $heroKicker = $setting->hero_kicker ?: 'Capacity Building & Growth';
    $introHighlights = collect($setting->intro_highlights ?? [])->filter(fn ($item) => ! empty($item['value']) || ! empty($item['label']))->values();
    $outsideHighlights = collect($setting->outside_highlights ?? [])->filter(fn ($item) => ! empty($item['label']) || ! empty($item['details']))->values();
    $earlyHighlights = collect($setting->early_highlights ?? [])->filter(fn ($item) => ! empty($item['text']))->values();
    $mfmBatches = collect($setting->mfm_workshops_batches ?? [])->filter(fn ($item) => ! empty($item['period']) || ! empty($item['attendees']))->values();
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">
        <!-- ================= HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $pageTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/50 via-slate-900/30 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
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
                            <span class="text-white font-semibold drop-shadow-xs">{{ $breadcrumbLabel }}</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E] text-white border border-[#EF7F2E]/80 shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            {{ $heroKicker }}
                        </span>
                    </div>

                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $pageTitle }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= QUICK-JUMP SECTION NAV ================= -->
        <div class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/95 dark:bg-slate-900/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-5 sm:gap-7 overflow-x-auto no-scrollbar py-3 text-xs sm:text-sm font-semibold" aria-label="Training Sections">
                    @if ($setting->recent_section_is_active)
                        <a href="#recent-sessions" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                            <span>1. Recent Sessions</span>
                        </a>
                    @endif
                    @if ($setting->outside_section_is_active)
                        <a href="#outside-gilgit" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#2AAC59]"></span>
                            <span>2. Outside Gilgit</span>
                        </a>
                    @endif
                    @if ($setting->internships_section_is_active)
                        <a href="#isoi-internships" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                            <span>3. ISOI Internships</span>
                        </a>
                    @endif
                    @if ($setting->early_section_is_active)
                        <a href="#early-workshops" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#2AAC59]"></span>
                            <span>4. Early Workshops</span>
                        </a>
                    @endif
                    @if ($setting->online_section_is_active)
                        <a href="#online-trainings" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            <span>5. Online Trainings</span>
                        </a>
                    @endif
                </nav>
            </div>
        </div>

        <!-- ================= INTRODUCTION OVERVIEW ================= -->
        @if ($setting->intro_is_active)
            <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/80 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>{{ $setting->intro_kicker ?: 'CONTINUOUS LEARNING' }}</span>
                            </span>

                            <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-0">
                                {{ $setting->intro_title ?: 'Learning Is Not Only For Children' }}
                            </h2>

                            @if (filled($setting->intro_description))
                                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed !mb-0">
                                    {!! nl2br(e($setting->intro_description)) !!}
                                </p>
                            @endif
                        </div>

                        @if ($introHighlights->isNotEmpty())
                            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5 sm:gap-4">
                                @foreach ($introHighlights as $index => $stat)
                                    @php
                                        $isOrange = $index % 2 === 0;
                                    @endphp
                                    <div class="p-4 sm:p-5 rounded-2xl {{ $isOrange ? 'bg-orange-50/75 dark:bg-slate-900 border-orange-200/70 dark:border-slate-800 hover:border-[#EF7F2E]/50' : 'bg-emerald-50/75 dark:bg-slate-900 border-emerald-200/70 dark:border-slate-800 hover:border-[#2AAC59]/50' }} border transition-all shadow-2xs">
                                        <div class="flex items-center gap-2.5 mb-1.5">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $isOrange ? 'bg-[#EF7F2E]' : 'bg-[#2AAC59]' }}"></span>
                                            <span class="text-base sm:text-lg font-extrabold {{ $isOrange ? 'text-[#D96B1D] dark:text-orange-400' : 'text-[#187A3C] dark:text-emerald-400' }} tracking-tight">
                                                {{ $stat['value'] ?? '' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-snug !mb-0">
                                            {{ $stat['label'] ?? '' }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 1: RECENT SESSIONS AT MFF ================= -->
        @if ($setting->recent_section_is_active)
            <section
                id="recent-sessions"
                x-data="{
                    activeGroup: 'all',
                    query: @js($search),
                    matches(text) {
                        if (!this.query || this.query.trim() === '') return true;
                        return text.toLowerCase().includes(this.query.trim().toLowerCase());
                    }
                }"
                class="scroll-mt-28 py-12 sm:py-16 lg:py-20 bg-slate-50/80 dark:bg-slate-900/40 border-t border-slate-200/80 dark:border-slate-800 transition-colors"
            >
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
                        <div class="max-w-2xl">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>{{ $setting->recent_section_kicker ?: '01 • ON CAMPUS & PARTNERSHIPS' }}</span>
                            </span>
                            <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-2">
                                1. {{ $setting->recent_section_title ?: 'Recent Sessions at MFF' }}
                            </h2>
                            @if (filled($setting->recent_section_subtitle))
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed !mb-0">
                                    {{ $setting->recent_section_subtitle }}
                                </p>
                            @endif
                        </div>

                        <!-- Filter Pills & Instant Search -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <div class="inline-flex items-center p-1 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xs">
                                <button
                                    type="button"
                                    @click="activeGroup = 'all'"
                                    :class="activeGroup === 'all' ? 'bg-[#EF7F2E] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E]'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer whitespace-nowrap"
                                >
                                    All ({{ $recentMff->count() + $recentPartner->count() }})
                                </button>
                                <button
                                    type="button"
                                    @click="activeGroup = 'mff'"
                                    :class="activeGroup === 'mff' ? 'bg-[#EF7F2E] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E]'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer whitespace-nowrap"
                                >
                                    MFF Team ({{ $recentMff->count() }})
                                </button>
                                <button
                                    type="button"
                                    @click="activeGroup = 'partner'"
                                    :class="activeGroup === 'partner' ? 'bg-[#2AAC59] text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-[#2AAC59]'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer whitespace-nowrap"
                                >
                                    Guests &amp; Partners ({{ $recentPartner->count() }})
                                </button>
                            </div>

                            <div class="relative w-full sm:w-56">
                                <svg class="w-4 h-4 text-[#EF7F2E] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input
                                    type="text"
                                    x-model="query"
                                    placeholder="Filter sessions..."
                                    aria-label="Filter recent sessions"
                                    class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Subgroup 1A: Led by the MFF Team -->
                    @if ($recentMff->isNotEmpty())
                        <div x-show="activeGroup === 'all' || activeGroup === 'mff'" class="mb-12">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="w-9 h-9 rounded-xl bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white !mb-0">
                                        Led by the MFF Team
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 !mb-0">Internal capacity building facilitated by MFF specialists and leadership</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach ($recentMff as $session)
                                    @php
                                        $searchBlob = trim($session->title.' '.$session->facilitator.' '.$session->audience.' '.strip_tags((string) $session->description));
                                    @endphp
                                    <article
                                        x-show="matches(@js($searchBlob))"
                                        class="relative bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-xs hover:shadow-xl border border-slate-200/80 dark:border-slate-800 hover:border-[#EF7F2E]/40 transition-all duration-300 hover:-translate-y-0.5 flex flex-col justify-between overflow-hidden group"
                                    >
                                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-[#EF7F2E] to-amber-400"></div>

                                        <div>
                                            @if ($session->image_url)
                                                <div class="aspect-[16/9] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 mb-4">
                                                    <img src="{{ $session->image_url }}" alt="{{ $session->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                                                </div>
                                            @endif

                                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-100/90 text-[#D96B1D] dark:bg-orange-950/70 dark:text-orange-300">
                                                    Led by MFF Team
                                                </span>
                                                @if ($session->period)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                        {{ $session->period }}
                                                    </span>
                                                @endif
                                                @if ($session->is_featured)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#EF7F2E] text-white">
                                                        Featured
                                                    </span>
                                                @endif
                                            </div>

                                            <h4 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug mb-2.5 group-hover:text-[#EF7F2E] transition-colors">
                                                {{ $session->title }}
                                            </h4>

                                            @if ($session->facilitator || $session->audience)
                                                <div class="space-y-1.5 mb-3.5 text-xs text-slate-600 dark:text-slate-400 bg-orange-50/50 dark:bg-slate-800/60 rounded-xl p-3 border border-orange-100/80 dark:border-slate-700/60">
                                                    @if ($session->facilitator)
                                                        <div class="flex items-start gap-2">
                                                            <svg class="w-4 h-4 text-[#EF7F2E] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                            </svg>
                                                            <span class="italic font-medium text-slate-700 dark:text-slate-200">{{ $session->facilitator }}</span>
                                                        </div>
                                                    @endif
                                                    @if ($session->audience)
                                                        <div class="flex items-start gap-2">
                                                            <svg class="w-4 h-4 text-[#2AAC59] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                            </svg>
                                                            <span>{{ $session->audience }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif

                                            @if (filled($session->description))
                                                <div class="program-rich-content text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                                    {!! $session->description !!}
                                                </div>
                                            @endif

                                            @if (! empty($session->highlights))
                                                <ul class="mt-3 space-y-1.5 pl-0 list-none">
                                                    @foreach ($session->highlights as $point)
                                                        <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E] mt-2 shrink-0"></span>
                                                            <span>{{ is_array($point) ? ($point['point'] ?? '') : $point }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>

                                        @if (filled($session->external_url))
                                            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                                                <a href="{{ $session->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#EF7F2E] hover:text-[#D96B1D] !no-underline">
                                                    <span>View Session Resource</span>
                                                    <span>&rarr;</span>
                                                </a>
                                            </div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Subgroup 1B: With Guest Experts and Partners -->
                    @if ($recentPartner->isNotEmpty())
                        <div x-show="activeGroup === 'all' || activeGroup === 'partner'">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-[#2AAC59] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white !mb-0">
                                        With Guest Experts and Partners
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 !mb-0">Specialized trainings delivered with visiting experts, AKU-EB, PSL, and partner institutions</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($recentPartner as $session)
                                    @php
                                        $searchBlob = trim($session->title.' '.$session->facilitator.' '.$session->partner_or_institute.' '.$session->audience.' '.strip_tags((string) $session->description));
                                    @endphp
                                    <article
                                        x-show="matches(@js($searchBlob))"
                                        class="relative bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-xs hover:shadow-xl border border-slate-200/80 dark:border-slate-800 hover:border-[#2AAC59]/45 transition-all duration-300 hover:-translate-y-0.5 flex flex-col justify-between overflow-hidden group"
                                    >
                                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-[#2AAC59] to-teal-400"></div>

                                        <div>
                                            @if ($session->image_url)
                                                <div class="aspect-[16/9] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 mb-4">
                                                    <img src="{{ $session->image_url }}" alt="{{ $session->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                                                </div>
                                            @endif

                                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-100/90 text-[#187A3C] dark:bg-emerald-950/70 dark:text-emerald-300">
                                                    Guest Experts &amp; Partners
                                                </span>
                                                @if ($session->period)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                        {{ $session->period }}
                                                    </span>
                                                @endif
                                            </div>

                                            <h4 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug mb-2.5 group-hover:text-[#2AAC59] transition-colors">
                                                {{ $session->title }}
                                            </h4>

                                            @if ($session->facilitator || $session->partner_or_institute || $session->audience)
                                                <div class="space-y-1.5 mb-3.5 text-xs text-slate-600 dark:text-slate-400 bg-emerald-50/50 dark:bg-slate-800/60 rounded-xl p-3 border border-emerald-100/80 dark:border-slate-700/60">
                                                    @if ($session->partner_or_institute)
                                                        <div class="flex items-start gap-2">
                                                            <svg class="w-4 h-4 text-[#2AAC59] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                                            </svg>
                                                            <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $session->partner_or_institute }}</span>
                                                        </div>
                                                    @endif
                                                    @if ($session->facilitator)
                                                        <div class="flex items-start gap-2">
                                                            <svg class="w-4 h-4 text-[#EF7F2E] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                            </svg>
                                                            <span class="italic font-medium text-slate-700 dark:text-slate-200">{{ $session->facilitator }}</span>
                                                        </div>
                                                    @endif
                                                    @if ($session->audience)
                                                        <div class="flex items-start gap-2">
                                                            <svg class="w-4 h-4 text-slate-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            </svg>
                                                            <span>{{ $session->audience }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif

                                            @if (filled($session->description))
                                                <div class="program-rich-content text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                                    {!! $session->description !!}
                                                </div>
                                            @endif

                                            @if (! empty($session->highlights))
                                                <ul class="mt-3 space-y-1.5 pl-0 list-none">
                                                    @foreach ($session->highlights as $point)
                                                        <li class="flex items-start gap-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59] mt-2 shrink-0"></span>
                                                            <span>{{ is_array($point) ? ($point['point'] ?? '') : $point }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>

                                        @if (filled($session->external_url))
                                            <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                                                <a href="{{ $session->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2AAC59] hover:text-[#187A3C] !no-underline">
                                                    <span>View Partner Details</span>
                                                    <span>&rarr;</span>
                                                </a>
                                            </div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- ================= SECTION 2: TRAINING OUTSIDE GILGIT (PAST YEARS) ================= -->
        @if ($setting->outside_section_is_active)
            <section
                id="outside-gilgit"
                x-data="{
                    tableQuery: '',
                    rowMatches(text) {
                        if (!this.tableQuery || this.tableQuery.trim() === '') return true;
                        return text.toLowerCase().includes(this.tableQuery.trim().toLowerCase());
                    }
                }"
                class="scroll-mt-28 py-12 sm:py-16 lg:py-20 bg-[#FDF6EB] dark:bg-slate-950 border-t border-amber-200/60 dark:border-slate-800 transition-colors"
            >
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="max-w-3xl mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                            <span>{{ $setting->outside_section_kicker ?: '02 • NATIONAL INSTITUTIONS' }}</span>
                        </span>
                        <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-3">
                            2. {{ $setting->outside_section_title ?: 'Training Outside Gilgit (Past Years)' }}
                        </h2>
                        @if (filled($setting->outside_section_description))
                            <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed !mb-0">
                                {!! nl2br(e($setting->outside_section_description)) !!}
                            </p>
                        @endif
                    </div>

                    <!-- Summary Highlights Cards -->
                    @if ($outsideHighlights->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5 mb-12">
                            @foreach ($outsideHighlights as $index => $item)
                                @php
                                    $accentOrange = $index % 2 === 0;
                                @endphp
                                <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-amber-200/70 dark:border-slate-800 shadow-2xs hover:shadow-md transition-all flex items-start gap-3.5">
                                    <span class="w-8 h-8 rounded-xl {{ $accentOrange ? 'bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/70 dark:text-orange-400' : 'bg-emerald-100 text-[#2AAC59] dark:bg-emerald-950/70 dark:text-emerald-400' }} flex items-center justify-center font-extrabold text-xs shrink-0">
                                        {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-snug mb-1">
                                            {{ $item['label'] ?? '' }}
                                        </h3>
                                        <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed !mb-0">
                                            {{ $item['details'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Long Training Programmes Table -->
                    @if ($longProgrammes->isNotEmpty())
                        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-amber-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                            <div class="h-1 w-full bg-gradient-to-r from-[#EF7F2E] via-[#2AAC59] to-[#EF7F2E]"></div>

                            <div class="p-5 sm:p-6 border-b border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white !mb-1">
                                        {{ $setting->long_programmes_title ?: 'Long training programmes (usually 9 to 12 months)' }}
                                    </h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 !mb-0">
                                        {{ $longProgrammes->count() }} recorded long-term staff placements across leading national institutions
                                    </p>
                                </div>

                                <div class="relative w-full sm:w-64">
                                    <svg class="w-4 h-4 text-[#EF7F2E] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input
                                        type="text"
                                        x-model="tableQuery"
                                        placeholder="Search year, participant, institute..."
                                        aria-label="Search long training programmes"
                                        class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-hidden focus:border-[#EF7F2E] focus:ring-2 focus:ring-[#EF7F2E]/20 transition-all"
                                    >
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-[#0F172A] text-white text-[11px] sm:text-xs font-bold uppercase tracking-wider">
                                            <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Year</th>
                                            <th class="py-3.5 px-4 sm:px-6">Participant</th>
                                            <th class="py-3.5 px-4 sm:px-6">Training</th>
                                            <th class="py-3.5 px-4 sm:px-6">Institute</th>
                                            <th class="py-3.5 px-4 sm:px-6">Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200/80 dark:divide-slate-800 text-xs sm:text-sm">
                                        @foreach ($longProgrammes as $row)
                                            @php
                                                $rowSearch = trim($row->period.' '.$row->participant_name.' '.$row->title.' '.$row->partner_or_institute.' '.$row->remarks);
                                            @endphp
                                            <tr
                                                x-show="rowMatches(@js($rowSearch))"
                                                class="odd:bg-white even:bg-orange-50/35 dark:odd:bg-slate-900 dark:even:bg-slate-800/40 hover:bg-orange-50/80 dark:hover:bg-slate-800/80 transition-colors"
                                            >
                                                <td class="py-3.5 px-4 sm:px-6 font-bold text-[#D96B1D] dark:text-orange-400 whitespace-nowrap">
                                                    {{ $row->period ?: '—' }}
                                                </td>
                                                <td class="py-3.5 px-4 sm:px-6 font-semibold text-slate-900 dark:text-white">
                                                    {{ $row->participant_name ?: '—' }}
                                                </td>
                                                <td class="py-3.5 px-4 sm:px-6 text-slate-700 dark:text-slate-200">
                                                    {{ $row->title }}
                                                </td>
                                                <td class="py-3.5 px-4 sm:px-6">
                                                    @if ($row->partner_or_institute)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100/80 dark:bg-emerald-950/60 text-[#187A3C] dark:text-emerald-300">
                                                            {{ $row->partner_or_institute }}
                                                        </span>
                                                    @else
                                                        <span class="text-slate-400">—</span>
                                                    @endif
                                                </td>
                                                <td class="py-3.5 px-4 sm:px-6 text-slate-600 dark:text-slate-400">
                                                    {{ $row->remarks ?: '—' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- ================= SECTION 3: TEACHERS' EXPERIENCES: INTERNSHIPS AT ISOI ================= -->
        @if ($setting->internships_section_is_active && $isoiInternships->isNotEmpty())
            <section id="isoi-internships" class="scroll-mt-28 py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $setting->internships_section_kicker ?: '03 • TEACHER INTERNSHIPS' }}</span>
                        </span>
                        <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-3">
                            3. {{ $setting->internships_section_title ?: "Teachers' Experiences: Internships at ISOI" }}
                        </h2>
                        @if (filled($setting->internships_section_description))
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed !mb-0">
                                {!! nl2br(e($setting->internships_section_description)) !!}
                            </p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($isoiInternships as $index => $internship)
                            @php
                                $teacherName = $internship->participant_name ?: $internship->title;
                                $cleanName = preg_replace('/^(Ms\.|Mrs\.|Mr\.|Miss|Dr\.)\s*/i', '', $teacherName);
                                $initials = collect(explode(' ', trim((string) $cleanName)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn (string $part): string => strtoupper(substr($part, 0, 1)))
                                    ->implode('');
                                $isOrange = $index % 2 === 0;
                            @endphp
                            <article class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-xs hover:shadow-xl border border-slate-200/80 dark:border-slate-800 {{ $isOrange ? 'hover:border-[#EF7F2E]/40' : 'hover:border-[#2AAC59]/40' }} transition-all duration-300 hover:-translate-y-0.5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center gap-3.5 mb-4">
                                        @if ($internship->image_url)
                                            <img src="{{ $internship->image_url }}" alt="{{ $teacherName }}" class="w-12 h-12 rounded-2xl object-cover ring-2 {{ $isOrange ? 'ring-[#EF7F2E]/40' : 'ring-[#2AAC59]/40' }} shrink-0" loading="lazy">
                                        @else
                                            <div class="w-12 h-12 rounded-2xl {{ $isOrange ? 'bg-gradient-to-br from-[#EF7F2E] to-[#D96B1D]' : 'bg-gradient-to-br from-[#2AAC59] to-[#187A3C]' }} text-white flex items-center justify-center font-extrabold text-sm shadow-xs shrink-0">
                                                {{ $initials ?: 'MF' }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug truncate !mb-0.5">
                                                {{ $teacherName }}
                                            </h3>
                                            @if ($internship->period)
                                                <span class="inline-flex items-center text-xs font-semibold italic {{ $isOrange ? 'text-[#D96B1D] dark:text-orange-400' : 'text-[#187A3C] dark:text-emerald-400' }}">
                                                    {{ $internship->period }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    @if (! empty($internship->highlights))
                                        <ul class="space-y-2.5 pl-0 list-none !mb-0">
                                            @foreach ($internship->highlights as $point)
                                                <li class="flex items-start gap-2.5 text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed">
                                                    <svg class="w-4 h-4 {{ $isOrange ? 'text-[#EF7F2E]' : 'text-[#2AAC59]' }} shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    <span>{{ is_array($point) ? ($point['point'] ?? '') : $point }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    @if (filled($internship->description))
                                        <div class="program-rich-content text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 mt-3">
                                            {!! $internship->description !!}
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 4: EARLY TRAINING AND WORKSHOPS IN GILGIT ================= -->
        @if ($setting->early_section_is_active)
            <section id="early-workshops" class="scroll-mt-28 py-12 sm:py-16 lg:py-20 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-3xl mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                            <span>{{ $setting->early_section_kicker ?: '04 • LOCAL FOUNDATIONS' }}</span>
                        </span>
                        <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-0">
                            4. {{ $setting->early_section_title ?: 'Early Training and Workshops in Gilgit' }}
                        </h2>
                    </div>

                    <!-- 4 Foundational Gilgit Milestones -->
                    @if ($earlyHighlights->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
                            @foreach ($earlyHighlights as $index => $highlight)
                                @php
                                    $accentOrange = $index % 2 === 0;
                                @endphp
                                <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 sm:p-6 border border-slate-200/80 dark:border-slate-800 shadow-2xs flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-xl {{ $accentOrange ? 'bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/70 dark:text-orange-400' : 'bg-emerald-100 text-[#2AAC59] dark:bg-emerald-950/70 dark:text-emerald-400' }} flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed !mb-0">
                                        {{ $highlight['text'] ?? '' }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Featured Panel: Workshops by MFM Staff for Teachers and Mothers -->
                    @if (filled($setting->mfm_workshops_title) || filled($setting->mfm_workshops_facilitators) || $mfmBatches->isNotEmpty())
                        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                            <div class="bg-gradient-to-r from-[#0F172A] via-[#162440] to-[#0F172A] px-6 sm:px-8 py-6 text-white relative overflow-hidden">
                                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-[#2AAC59] via-[#EF7F2E] to-[#2AAC59]"></div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-orange-300 border border-[#EF7F2E]/30 mb-2">
                                    Community Outreach &amp; Montessori Training
                                </span>
                                <h3 class="text-lg sm:text-xl font-bold !text-white !mb-0">
                                    {{ $setting->mfm_workshops_title ?: 'Workshops by MFM staff for teachers and mothers: Montessori Methodology' }}
                                </h3>
                            </div>

                            <div class="p-6 sm:p-8 space-y-6">
                                @if (filled($setting->mfm_workshops_facilitators))
                                    <div class="p-4 sm:p-5 rounded-2xl bg-[#FDF6EB] dark:bg-slate-800/80 border border-amber-200/70 dark:border-slate-700 flex items-start gap-3.5">
                                        <span class="w-9 h-9 rounded-xl bg-[#EF7F2E] text-white flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </span>
                                        <div>
                                            <div class="text-xs font-extrabold uppercase tracking-wider text-[#D96B1D] dark:text-orange-400 mb-1">
                                                Facilitators (Both Batches)
                                            </div>
                                            <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed !mb-0">
                                                {{ $setting->mfm_workshops_facilitators }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                @if ($mfmBatches->isNotEmpty())
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                        @foreach ($mfmBatches as $batchIndex => $batch)
                                            <div class="rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60">
                                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold {{ $batchIndex % 2 === 0 ? 'bg-orange-100 text-[#D96B1D] dark:bg-orange-950/70 dark:text-orange-300' : 'bg-emerald-100 text-[#187A3C] dark:bg-emerald-950/70 dark:text-emerald-300' }} mb-3">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    <span>{{ $batch['period'] ?? '' }}</span>
                                                </div>
                                                <p class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-relaxed !mb-0">
                                                    <span class="font-semibold text-slate-900 dark:text-white">Attended by:</span> {{ $batch['attendees'] ?? '' }}
                                                </p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Additional Early Workshop Records from CMS -->
                    @if ($earlyWorkshops->isNotEmpty())
                        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($earlyWorkshops as $workshop)
                                <article class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        @if ($workshop->period)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-[#187A3C] dark:bg-emerald-950/70 dark:text-emerald-300">
                                                {{ $workshop->period }}
                                            </span>
                                        @endif
                                        @if ($workshop->partner_or_institute)
                                            <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $workshop->partner_or_institute }}</span>
                                        @endif
                                    </div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white mb-2">{{ $workshop->title }}</h3>
                                    @if ($workshop->facilitator)
                                        <p class="text-xs italic text-slate-600 dark:text-slate-400 mb-2">Facilitator: {{ $workshop->facilitator }}</p>
                                    @endif
                                    @if (filled($workshop->description))
                                        <div class="program-rich-content text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                            {!! $workshop->description !!}
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- ================= SECTION 5: ONLINE TRAININGS & SESSIONS ================= -->
        @if ($setting->online_section_is_active)
            <section id="online-trainings" class="scroll-mt-28 py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto mb-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                            <span>{{ $setting->online_section_kicker ?: '05 • VIRTUAL LEARNING' }}</span>
                        </span>
                        <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-2">
                            5. {{ $setting->online_section_title ?: 'Online Trainings & Sessions' }}
                        </h2>
                        @if (filled($setting->online_section_subtitle))
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed !mb-0">
                                {{ $setting->online_section_subtitle }}
                            </p>
                        @endif
                    </div>

                    @if ($onlineSessions->isNotEmpty())
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($onlineSessions as $online)
                                <article class="relative bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-xs hover:shadow-xl border border-slate-200/80 dark:border-slate-800 hover:border-sky-400/50 transition-all duration-300 hover:-translate-y-0.5 flex flex-col justify-between overflow-hidden group">
                                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-sky-500 to-[#2AAC59]"></div>

                                    <div>
                                        @if ($online->image_url)
                                            <div class="aspect-[16/9] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 mb-4">
                                                <img src="{{ $online->image_url }}" alt="{{ $online->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                                            </div>
                                        @endif

                                        <div class="flex flex-wrap items-center gap-2 mb-3">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-sky-100 text-sky-700 dark:bg-sky-950/70 dark:text-sky-300">
                                                Online Session
                                            </span>
                                            @if ($online->period)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                    {{ $online->period }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug mb-2 group-hover:text-[#EF7F2E] transition-colors">
                                            {{ $online->title }}
                                        </h3>

                                        @if ($online->facilitator || $online->partner_or_institute || $online->audience)
                                            <div class="text-xs text-slate-600 dark:text-slate-400 space-y-1 mb-3">
                                                @if ($online->facilitator)
                                                    <p class="italic !mb-0">Facilitator: {{ $online->facilitator }}</p>
                                                @endif
                                                @if ($online->partner_or_institute)
                                                    <p class="font-semibold text-slate-700 dark:text-slate-200 !mb-0">{{ $online->partner_or_institute }}</p>
                                                @endif
                                                @if ($online->audience)
                                                    <p class="!mb-0">{{ $online->audience }}</p>
                                                @endif
                                            </div>
                                        @endif

                                        @if (filled($online->description))
                                            <div class="program-rich-content text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                                {!! $online->description !!}
                                            </div>
                                        @endif
                                    </div>

                                    @if (filled($online->external_url))
                                        <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
                                            <a
                                                href="{{ $online->external_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs font-bold transition-all shadow-xs !no-underline"
                                            >
                                                <span>Open Session Link</span>
                                                <span>&rarr;</span>
                                            </a>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="max-w-2xl mx-auto text-center py-10 px-6 rounded-3xl bg-[#FDF6EB] dark:bg-slate-900 border border-dashed border-amber-300 dark:border-slate-700">
                            <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <p class="text-sm sm:text-base font-semibold italic text-slate-700 dark:text-slate-300 !mb-0">
                                {{ $setting->online_empty_message ?: 'Details to be added.' }}
                            </p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- ================= CALL TO ACTION BANNER ================= -->
        <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 transition-colors border-t border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl {{ $cta?->background_classes ?? 'bg-gradient-to-r from-[#EF7F2E] via-[#E26F1E] to-[#2AAC59]' }} text-white p-8 sm:p-12 lg:p-14 shadow-xl">
                    <div class="absolute inset-0 bg-[radial-gradient(#ffffff18_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none opacity-60"></div>
                    <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

                    <div class="relative z-10 max-w-3xl space-y-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                            <span>{{ $cta?->badge_text ?? 'Partner In Capacity Building' }}</span>
                        </span>

                        <h2 class="!text-lg sm:!text-xl lg:!text-2xl font-black !text-white tracking-tight leading-snug">
                            {{ $cta?->heading ?? 'Collaborate With Us on Teacher & Staff Development' }}
                        </h2>

                        <p class="text-sm sm:text-base text-white/95 leading-relaxed font-medium">
                            {{ $cta?->description ?? 'Whether you are a specialist facilitator, partner university, or donor supporting teacher training scholarships, your partnership multiplies impact across Gilgit-Baltistan.' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a
                                href="{{ $cta?->primary_button_url ? (str_starts_with($cta->primary_button_url, 'http') ? $cta->primary_button_url : url($cta->primary_button_url)) : route('volunteer') }}"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-[#212529] font-bold text-xs sm:text-sm hover:bg-slate-100 transition shadow-md !no-underline"
                            >
                                <span>{{ $cta?->primary_button_text ?? 'Facilitate or Volunteer' }}</span>
                                <span>&rarr;</span>
                            </a>
                            <a
                                href="{{ $cta?->secondary_button_url ? (str_starts_with($cta->secondary_button_url, 'http') ? $cta->secondary_button_url : url($cta->secondary_button_url)) : route('contact') }}"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-black/20 hover:bg-black/30 border border-white/40 text-white font-bold text-xs sm:text-sm transition !no-underline"
                            >
                                <span>{{ $cta?->secondary_button_text ?? 'Contact Our Team' }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
