@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->downloads_hero_bg_image_url ?? asset('images/bredcrum.jpg');
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Downloads &amp; Forms — {{ $schoolName }}</title>
    <meta name="description" content="Download official forms and documents from {{ $schoolName }}.">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="{
        search: @js($searchQuery ?? ''),
        hasServerFilter: @js($isFiltered ?? false),
        allDocs: {{ Js::from($combinedPayload) }},
        clearSearch() {
            if (this.hasServerFilter) {
                window.location.href = '{{ route('downloads.index') }}';
            } else {
                this.search = '';
            }
        },
        matches(doc) {
            const q = this.search.trim().toLowerCase();
            if (!q) return true;
            return (doc.title && doc.title.toLowerCase().includes(q)) ||
                (doc.description && doc.description.toLowerCase().includes(q)) ||
                (doc.version && String(doc.version).toLowerCase().includes(q));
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
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $schoolName }} Downloads Banner"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Downloads &amp; Forms</span>
                        </nav>
                    </div>

                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        Downloads &amp; Forms
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: SIMPLE DOWNLOADS LIST ================= -->
        <section class="py-10 sm:py-14 bg-[#FAF7F2]/70 dark:bg-slate-950 transition-colors">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
                <!-- Simple Search Bar -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-3.5 sm:p-4 border border-slate-200/80 dark:border-slate-800 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input
                            type="search"
                            x-model="search"
                            placeholder="Search downloads..."
                            class="w-full pl-10 pr-4 py-2 text-sm rounded-xl bg-slate-50 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]/30 focus:border-[#EF7F2E] transition"
                        >
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 px-1">
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400">
                            <strong x-text="filteredCount" class="text-slate-900 dark:text-white">{{ $downloads->count() }}</strong> files
                        </span>

                        <button
                            type="button"
                            x-show="search.length > 0 || hasServerFilter"
                            x-cloak
                            x-on:click="clearSearch()"
                            class="text-xs font-bold text-[#EF7F2E] hover:underline cursor-pointer"
                        >
                            Clear
                        </button>
                    </div>
                </div>

                <!-- Empty State -->
                <div
                    x-show="filteredCount === 0"
                    x-cloak
                    class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 py-14 px-6 text-center"
                >
                    <p class="text-sm font-bold text-slate-800 dark:text-white mb-1">No downloads found</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Try a different search keyword or reset your search.</p>
                    <button
                        type="button"
                        x-on:click="clearSearch()"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-[#EF7F2E] hover:bg-[#D96B1D] text-white transition-colors cursor-pointer"
                    >
                        Show All Files
                    </button>
                </div>

                <!-- Clean Document List -->
                <div x-show="filteredCount > 0" class="space-y-3">
                    <template x-for="doc in filteredDocs" :key="doc.id">
                        <div class="group bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 hover:border-[#EF7F2E]/40 hover:shadow-md transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <!-- Left: Type Badge + Title + Optional Note & Size -->
                            <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                <div class="w-11 h-11 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] border border-[#EF7F2E]/15 flex items-center justify-center shrink-0">
                                    <span class="text-[10px] font-extrabold uppercase tracking-tight" x-text="doc.file_format || 'FILE'"></span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-sm sm:text-[15px] font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug mb-0" x-text="doc.title"></h2>
                                        <template x-if="doc.version">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E]" x-text="doc.version"></span>
                                        </template>
                                    </div>

                                    <template x-if="doc.description">
                                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed mt-1 mb-0 line-clamp-2" x-text="doc.description"></p>
                                    </template>

                                    <template x-if="doc.file_size">
                                        <div class="mt-1.5 text-[11px] font-medium text-slate-400 dark:text-slate-500" x-text="doc.file_size"></div>
                                    </template>
                                </div>
                            </div>

                            <!-- Right: View & Download Buttons -->
                            <template x-if="doc.has_file">
                                <div class="flex items-center gap-2 shrink-0 sm:pl-4">
                                    <a
                                        :href="doc.view_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-300 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors !no-underline"
                                        title="View Document"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>View</span>
                                    </a>

                                    <a
                                        :href="doc.download_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#EF7F2E] hover:bg-[#D96B1D] text-white shadow-xs transition-colors !no-underline"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>Download</span>
                                    </a>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- Noscript / SEO Fallback -->
                <noscript>
                    <div class="space-y-3">
                        @foreach ($downloads as $serverDoc)
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 border border-slate-200 dark:border-slate-800">
                                <h2 class="text-sm font-bold mb-1">{{ $serverDoc->title }}</h2>
                                @if ($serverDoc->description)
                                    <p class="text-xs text-slate-600 dark:text-slate-400 mb-2">{{ $serverDoc->description }}</p>
                                @endif
                                <a href="{{ $serverDoc->download_url }}" class="text-xs font-bold text-[#EF7F2E]">Download</a>
                            </div>
                        @endforeach
                    </div>
                </noscript>

                <!-- Optional Academic Circulars (Shown Only When Present) -->
                @if ($academicCirculars->isNotEmpty())
                    <div class="pt-6 space-y-3">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white tracking-tight mb-0">
                            Academic Circulars
                        </h2>
                        @foreach ($academicCirculars as $circular)
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-snug mb-0">{{ $circular->title }}</h3>
                                    @if ($circular->formatted_date_range)
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 mb-0">{{ $circular->formatted_date_range }}</p>
                                    @endif
                                </div>
                                @if ($circular->attachment_url)
                                    <a
                                        href="{{ $circular->attachment_url }}"
                                        target="_blank"
                                        download
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#2AAC59] hover:bg-[#23924a] text-white shrink-0 !no-underline"
                                    >
                                        <span>Download</span>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
