@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $pageTitle = 'Annual Reports & Downloadable Publications';
    $pageDescription = 'Official downloadable annual reports, audited financial disclosures, and institutional governance publications of ' . $schoolName . '.';

    // Prepare JSON payload for Alpine.js table & grid filtering
    $reportsPayload = $reports->map(function ($report) {
        return [
            'id' => $report->id,
            'year' => (string) $report->year,
            'title' => (string) $report->title,
            'description' => (string) ($report->description ?? ''),
            'category' => (string) ($report->category ?: 'Annual Report'),
            'file_url' => $report->file_url,
            'view_url' => $report->view_url,
            'download_url' => $report->download_url,
            'has_file' => (bool) $report->has_file,
            'file_format' => $report->file_format ?? 'PDF',
            'file_size' => $report->file_size ?? 'PDF Document',
            'external_url' => $report->external_url,
        ];
    })->values();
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
        search: '',
        selectedYear: 'All',
        viewMode: 'table',
        reports: {{ Js::from($reportsPayload) }},
        matches(r) {
            const matchesYear = (this.selectedYear === 'All') || (r.year === this.selectedYear);
            const q = this.search.trim().toLowerCase();
            if (!q) return matchesYear;
            const matchesSearch = (r.title && r.title.toLowerCase().includes(q)) ||
                (r.description && r.description.toLowerCase().includes(q)) ||
                (r.year && r.year.toLowerCase().includes(q)) ||
                (r.category && r.category.toLowerCase().includes(q));
            return matchesYear && matchesSearch;
        },
        get filteredReports() {
            return this.reports.filter(r => this.matches(r));
        },
        get count() {
            return this.filteredReports.length;
        }
    }"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $schoolName }} Annual Reports"
                class="absolute inset-0 w-full h-full object-cover object-center transform scale-105"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation & Badge (Inline) -->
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
                            <a href="{{ url('/about') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                About Us
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Annual Reports</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            Official Downloadable Documents
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        Annual Reports &amp; Financial Statements
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        Official downloadable annual reports, audited financial disclosures, and institutional governance publications of {{ $schoolName }}. Download files directly in PDF format.
                    </p>
                </div>
            </div>
        </section>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: DOWNLOADABLE REPORTS REPOSITORY ================= -->
        <section class="py-12 sm:py-16 bg-slate-50 dark:bg-slate-900/40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Filter & Search Toolbar -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-6 shadow-sm border border-slate-200/80 dark:border-slate-800 mb-8">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

                        <!-- Year Filter Tabs -->
                        <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-2 lg:pb-0 scrollbar-none">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mr-1 hidden sm:inline">Year:</span>

                            <button
                                type="button"
                                @click="selectedYear = 'All'"
                                class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap"
                                :class="selectedYear === 'All'
                                    ? 'bg-[#EF7F2E] text-white shadow-sm'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                            >
                                All Years
                            </button>

                            @foreach ($years as $yr)
                                <button
                                    type="button"
                                    @click="selectedYear = '{{ $yr }}'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all cursor-pointer whitespace-nowrap font-mono"
                                    :class="selectedYear === '{{ $yr }}'
                                        ? 'bg-[#EF7F2E] text-white shadow-sm'
                                        : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                                >
                                    {{ $yr }}
                                </button>
                            @endforeach
                        </div>

                        <!-- Right Controls: View Switcher + Search Input -->
                        <div class="flex items-center gap-3">
                            <!-- View Switcher (Table / Grid) -->
                            <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/60 dark:border-slate-700/60 shrink-0">
                                <button
                                    type="button"
                                    @click="viewMode = 'table'"
                                    class="p-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1"
                                    :class="viewMode === 'table' ? 'bg-white dark:bg-slate-900 text-[#EF7F2E] shadow-2xs' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'"
                                    title="Table View (Downloadable List)"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                    </svg>
                                    <span class="hidden sm:inline text-[11px]">Table</span>
                                </button>
                                <button
                                    type="button"
                                    @click="viewMode = 'grid'"
                                    class="p-1.5 rounded-lg text-xs font-bold transition-all flex items-center gap-1"
                                    :class="viewMode === 'grid' ? 'bg-white dark:bg-slate-900 text-[#EF7F2E] shadow-2xs' : 'text-slate-500 hover:text-slate-900 dark:hover:text-white'"
                                    title="Grid View (Document Cards)"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                    </svg>
                                    <span class="hidden sm:inline text-[11px]">Cards</span>
                                </button>
                            </div>

                            <!-- Live Search Input -->
                            <div class="relative w-full sm:w-64">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <input
                                    type="text"
                                    x-model="search"
                                    placeholder="Search report files..."
                                    class="w-full pl-8 pr-7 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-[#EF7F2E] focus:ring-1 focus:ring-[#EF7F2E] transition"
                                >
                                <button
                                    x-show="search.length > 0"
                                    @click="search = ''"
                                    type="button"
                                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-xs"
                                    x-cloak
                                >
                                    &times;
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Status Indicator -->
                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800/60 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                        <div>
                            Showing <span class="font-bold text-slate-900 dark:text-white" x-text="count"></span>
                            <span x-text="count === 1 ? 'downloadable report' : 'downloadable reports'"></span>
                            <template x-if="selectedYear !== 'All'">
                                <span>for fiscal year <strong class="text-[#EF7F2E]" x-text="selectedYear"></strong></span>
                            </template>
                        </div>

                        <button
                            x-show="selectedYear !== 'All' || search.length > 0"
                            @click="selectedYear = 'All'; search = ''"
                            type="button"
                            class="text-xs font-semibold text-[#EF7F2E] hover:underline cursor-pointer"
                            x-cloak
                        >
                            Reset filters
                        </button>
                    </div>
                </div>

                <!-- ================= 2A: TABLE VIEW (PRIMARY DOWNLOADABLE REPOSITORY) ================= -->
                <div x-show="viewMode === 'table' && count > 0" class="w-full overflow-hidden shadow-sm border border-slate-200 dark:border-slate-800 rounded-2xl bg-white dark:bg-slate-900">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="bg-slate-900 text-white dark:bg-slate-800 border-b border-slate-800">
                                    <th scope="col" class="py-4 px-4 sm:px-6 text-xs font-bold uppercase tracking-wider w-24 sm:w-28 text-center">Year</th>
                                    <th scope="col" class="py-4 px-4 sm:px-6 text-xs font-bold uppercase tracking-wider">Report &amp; Document Details</th>
                                    <th scope="col" class="py-4 px-4 sm:px-6 text-xs font-bold uppercase tracking-wider w-36 hidden md:table-cell">Type</th>
                                    <th scope="col" class="py-4 px-4 sm:px-6 text-xs font-bold uppercase tracking-wider w-28 text-center hidden sm:table-cell">Format</th>
                                    <th scope="col" class="py-4 px-4 sm:px-6 text-xs font-bold uppercase tracking-wider text-center w-48 sm:w-56">Download File</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                <template x-for="(report, idx) in filteredReports" :key="report.id">
                                    <tr :class="idx % 2 === 0 ? 'bg-white dark:bg-slate-900' : 'bg-slate-50/60 dark:bg-slate-900/50'" class="transition-colors hover:bg-orange-50/50 dark:hover:bg-slate-800/60">

                                        <!-- Year -->
                                        <td class="py-4 px-4 sm:px-6 align-middle text-center whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center justify-center px-3 py-1 rounded-xl text-xs sm:text-sm font-black font-mono tracking-tight bg-orange-50 dark:bg-orange-950/40 text-[#EF7F2E] border border-orange-200/70 dark:border-orange-800/50 shadow-2xs"
                                                x-text="report.year"
                                            ></span>
                                        </td>

                                        <!-- Title & Summary -->
                                        <td class="py-4 px-4 sm:px-6 align-middle">
                                            <div class="flex items-start gap-3">
                                                <div class="w-8 h-8 rounded-lg bg-orange-500/10 text-[#EF7F2E] flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="font-bold text-sm sm:text-base text-slate-900 dark:text-white leading-snug" x-text="report.title"></div>
                                                    <template x-if="report.description">
                                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-2 leading-relaxed" x-text="report.description"></div>
                                                    </template>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Category -->
                                        <td class="py-4 px-4 sm:px-6 align-middle whitespace-nowrap hidden md:table-cell">
                                            <span
                                                class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200/60 dark:border-slate-700/60"
                                                x-text="report.category"
                                            ></span>
                                        </td>

                                        <!-- Format -->
                                        <td class="py-4 px-4 sm:px-6 align-middle text-center whitespace-nowrap hidden sm:table-cell">
                                            <span class="inline-flex items-center gap-1 font-bold text-xs text-slate-700 dark:text-slate-300">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                                <span x-text="report.file_format || 'PDF'"></span>
                                            </span>
                                            <template x-if="report.file_size">
                                                <div class="text-[10px] text-slate-400 font-mono mt-0.5" x-text="report.file_size"></div>
                                            </template>
                                        </td>

                                        <!-- Actions (Download & Preview) -->
                                        <td class="py-4 px-4 sm:px-6 align-middle text-center whitespace-nowrap">
                                            <template x-if="report.has_file">
                                                <div class="inline-flex items-center justify-center gap-2">
                                                    <!-- Download PDF Action -->
                                                    <a
                                                        :href="report.download_url"
                                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] active:scale-95 shadow-xs transition !no-underline"
                                                        title="Download Official PDF Report"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                        </svg>
                                                        <span>Download</span>
                                                    </a>

                                                    <!-- View / Preview Action -->
                                                    <a
                                                        :href="report.view_url"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="p-2 rounded-xl text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition !no-underline"
                                                        title="View Document in New Tab"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </template>

                                            <template x-if="!report.has_file">
                                                <a
                                                    href="{{ url('/contact') }}"
                                                    class="inline-flex items-center gap-1 text-xs font-bold text-[#EF7F2E] hover:underline"
                                                >
                                                    <span>Request Copy</span>
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ================= 2B: GRID / CARDS VIEW (DOWNLOADABLE DOCUMENT CARDS) ================= -->
                <div x-show="viewMode === 'grid' && count > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
                    <template x-for="report in filteredReports" :key="report.id">
                        <div class="group bg-white dark:bg-slate-900 rounded-2xl p-6 border border-slate-200/90 dark:border-slate-800 shadow-sm hover:shadow-xl hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/40 hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">

                            <div>
                                <!-- Top Card Row: Year Badge + Format Tag + PDF Document Icon -->
                                <div class="flex items-center justify-between gap-3 mb-4">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-xl text-xs sm:text-sm font-black font-mono tracking-tight bg-orange-50 dark:bg-orange-950/40 text-[#EF7F2E] border border-orange-200/60 dark:border-orange-800/50 shadow-2xs"
                                            x-text="report.year"
                                        ></span>
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10.5px] font-bold uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-800/60"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span x-text="report.file_format || 'PDF'"></span>
                                        </span>
                                    </div>

                                    <!-- PDF Icon -->
                                    <div class="w-10 h-10 rounded-xl bg-orange-500/10 text-[#EF7F2E] flex items-center justify-center shrink-0 group-hover:bg-[#EF7F2E] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Category Subheading -->
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mb-1" x-text="report.category"></div>

                                <!-- Report Title -->
                                <h3
                                    class="text-base sm:text-lg font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-2"
                                    x-text="report.title"
                                ></h3>

                                <!-- Report Description -->
                                <template x-if="report.description">
                                    <p
                                        class="mt-2.5 text-xs sm:text-[13px] text-slate-600 dark:text-slate-400 leading-relaxed line-clamp-3"
                                        x-text="report.description"
                                    ></p>
                                </template>
                            </div>

                            <!-- Bottom Action Buttons -->
                            <div class="pt-5 mt-5 border-t border-slate-100 dark:border-slate-800/80">
                                <template x-if="report.has_file">
                                    <div class="flex items-center gap-2">
                                        <!-- Primary Download Button -->
                                        <a
                                            :href="report.download_url"
                                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] active:scale-95 shadow-xs hover:shadow transition !no-underline"
                                            title="Download Official Report PDF"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            <span>Download PDF</span>
                                        </a>

                                        <!-- View Online Button -->
                                        <a
                                            :href="report.view_url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center justify-center p-2.5 rounded-xl text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white transition !no-underline"
                                            title="Preview Document in Browser"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </template>

                                <template x-if="!report.has_file">
                                    <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 py-1">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Archive Record
                                        </span>
                                        <a
                                            href="{{ url('/contact') }}"
                                            class="text-[#EF7F2E] hover:underline font-semibold text-xs"
                                        >
                                            Request Copy &rsaquo;
                                        </a>
                                    </div>
                                </template>
                            </div>

                        </div>
                    </template>
                </div>

                <!-- Empty State -->
                <div
                    x-show="count === 0"
                    class="bg-white dark:bg-slate-900 rounded-2xl p-10 sm:p-14 text-center border border-slate-200 dark:border-slate-800 shadow-sm my-6"
                    x-cloak
                >
                    <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-orange-500/10 text-[#EF7F2E] flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">No annual report files found</h3>
                    <p class="mt-1.5 text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto">
                        No report documents match your current search terms or selected year filter.
                    </p>
                    <button
                        type="button"
                        @click="selectedYear = 'All'; search = ''"
                        class="mt-4 px-4 py-2 rounded-xl text-xs font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] transition"
                    >
                        Clear All Filters
                    </button>
                </div>

                <!-- Noscript Server-Rendered Fallback for SEO & Crawlers -->
                <noscript>
                    <div class="mt-8 space-y-4">
                        @foreach ($reports as $serverReport)
                            <div class="p-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 flex items-center justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-bold text-xs text-[#EF7F2E] font-mono">{{ $serverReport->year }}</span>
                                        <span class="text-xs text-slate-500">{{ $serverReport->category }}</span>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $serverReport->title }}</h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">{{ $serverReport->description }}</p>
                                </div>
                                <div class="shrink-0">
                                    <a href="{{ $serverReport->download_url }}" class="inline-flex items-center gap-1 px-4 py-2 rounded-xl text-xs font-bold bg-[#EF7F2E] text-white">Download PDF</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </noscript>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 3: STATISTICS COUNTER SECTION (UNDER ANNUAL REPORT) -->
        <!-- ========================================================================= -->
        @include('partials.slider-statistics')

    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
