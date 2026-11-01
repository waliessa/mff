@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Downloads &amp; Application Forms — {{ $schoolName }}</title>
    <meta name="description" content="Download official admission forms, job application forms, academic circulars, fee concession policies, and institutional reports from Mehnaz Fatima Foundation.">
    <meta property="og:title" content="Downloads &amp; Application Forms — {{ $schoolName }}">
    <meta property="og:description" content="Direct download for student admission forms, employment applications, circulars, and institutional publications.">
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
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="{
        search: @js($searchQuery ?? ''),
        selectedCategory: @js($selectedCategory ?: 'All'),
        hasServerFilter: @js($isFiltered ?? false),
        viewMode: 'grid',
        allDocs: {{ Js::from($combinedPayload) }},
        selectCategory(cat) {
            if (this.hasServerFilter) {
                window.location.href = '{{ route('downloads.index') }}' + (cat === 'All' ? '' : '?category=' + encodeURIComponent(cat));
            } else {
                this.selectedCategory = cat;
            }
        },
        clearFilters() {
            if (this.hasServerFilter) {
                window.location.href = '{{ route('downloads.index') }}';
            } else {
                this.selectedCategory = 'All';
                this.search = '';
            }
        },
        matches(doc) {
            const matchesCat = (this.selectedCategory === 'All') ||
                (doc.category && doc.category.toLowerCase() === this.selectedCategory.toLowerCase());
            const q = this.search.trim().toLowerCase();
            if (!q) return matchesCat;
            const matchesSearch = (doc.title && doc.title.toLowerCase().includes(q)) ||
                (doc.description && doc.description.toLowerCase().includes(q)) ||
                (doc.version && String(doc.version).toLowerCase().includes(q)) ||
                (doc.category && doc.category.toLowerCase().includes(q));
            return matchesCat && matchesSearch;
        },
        get filteredDocs() {
            return this.allDocs.filter(d => this.matches(d));
        },
        get filteredCount() {
            return this.filteredDocs.length;
        }
    }"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-10 sm:py-14 lg:py-16 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $schoolName }} Downloads Banner"
                class="absolute inset-0 w-full h-full object-cover object-center transform scale-105"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/75 to-slate-950/50 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-30"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-xs text-slate-300/80 mb-4 font-medium" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-slate-200 transition-colors !no-underline">
                        <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="text-white">Home</span>
                    </a>
                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-slate-300">Resources</span>
                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-[#EF7F2E] font-semibold">Downloads &amp; Forms</span>
                </nav>

                <!-- Page Headline & Subtitle -->
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Official Forms &amp; Documents
                    </span>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight">
                        Downloads &amp; Forms
                    </h1>
                    <p class="mt-3 text-sm sm:text-base text-slate-200/90 leading-relaxed font-normal">
                        Download official admission forms, job application forms, student guidelines, academic circulars, and institutional reports of {{ $schoolName }}.
                    </p>

                    <!-- Key Trust Indicators -->
                    <div class="mt-6 flex flex-wrap items-center gap-4 sm:gap-6 text-xs text-slate-300">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Student Admission Forms</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                            <span>Job Application Forms</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            <span>Circulars &amp; Audit Reports</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: INTERACTIVE FILTER & SEARCH BAR ================= -->
        <section class="sticky top-0 z-20 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-b border-slate-200/80 dark:border-slate-800 shadow-xs transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            type="search"
                            x-model="search"
                            placeholder="Search admission, job, forms, reports..."
                            class="w-full pl-10 pr-9 py-2 rounded-xl text-xs sm:text-sm bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-slate-100 placeholder-slate-400 focus:bg-white dark:focus:bg-slate-900 focus:ring-2 focus:ring-[#EF7F2E]/30 focus:border-[#EF7F2E] transition-all outline-hidden"
                        >
                        <!-- Clear Search Button -->
                        <button
                            type="button"
                            x-show="search.length > 0"
                            x-on:click="search = ''"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                            title="Clear search"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Right Controls: Categories & View Toggle -->
                    <div class="flex items-center justify-between md:justify-end gap-2 sm:gap-3">
                        <!-- Category Quick Dropdown / Selector for Compact Screens -->
                        <div class="relative md:hidden flex-1 sm:w-auto">
                            <select
                                x-model="selectedCategory"
                                x-on:change="selectCategory($event.target.value)"
                                class="w-full text-xs font-semibold py-2 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-200 focus:ring-2 focus:ring-[#EF7F2E]/20 focus:outline-hidden"
                            >
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat === 'All' ? 'All Forms & Documents' : $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- View Mode Switcher (Grid vs Table) -->
                        <div class="inline-flex p-1 rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700/80 shrink-0">
                            <button
                                type="button"
                                x-on:click="viewMode = 'grid'"
                                :class="viewMode === 'grid' ? 'bg-white dark:bg-slate-900 text-[#EF7F2E] shadow-xs' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all"
                                title="Grid View"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                <span class="hidden sm:inline">Cards</span>
                            </button>
                            <button
                                type="button"
                                x-on:click="viewMode = 'table'"
                                :class="viewMode === 'table' ? 'bg-white dark:bg-slate-900 text-[#EF7F2E] shadow-xs' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all"
                                title="Table View"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                <span class="hidden sm:inline">Table</span>
                            </button>
                        </div>

                        <!-- Results Counter -->
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400 whitespace-nowrap pl-1">
                            <span x-text="filteredCount" class="font-bold text-slate-900 dark:text-white">{{ $downloads->count() + $reports->count() }}</span> items
                        </span>
                    </div>
                </div>

                <!-- Desktop Category Filter Pills -->
                <div class="hidden md:flex items-center gap-2 overflow-x-auto pt-3 pb-0.5 no-scrollbar">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            x-on:click="selectCategory('{{ $cat }}')"
                            :class="selectedCategory.toLowerCase() === '{{ strtolower($cat) }}'
                                ? 'bg-[#EF7F2E] text-white shadow-xs'
                                : 'bg-slate-100 dark:bg-slate-800/80 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors"
                        >
                            {{ $cat === 'All' ? 'All Forms & Documents' : $cat }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: FEATURED FORMS SPOTLIGHT ================= -->
        @if ($featuredDownloads->isNotEmpty())
            <section class="py-8 sm:py-10 bg-slate-50/70 dark:bg-slate-900/40 border-b border-slate-200/70 dark:border-slate-800/80">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-wider text-[#EF7F2E]">Spotlight</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Featured Application Forms</h2>
                        </div>
                        <span class="text-xs text-slate-500 dark:text-slate-400">Direct File Downloads</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6">
                        @foreach ($featuredDownloads as $featured)
                            <div class="group relative flex flex-col justify-between p-5 sm:p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 hover:border-[#EF7F2E]/50 dark:hover:border-[#EF7F2E]/50 shadow-xs hover:shadow-md transition-all">
                                <div>
                                    <!-- Card Header Pill -->
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-[#EF7F2E]/15 text-[#EF7F2E] dark:bg-[#EF7F2E]/20">
                                            {{ $featured->version ?: $featured->file_type_badge }}
                                        </span>
                                        <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400">
                                            {{ $featured->category }}
                                        </span>
                                    </div>

                                    <!-- Title -->
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug mb-2 line-clamp-2">
                                        {{ $featured->title }}
                                    </h3>

                                    <!-- Description -->
                                    @if ($featured->description)
                                        <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-3 leading-relaxed mb-4">
                                            {{ $featured->description }}
                                        </p>
                                    @endif
                                </div>

                                <!-- Action Footer -->
                                <div class="pt-4 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-3">
                                    <div class="inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ $featured->file_type_badge }}</span>
                                        @if ($featured->formatted_file_size)
                                            <span>• {{ $featured->formatted_file_size }}</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2">
                                        @if ($featured->is_pdf)
                                            <a
                                                href="{{ $featured->view_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="Preview Document Online"
                                                class="p-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] hover:bg-orange-50 dark:hover:bg-slate-800 transition-colors"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                        @endif
                                        <a
                                            href="{{ $featured->download_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-[#EF7F2E] hover:bg-[#D96B1D] text-white shadow-xs transition-colors"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                            </svg>
                                            <span>Download</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 4: FULL REPOSITORY (GRID & TABLE) ================= -->
        <section class="py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-8">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                            Downloadable Forms &amp; Files
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                            Browse official admission applications, employment forms, institutional circulars, and disclosures.
                        </p>
                    </div>

                    <!-- Reset search/category if filtered -->
                    <div x-show="selectedCategory !== 'All' || search.length > 0" x-cloak>
                        <button
                            type="button"
                            x-on:click="clearFilters()"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#EF7F2E] hover:underline"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Clear Filters</span>
                        </button>
                    </div>
                </div>

                <!-- Empty Search State -->
                <div x-show="filteredCount === 0" x-cloak class="text-center py-16 px-4 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800">
                    <div class="w-12 h-12 rounded-full bg-orange-100 dark:bg-orange-950/50 text-[#EF7F2E] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">No documents or forms found</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1 mb-4">
                        We couldn't find any documents matching your current search query or category filter.
                    </p>
                    <button
                        type="button"
                        x-on:click="clearFilters()"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-[#EF7F2E] text-white hover:bg-[#D96B1D] transition-colors"
                    >
                        Reset Filters
                    </button>
                </div>

                <!-- ================= 4A: GRID VIEW ================= -->
                <div x-show="viewMode === 'grid' && filteredCount > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    <template x-for="doc in filteredDocs" :key="doc.id">
                        <div class="flex flex-col justify-between p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/40 hover:shadow-md transition-all group">
                            <div>
                                <!-- Top Pill row -->
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold bg-[#EF7F2E]/10 text-[#EF7F2E]" x-text="doc.version || 'Official'"></span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300" x-text="doc.file_format || 'PDF'"></span>
                                    </div>
                                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400" x-text="doc.category"></span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug mb-2" x-text="doc.title"></h3>

                                <!-- Description -->
                                <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-3 leading-relaxed mb-4" x-text="doc.description"></p>
                            </div>

                            <!-- Actions -->
                            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-400 dark:text-slate-500 flex items-center gap-1">
                                    <span x-text="doc.file_size"></span>
                                    <template x-if="doc.download_count > 0">
                                        <span class="text-slate-400" x-text="'• ' + doc.download_count + ' downloads'"></span>
                                    </template>
                                </span>

                                <div class="flex items-center gap-2">
                                    <template x-if="doc.has_file">
                                        <div class="flex items-center gap-1.5">
                                            <a
                                                :href="doc.view_url"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="Preview Document Online"
                                                class="p-1.5 rounded-lg text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] hover:bg-orange-50 dark:hover:bg-slate-800 transition-colors"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a
                                                :href="doc.download_url"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold bg-[#EF7F2E] hover:bg-[#D96B1D] text-white shadow-xs transition-colors"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Download</span>
                                            </a>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- ================= 4B: TABLE VIEW ================= -->
                <div x-show="viewMode === 'table' && filteredCount > 0" class="w-full overflow-hidden shadow-xs border border-amber-400/30 rounded-xl">
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="bg-[#F5A823] text-slate-900">
                                    <th scope="col" class="py-3.5 px-4 sm:px-6 text-xs sm:text-sm font-bold w-36 sm:w-44">Category</th>
                                    <th scope="col" class="py-3.5 px-4 sm:px-6 text-xs sm:text-sm font-bold">Document Title &amp; Details</th>
                                    <th scope="col" class="py-3.5 px-4 sm:px-6 text-xs sm:text-sm font-bold w-24 sm:w-28 text-center hidden md:table-cell">Format</th>
                                    <th scope="col" class="py-3.5 px-4 sm:px-6 text-xs sm:text-sm font-bold text-center w-28 sm:w-36">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/50 dark:divide-slate-800">
                                <template x-for="(doc, idx) in filteredDocs" :key="doc.id">
                                    <tr :class="idx % 2 === 0 ? 'bg-[#EAE6DF] dark:bg-slate-900' : 'bg-[#F6F4F0] dark:bg-slate-900/50'" class="transition-colors hover:bg-amber-100/40 dark:hover:bg-slate-800/60">
                                        <!-- Category -->
                                        <td class="py-3.5 px-4 sm:px-6 text-xs font-semibold text-slate-700 dark:text-slate-300 align-middle whitespace-nowrap">
                                            <span class="px-2.5 py-1 rounded-md text-[11px] font-bold bg-white/70 dark:bg-slate-800 border border-slate-300/60 dark:border-slate-700 text-slate-800 dark:text-slate-200" x-text="doc.category"></span>
                                        </td>

                                        <!-- Document Title & Description -->
                                        <td class="py-3.5 px-4 sm:px-6 text-sm text-slate-800 dark:text-slate-200 align-middle">
                                            <div class="font-bold text-slate-900 dark:text-white" x-text="doc.title"></div>
                                            <div class="text-xs text-slate-600 dark:text-slate-400 mt-0.5 line-clamp-2" x-text="doc.description"></div>
                                        </td>

                                        <!-- Format -->
                                        <td class="py-3.5 px-4 sm:px-6 text-xs text-center align-middle whitespace-nowrap hidden md:table-cell">
                                            <span class="font-bold text-slate-800 dark:text-slate-200" x-text="doc.file_format || 'PDF'"></span>
                                            <div class="text-[10px] text-slate-500" x-text="doc.file_size"></div>
                                        </td>

                                        <!-- Actions -->
                                        <td class="py-3.5 px-4 sm:px-6 align-middle text-center whitespace-nowrap">
                                            <div class="inline-flex items-center justify-center gap-3">
                                                <a
                                                    :href="doc.download_url"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="Download File"
                                                    class="p-1.5 rounded-lg text-slate-800 dark:text-slate-200 hover:text-[#EF7F2E] transition-colors"
                                                >
                                                    <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                                </a>
                                                <a
                                                    :href="doc.view_url"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="Preview Online"
                                                    class="p-1.5 rounded-lg text-slate-800 dark:text-slate-200 hover:text-[#EF7F2E] transition-colors"
                                                >
                                                    <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Noscript / SSR Fallback for Search Engines and Test Assertions -->
                <noscript>
                    <div class="mt-8 space-y-4">
                        @foreach ($downloads as $serverDoc)
                            <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                <span class="text-xs font-bold text-[#EF7F2E]">{{ $serverDoc->category }}</span>
                                <h3 class="text-base font-bold">{{ $serverDoc->title }}</h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">{{ $serverDoc->description }}</p>
                                <a href="{{ $serverDoc->download_url }}" class="text-xs font-bold text-[#EF7F2E]">Download File</a>
                            </div>
                        @endforeach
                        @foreach ($reports as $serverReport)
                            <div class="p-4 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                <span class="text-xs font-bold text-sky-600">{{ $serverReport->category }}</span>
                                <h3 class="text-base font-bold">{{ $serverReport->title }}</h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400">{{ $serverReport->description }}</p>
                                <a href="{{ $serverReport->download_url }}" class="text-xs font-bold text-[#EF7F2E]">Download Report</a>
                            </div>
                        @endforeach
                    </div>
                </noscript>
            </div>
        </section>

        <!-- ================= SECTION 5: ACADEMIC CIRCULARS & FORMS ================= -->
        @if ($academicCirculars->isNotEmpty() || $customPageDownloads->isNotEmpty())
            <section class="py-12 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-200/80 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="mb-8">
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Institutional Forms &amp; Circulars</span>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mt-1">
                            Academic &amp; Operational Documents
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                            Download student enrollment syllabi, school circulars, and official program guidelines.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($academicCirculars as $circular)
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Academic Circular</span>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate mt-0.5">{{ $circular->title }}</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5">{{ $circular->formatted_date_range }}</p>
                                    @if ($circular->attachment_url)
                                        <a href="{{ $circular->attachment_url }}" target="_blank" download class="inline-flex items-center gap-1 text-xs font-bold text-[#EF7F2E] hover:underline mt-2.5">
                                            <span>Download Attachment</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        @foreach ($customPageDownloads as $pageDoc)
                            <div class="p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#EF7F2E]">Institutional Resource</span>
                                    <h4 class="text-sm font-bold text-slate-900 dark:text-white truncate mt-0.5">{{ $pageDoc->file_label ?: $pageDoc->title }}</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5">{{ $pageDoc->title }}</p>
                                    <a href="{{ $pageDoc->download_url }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#EF7F2E] hover:underline mt-2.5">
                                        <span>Download File</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach

                        <!-- Academic Calendar Link Card -->
                        <div class="p-5 rounded-2xl bg-gradient-to-br from-[#EF7F2E]/10 via-orange-50/50 to-transparent dark:from-slate-900 dark:to-slate-900/60 border border-[#EF7F2E]/30 flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-[#EF7F2E] text-white flex items-center justify-center shrink-0 shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#EF7F2E]">Academic Year</span>
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white mt-0.5">Academic Calendar 2026–2027</h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5">Term dates, exam schedules &amp; sports galas</p>
                                <a href="{{ route('academic-calendar') }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#EF7F2E] hover:underline mt-2.5">
                                    <span>View Interactive Calendar</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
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
