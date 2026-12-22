@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $careerSetting = $careerSetting ?? rescue(fn () => \App\Models\CareerSetting::current(), null, false);
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $heroTitle = $careerSetting?->hero_title ?: 'Careers & Vacancies at MFF';
    $heroSubtitle = $careerSetting?->hero_subtitle ?: 'Join our passionate team of educators, specialized therapists, and development professionals shaping inclusive education in Gilgit-Baltistan.';
    $heroBgImage = $careerSetting?->breadcrumb_image_url ?? ($siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png'));
    $breadcrumbLabel = $careerSetting?->hero_breadcrumb_label ?: 'Careers';

    $openJobsPayload = $openJobs->map(function ($j) {
        return [
            'id' => $j->id,
            'title' => (string) $j->title,
            'slug' => (string) $j->slug,
            'department' => (string) $j->department,
            'employment_type' => (string) $j->employment_type,
            'location' => (string) $j->location,
            'experience_level' => (string) $j->experience_level,
            'salary_range' => (string) ($j->salary_range ?? ''),
            'positions_count' => (int) $j->positions_count,
            'description_preview' => strip_tags((string) $j->description),
            'posted_date' => $j->posted_date ? $j->posted_date->format('M d, Y') : '',
            'closing_date' => $j->closing_date ? $j->closing_date->format('M d, Y') : '',
            'days_remaining' => $j->daysRemaining(),
            'is_featured' => (bool) $j->is_featured,
            'url' => route('careers.show', $j->slug),
        ];
    })->values();

    $archivedJobsPayload = $archivedJobs->map(function ($j) {
        return [
            'id' => $j->id,
            'title' => (string) $j->title,
            'slug' => (string) $j->slug,
            'department' => (string) $j->department,
            'employment_type' => (string) $j->employment_type,
            'location' => (string) $j->location,
            'experience_level' => (string) $j->experience_level,
            'positions_count' => (int) $j->positions_count,
            'description_preview' => strip_tags((string) $j->description),
            'posted_date' => $j->posted_date ? $j->posted_date->format('M d, Y') : '',
            'closing_date' => $j->closing_date ? $j->closing_date->format('M d, Y') : '',
            'status' => (string) $j->status,
            'url' => route('careers.show', $j->slug),
        ];
    })->values();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $heroTitle }} — {{ $schoolName }}</title>
    <meta name="description" content="{{ $heroSubtitle }}">
    <meta property="og:title" content="{{ $heroTitle }} — {{ $schoolName }}">
    <meta property="og:description" content="{{ $heroSubtitle }}">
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
    class="min-h-full flex flex-col font-sans bg-slate-50/70 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="{
        currentTab: '{{ $activeTab ?? 'open' }}',
        searchQuery: '',
        selectedDepartment: 'all',
        openJobs: {{ Js::from($openJobsPayload) }},
        archivedJobs: {{ Js::from($archivedJobsPayload) }},
        showArchivesSetting: {{ $careerSetting?->show_archived_jobs ? 'true' : 'false' }},

        get activeList() {
            return this.currentTab === 'open' ? this.openJobs : this.archivedJobs;
        },

        get filteredJobs() {
            return this.activeList.filter(job => {
                const matchDept = (this.selectedDepartment === 'all') || (job.department === this.selectedDepartment);
                const q = this.searchQuery.trim().toLowerCase();
                if (!q) return matchDept;

                const matchQuery = (job.title && job.title.toLowerCase().includes(q)) ||
                                   (job.department && job.department.toLowerCase().includes(q)) ||
                                   (job.employment_type && job.employment_type.toLowerCase().includes(q)) ||
                                   (job.location && job.location.toLowerCase().includes(q)) ||
                                   (job.description_preview && job.description_preview.toLowerCase().includes(q));

                return matchDept && matchQuery;
            });
        }
    }"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800/80">
            <!-- Background Image Uploaded via Admin -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $heroTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay: Balanced to show the photo while keeping text crisp -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">{{ $breadcrumbLabel }}</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#2AAC59]/20 text-[#2AAC59] border border-[#2AAC59]/30 drop-shadow-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Work With Us
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $heroTitle }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                        {{ $heroSubtitle }}
                    </p>

                    <!-- Quick Navigation Anchors -->
                    <div class="pt-1 flex flex-wrap items-center gap-2">
                        <a
                            href="#vacancies-list"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#2AAC59] hover:bg-[#23924a] text-white shadow-xs transition-all transform hover:-translate-y-0.5 !no-underline"
                        >
                            <span>Explore Current Vacancies</span>
                            <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-white/20">{{ $openJobs->count() }}</span>
                        </a>

                        @if ($careerSetting?->show_archived_jobs && $archivedJobs->isNotEmpty())
                            <button
                                type="button"
                                @click="currentTab = 'archived'; document.getElementById('vacancies-list').scrollIntoView({ behavior: 'smooth' })"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-xs transition-all cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                                <span>Past Vacancies Archive ({{ $archivedJobs->count() }})</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: HIGHLIGHTS METRICS STRIP ================= -->
        <section class="py-5 sm:py-6 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 divide-y sm:divide-y-0 md:divide-x divide-slate-200 dark:divide-slate-800">
                    <div class="flex items-center gap-3 pt-2 sm:pt-0">
                        <div class="w-10 h-10 rounded-xl bg-[#2AAC59]/10 text-[#2AAC59] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ $openJobs->count() }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Open Positions</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 sm:pl-4">
                        <div class="w-10 h-10 rounded-xl bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ $departments->count() ?: 4 }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Departments &amp; Wings</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 md:pl-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">Gilgit</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Main Campus Jutial</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 md:pl-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">100%</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Equal Opportunity</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: TABS & FILTER CONTROLS ================= -->
        <section id="vacancies-list" class="py-5 bg-slate-100/70 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-800 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                    <!-- Tab Switcher: Active Vacancies vs Archived/Past Vacancies -->
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="currentTab = 'open'"
                            :class="currentTab === 'open'
                                ? 'bg-[#2AAC59] text-white shadow-xs'
                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#2AAC59] border-slate-200 dark:border-slate-700'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-all inline-flex items-center gap-2 cursor-pointer"
                        >
                            <span class="w-2 h-2 rounded-full" :class="currentTab === 'open' ? 'bg-white' : 'bg-emerald-500'"></span>
                            <span>Current Openings</span>
                            <span
                                :class="currentTab === 'open' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'"
                                class="px-2 py-0.5 rounded-full text-xs font-bold"
                                x-text="openJobs.length"
                            ></span>
                        </button>

                        @if ($careerSetting?->show_archived_jobs)
                            <button
                                type="button"
                                @click="currentTab = 'archived'"
                                :class="currentTab === 'archived'
                                    ? 'bg-[#EF7F2E] text-white shadow-xs'
                                    : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-all inline-flex items-center gap-2 cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                                <span>Past Vacancies Archive</span>
                                <span
                                    :class="currentTab === 'archived' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'"
                                    class="px-2 py-0.5 rounded-full text-xs font-bold"
                                    x-text="archivedJobs.length"
                                ></span>
                            </button>
                        @endif
                    </div>

                    <!-- Search Input & Department Filter -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <select
                            x-model="selectedDepartment"
                            class="px-3 py-2 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                        >
                            <option value="all">All Departments</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>

                        <div class="relative w-full sm:w-60">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                            <input
                                type="text"
                                x-model="searchQuery"
                                placeholder="Search by role, keyword..."
                                class="w-full pl-9 pr-8 py-2 text-xs rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59] transition-all"
                            >
                            <button
                                type="button"
                                x-show="searchQuery"
                                x-cloak
                                @click="searchQuery = ''"
                                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= SECTION 4: JOBS DIRECTORY GRID ================= -->
        <section class="py-10 sm:py-16 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- ARCHIVE NOTICE BANNER (when viewing archived tab) -->
                <div
                    x-show="currentTab === 'archived'"
                    x-cloak
                    class="mb-8 p-4 sm:p-5 rounded-2xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/80 flex items-start gap-3.5 text-amber-900 dark:text-amber-200"
                >
                    <div class="p-2 rounded-xl bg-amber-500 text-white shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-amber-950 dark:text-amber-100">Past Vacancies &amp; Closed Opportunities Archive</h3>
                        <p class="text-xs text-amber-800 dark:text-amber-300 mt-1 leading-relaxed">
                            These vacancies are preserved for institutional transparency, historical record, and candidate reference. Application deadlines for all positions in this section have passed.
                        </p>
                    </div>
                </div>

                <!-- Empty State -->
                <div
                    x-show="filteredJobs.length === 0"
                    x-cloak
                    class="py-16 text-center bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800"
                >
                    <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">
                        <span x-text="currentTab === 'open' ? 'No Open Vacancies Found' : 'No Archived Vacancies Found'"></span>
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md mx-auto mt-1">
                        <span x-show="searchQuery || selectedDepartment !== 'all'">Try adjusting your keyword or clearing filters.</span>
                        <span x-show="!searchQuery && selectedDepartment === 'all'">We currently do not have vacancies matching this category. Feel free to send your speculative CV to our HR department.</span>
                    </p>
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <button
                            type="button"
                            @click="searchQuery = ''; selectedDepartment = 'all'"
                            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#2AAC59] text-white hover:bg-[#23924a] transition-colors cursor-pointer"
                        >
                            Reset Filters
                        </button>
                    </div>
                </div>

                <!-- Job Listings Cards -->
                <div
                    x-show="filteredJobs.length > 0"
                    class="space-y-4 sm:space-y-5"
                >
                    <template x-for="job in filteredJobs" :key="job.id">
                        <div
                            class="bg-white dark:bg-slate-900 rounded-2xl border transition-all duration-200 p-5 sm:p-7 flex flex-col md:flex-row md:items-center justify-between gap-5 relative group"
                            :class="currentTab === 'open'
                                ? 'border-slate-200/90 dark:border-slate-800 hover:border-[#2AAC59] shadow-xs hover:shadow-md'
                                : 'border-slate-200/70 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/40 opacity-90 hover:opacity-100'"
                        >
                            <!-- Left Info Column -->
                            <div class="flex-1 max-w-3xl">
                                <!-- Tags & Meta Badges -->
                                <div class="flex flex-wrap items-center gap-2 mb-2.5">
                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-[#2AAC59]/10 text-[#2AAC59] border border-[#2AAC59]/20"
                                        x-text="job.department"
                                    ></span>

                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300"
                                        x-text="job.employment_type"
                                    ></span>

                                    <span
                                        class="px-2.5 py-0.5 rounded-md text-[11px] font-medium text-slate-500 dark:text-slate-400 inline-flex items-center gap-1"
                                    >
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        </svg>
                                        <span x-text="job.location"></span>
                                    </span>

                                    <span
                                        x-show="job.experience_level"
                                        class="px-2.5 py-0.5 rounded-md text-[11px] font-medium text-slate-500 dark:text-slate-400"
                                    >
                                        Exp: <strong class="text-slate-700 dark:text-slate-200" x-text="job.experience_level"></strong>
                                    </span>
                                </div>

                                <!-- Job Title -->
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight group-hover:text-[#2AAC59] transition-colors">
                                    <a :href="job.url" class="!no-underline hover:text-[#2AAC59]" x-text="job.title"></a>
                                </h3>

                                <!-- Description Snippet -->
                                <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed font-normal" x-text="job.description_preview"></p>

                                <!-- Footer Details -->
                                <div class="mt-3.5 flex flex-wrap items-center gap-4 text-xs text-slate-500 dark:text-slate-400">
                                    <span>Posted: <span class="font-medium text-slate-700 dark:text-slate-300" x-text="job.posted_date"></span></span>
                                    <span>&bull;</span>
                                    <template x-if="currentTab === 'open'">
                                        <div class="flex items-center gap-1.5">
                                            <span>Deadline: <strong class="text-slate-800 dark:text-slate-200" x-text="job.closing_date"></strong></span>
                                            <span
                                                class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold"
                                                :class="job.days_remaining <= 3 ? 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300'"
                                                x-text="job.days_remaining === 0 ? 'Closes today!' : job.days_remaining + ' days left'"
                                            ></span>
                                        </div>
                                    </template>
                                    <template x-if="currentTab === 'archived'">
                                        <div class="flex items-center gap-1.5 text-amber-700 dark:text-amber-400">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>Closed on <strong x-text="job.closing_date"></strong></span>
                                            <span class="ml-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300">Archived</span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Right CTA Column -->
                            <div class="shrink-0 flex sm:flex-col items-center sm:items-end justify-between sm:justify-center gap-2.5 pt-3 md:pt-0 border-t md:border-t-0 border-slate-100 dark:border-slate-800">
                                <template x-if="currentTab === 'open'">
                                    <a
                                        :href="job.url"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-[#2AAC59] hover:bg-[#23924a] text-white shadow-xs hover:shadow-sm transition-all transform hover:-translate-y-0.5 !no-underline"
                                    >
                                        <span>View Details &amp; Apply</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </a>
                                </template>

                                <template x-if="currentTab === 'archived'">
                                    <a
                                        :href="job.url"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-colors !no-underline"
                                    >
                                        <span>View Archived Details</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

            </div>
        </section>

        <!-- ================= SECTION 5: WHY WORK AT MFF & HR SPECULATIVE CTA ================= -->
        <section class="py-12 sm:py-16 bg-slate-900 text-white relative overflow-hidden border-t border-slate-800">
            <!-- Background Gradients -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#2AAC59]/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#EF7F2E]/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#2AAC59]/20 text-[#2AAC59] border border-[#2AAC59]/30 mb-3">
                            Work Culture &amp; Mission
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                            Build a Meaningful Career at Mehnaz Fatima Foundation
                        </h2>
                        <p class="mt-3 text-sm text-slate-300 leading-relaxed font-normal">
                            We bring together dedicated educators, specialized pediatric therapists, researchers, and administrators united by a singular commitment: ensuring every child, regardless of developmental or sensory challenge, receives dignifying, inclusive education in Gilgit-Baltistan.
                        </p>

                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                <div class="text-sm font-bold text-white flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#2AAC59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Continuous Training</span>
                                </div>
                                <p class="text-xs text-slate-400 mt-1">Institutional workshops in inclusive pedagogy, assistive tech, and therapies.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                                <div class="text-sm font-bold text-white flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Healthcare &amp; Benefits</span>
                                </div>
                                <p class="text-xs text-slate-400 mt-1">Health coverage, institutional support, transport, and leave privileges.</p>
                            </div>
                        </div>
                    </div>

                    <!-- HR Contact Card -->
                    <div class="p-6 sm:p-8 rounded-2xl bg-slate-950/80 border border-slate-800 shadow-xl backdrop-blur-xs">
                        <h3 class="text-lg font-bold text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#2AAC59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>Don't See Your Role Listed?</span>
                        </h3>
                        <p class="mt-2 text-xs sm:text-sm text-slate-300 leading-relaxed font-normal">
                            We are always on the lookout for talented therapists, special educators, and clinical specialists. You are welcome to submit a speculative application directly to our Human Resources department.
                        </p>

                        <div class="mt-5 space-y-2 text-xs text-slate-300">
                            <div class="flex items-center gap-2">
                                <span class="text-slate-400">HR Email:</span>
                                <a href="mailto:{{ $careerSetting?->hr_email ?: 'hro@mff.org.pk' }}" class="text-[#2AAC59] font-bold hover:underline">
                                    {{ $careerSetting?->hr_email ?: 'hro@mff.org.pk' }}
                                </a>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-slate-400">HR Phone:</span>
                                <span class="font-medium text-white">{{ $careerSetting?->hr_phone ?: '+92-5811 454966' }}</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="text-slate-400 shrink-0">Campus Address:</span>
                                <span class="font-medium text-white">Main Campus, Near Serena Hotel Jutial, Gilgit</span>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-slate-800">
                            <a
                                href="mailto:{{ $careerSetting?->hr_email ?: 'hro@mff.org.pk' }}?subject=Speculative%20Application%20-%20MFF%20Careers"
                                class="inline-flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-[#EF7F2E] hover:bg-[#d96e20] text-white shadow-xs transition-colors !no-underline"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                <span>Send Speculative Resume</span>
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
