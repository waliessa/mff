@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->gallery_hero_bg_image_url ?? $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $pageTitle = 'Campus & Activities Photo Gallery';
    $pageDescription = 'Explore photographs and visual moments of inclusive education, specialized therapies, campus life, and milestones at ' . $schoolName . '.';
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
        selectedCategory: '{{ $activeCategory ?? 'all' }}',
        searchQuery: '',
        allImages: {{ Js::from($imagesPayload) }},
        lightboxOpen: false,
        currentIndex: 0,
        touchStartX: 0,
        touchEndX: 0,
        currentPage: 1,
        perPage: 12,

        init() {
            this.$watch('selectedCategory', () => { this.currentPage = 1; });
            this.$watch('searchQuery', () => { this.currentPage = 1; });
        },

        get filteredImages() {
            return this.allImages.filter(img => {
                const matchesCat = (this.selectedCategory === 'all') ||
                    (String(img.category_id) === String(this.selectedCategory)) ||
                    (img.category_slug === this.selectedCategory);

                const q = this.searchQuery.trim().toLowerCase();
                if (!q) return matchesCat;

                const matchesQuery = (img.category_name && img.category_name.toLowerCase().includes(q)) ||
                    (img.title && img.title.toLowerCase().includes(q)) ||
                    (img.caption && img.caption.toLowerCase().includes(q));

                return matchesCat && matchesQuery;
            });
        },

        get totalPages() {
            return Math.max(1, Math.ceil(this.filteredImages.length / this.perPage));
        },

        get paginatedImages() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.filteredImages.slice(start, start + this.perPage);
        },

        get paginationStart() {
            if (this.filteredImages.length === 0) return 0;
            return (this.currentPage - 1) * this.perPage + 1;
        },

        get paginationEnd() {
            return Math.min(this.currentPage * this.perPage, this.filteredImages.length);
        },

        get visiblePages() {
            const total = this.totalPages;
            const current = this.currentPage;
            const pages = [];

            if (total <= 7) {
                for (let i = 1; i <= total; i++) pages.push(i);
            } else {
                pages.push(1);
                if (current > 3) pages.push('...');

                const start = Math.max(2, current - 1);
                const end = Math.min(total - 1, current + 1);
                for (let i = start; i <= end; i++) {
                    pages.push(i);
                }

                if (current < total - 2) pages.push('...');
                pages.push(total);
            }
            return pages;
        },

        goToPage(page) {
            if (page >= 1 && page <= this.totalPages) {
                this.currentPage = page;
                const gridEl = document.getElementById('gallery-grid-section');
                if (gridEl) {
                    gridEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        },

        openLightboxForPaginated(pageIndex) {
            const globalIndex = (this.currentPage - 1) * this.perPage + pageIndex;
            this.openLightbox(globalIndex);
        },

        get currentImage() {
            if (!this.filteredImages.length) return {};
            return this.filteredImages[this.currentIndex] || this.filteredImages[0];
        },

        openLightbox(index) {
            this.currentIndex = index;
            this.lightboxOpen = true;
            document.body.classList.add('overflow-hidden');
        },

        closeLightbox() {
            this.lightboxOpen = false;
            document.body.classList.remove('overflow-hidden');
        },

        nextImage() {
            if (!this.filteredImages.length) return;
            this.currentIndex = (this.currentIndex + 1) % this.filteredImages.length;
        },

        prevImage() {
            if (!this.filteredImages.length) return;
            this.currentIndex = (this.currentIndex - 1 + this.filteredImages.length) % this.filteredImages.length;
        },

        handleKeyDown(e) {
            if (!this.lightboxOpen) return;
            if (e.key === 'Escape') this.closeLightbox();
            if (e.key === 'ArrowRight') this.nextImage();
            if (e.key === 'ArrowLeft') this.prevImage();
        },

        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },

        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            const diff = this.touchStartX - this.touchEndX;
            if (Math.abs(diff) > 40) {
                if (diff > 0) this.nextImage();
                else this.prevImage();
            }
        }
    }"
    @keydown.window="handleKeyDown($event)"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $schoolName }} Gallery"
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Image Gallery</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Campus Moments &amp; Activities
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        Photo Gallery &amp; Campus Life
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        Visual glimpses into our inclusive classrooms, specialized rehabilitation therapies, sports days, student celebrations, and community initiatives in Gilgit-Baltistan.
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: GALLERY TOOLBAR & CONTROLS ================= -->
        <section class="py-4 sm:py-5 bg-slate-50 dark:bg-slate-900/40 border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">

                    <!-- Category Pills -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all'
                                ? 'bg-[#EF7F2E] text-white shadow-xs border-transparent'
                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <span>All Photos</span>
                            <span
                                :class="selectedCategory === 'all' ? 'bg-white/25 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'"
                                class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                                x-text="allImages.length"
                            ></span>
                        </button>

                        @foreach ($categories as $cat)
                            <button
                                type="button"
                                @click="selectedCategory = '{{ $cat->slug }}'"
                                :class="selectedCategory === '{{ $cat->slug }}'
                                    ? 'bg-[#EF7F2E] text-white shadow-xs border-transparent'
                                    : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all inline-flex items-center gap-1.5 cursor-pointer"
                            >
                                <span>{{ $cat->name }}</span>
                                <span
                                    :class="selectedCategory === '{{ $cat->slug }}' ? 'bg-white/25 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'"
                                    class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                                >
                                    {{ $cat->images_count }}
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <!-- Search Input -->
                    <div class="relative w-full md:w-60 shrink-0">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            x-model="searchQuery"
                            placeholder="Filter by category..."
                            class="w-full pl-9 pr-3 py-1.5 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E] focus:border-transparent transition-all"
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
        </section>

        <!-- ================= SECTION 3: IMAGE GRID & PAGINATION ================= -->
        <section id="gallery-grid-section" class="py-10 sm:py-14 bg-white dark:bg-slate-950 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Results Counter -->
                <div class="flex items-center justify-between mb-6 text-xs text-slate-500 dark:text-slate-400 font-medium">
                    <p>
                        Showing
                        <span class="font-bold text-slate-900 dark:text-white" x-text="filteredImages.length > 0 ? (paginationStart + '–' + paginationEnd) : 0"></span>
                        of
                        <span class="font-bold text-slate-900 dark:text-white" x-text="filteredImages.length"></span>
                        photos
                        <span x-show="selectedCategory !== 'all'" x-cloak>
                            in <span class="font-bold text-[#EF7F2E]" x-text="selectedCategory"></span>
                        </span>
                    </p>
                </div>

                <!-- Empty State -->
                <div
                    x-show="filteredImages.length === 0"
                    x-cloak
                    class="py-16 text-center rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-800 p-8"
                >
                    <div class="w-14 h-14 mx-auto rounded-full bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">No photos found</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Try switching to "All Photos" to see more campus moments.</p>
                    <button
                        type="button"
                        @click="selectedCategory = 'all'; searchQuery = ''"
                        class="mt-4 px-4 py-2 rounded-xl text-xs font-bold text-white bg-[#EF7F2E] hover:bg-[#D96B1D] transition-colors cursor-pointer"
                    >
                        Reset Filters
                    </button>
                </div>

                <!-- Pure Image + Category Grid (No hash titles or empty footers) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                    <template x-for="(img, idx) in paginatedImages" :key="img.id">
                        <div
                            @click="openLightboxForPaginated(idx)"
                            class="group relative aspect-4/3 w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-xl hover:border-[#EF7F2E] dark:hover:border-[#EF7F2E] transition-all duration-300 cursor-pointer select-none"
                        >
                            <!-- Image -->
                            <img
                                :src="img.image_url"
                                :alt="img.category_name"
                                class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
                                loading="lazy"
                            >

                            <!-- Gradient & Expand Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                <div class="w-11 h-11 rounded-full bg-white/30 backdrop-blur-md text-white flex items-center justify-center transform scale-75 group-hover:scale-100 transition-transform shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                    </svg>
                                </div>
                            </div>

                            <!-- Category Badge (Bottom Overlay) -->
                            <div class="absolute bottom-3 left-3 right-3 z-10 flex items-center justify-between">
                                <span
                                    class="px-2.5 py-1 rounded-full text-[10.5px] font-bold tracking-wide uppercase bg-slate-950/85 text-white backdrop-blur-md border border-white/20 shadow-xs"
                                    x-text="img.category_name"
                                ></span>

                                <span class="w-7 h-7 rounded-full bg-white/20 backdrop-blur-md text-white opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- ================= PAGINATION CONTROLS ================= -->
                <div
                    x-show="totalPages > 1"
                    x-cloak
                    class="mt-10 pt-6 border-t border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4"
                >
                    <!-- Pagination Status Summary -->
                    <div class="text-xs text-slate-500 dark:text-slate-400">
                        Page <span class="font-bold text-slate-900 dark:text-white" x-text="currentPage"></span> of <span class="font-bold text-slate-900 dark:text-white" x-text="totalPages"></span>
                        <span class="text-slate-400 mx-1.5">•</span>
                        Showing <span class="font-bold text-slate-900 dark:text-white" x-text="paginationStart"></span> to <span class="font-bold text-slate-900 dark:text-white" x-text="paginationEnd"></span> of <span class="font-bold text-slate-900 dark:text-white" x-text="filteredImages.length"></span> photos
                    </div>

                    <!-- Navigation Action Buttons -->
                    <div class="flex items-center gap-1.5">
                        <!-- Previous Page -->
                        <button
                            type="button"
                            @click="goToPage(currentPage - 1)"
                            :disabled="currentPage <= 1"
                            :class="currentPage <= 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-slate-800 hover:border-[#EF7F2E] cursor-pointer'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center gap-1 transition-all"
                            title="Previous Page"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>Prev</span>
                        </button>

                        <!-- Numbered Page Pills -->
                        <div class="flex items-center gap-1">
                            <template x-for="(p, pIdx) in visiblePages" :key="'page-' + pIdx">
                                <div>
                                    <template x-if="p === '...'">
                                        <span class="w-8 h-8 flex items-center justify-center text-slate-400 text-xs">...</span>
                                    </template>
                                    <template x-if="p !== '...'">
                                        <button
                                            type="button"
                                            @click="goToPage(p)"
                                            :class="currentPage === p
                                                ? 'bg-[#EF7F2E] text-white border-[#EF7F2E] font-bold shadow-xs'
                                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700 font-medium'"
                                            class="w-8 h-8 rounded-lg text-xs border flex items-center justify-center transition-all cursor-pointer"
                                            x-text="p"
                                        ></button>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Next Page -->
                        <button
                            type="button"
                            @click="goToPage(currentPage + 1)"
                            :disabled="currentPage >= totalPages"
                            :class="currentPage >= totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-slate-800 hover:border-[#EF7F2E] cursor-pointer'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center gap-1 transition-all"
                            title="Next Page"
                        >
                            <span>Next</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- ================= FULLSCREEN LIGHTBOX MODAL ================= -->
    <div
        x-show="lightboxOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex flex-col justify-between bg-slate-950/95 backdrop-blur-xl select-none"
        @touchstart="handleTouchStart($event)"
        @touchend="handleTouchEnd($event)"
    >
        <!-- Lightbox Top Control Bar -->
        <header class="relative z-20 flex items-center justify-between px-4 sm:px-6 py-4 bg-gradient-to-b from-slate-950/90 to-transparent">
            <!-- Counter & Category Badge -->
            <div class="flex items-center gap-3 text-white">
                <span class="px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-white/10 border border-white/15 text-[#EF7F2E]">
                    <span x-text="currentIndex + 1"></span> / <span x-text="filteredImages.length"></span>
                </span>
                <span
                    class="px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#EF7F2E] text-white"
                    x-text="currentImage.category_name"
                ></span>
            </div>

            <!-- Lightbox Actions (Open original, Close) -->
            <div class="flex items-center gap-2">
                <!-- Open Original Image -->
                <a
                    :href="currentImage.image_url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/15 transition-colors !no-underline"
                    title="Open Full Resolution Photo"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                <!-- Close Button -->
                <button
                    type="button"
                    @click="closeLightbox()"
                    class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-red-500/20 hover:text-red-400 transition-colors cursor-pointer"
                    title="Close Lightbox (Esc)"
                    aria-label="Close Lightbox"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </header>

        <!-- Main Lightbox Stage (Photo + Nav Buttons) -->
        <div class="relative flex-1 flex items-center justify-center px-4 sm:px-12 py-2 overflow-hidden">
            <!-- Left Prev Button -->
            <button
                type="button"
                @click.stop="prevImage()"
                class="absolute left-2 sm:left-4 z-20 w-11 h-11 sm:w-13 sm:h-13 rounded-full bg-slate-900/60 hover:bg-[#EF7F2E] text-white flex items-center justify-center transition-all backdrop-blur-md border border-white/10 shadow-xl cursor-pointer hover:scale-105"
                title="Previous Photo (Left Arrow)"
                aria-label="Previous Photo"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Active Photo Display -->
            <div
                class="relative max-h-full max-w-full flex items-center justify-center"
                @click.stop
            >
                <img
                    :src="currentImage.image_url"
                    :alt="currentImage.category_name"
                    class="max-h-[70vh] sm:max-h-[76vh] max-w-[90vw] sm:max-w-[85vw] object-contain mx-auto rounded-xl shadow-2xl transition-all duration-300 select-none ring-1 ring-white/10"
                >
            </div>

            <!-- Right Next Button -->
            <button
                type="button"
                @click.stop="nextImage()"
                class="absolute right-2 sm:right-4 z-20 w-11 h-11 sm:w-13 sm:h-13 rounded-full bg-slate-900/60 hover:bg-[#EF7F2E] text-white flex items-center justify-center transition-all backdrop-blur-md border border-white/10 shadow-xl cursor-pointer hover:scale-105"
                title="Next Photo (Right Arrow)"
                aria-label="Next Photo"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>

        <!-- Lightbox Bottom Bar (Category Badge + Thumbnails) -->
        <footer class="relative z-20 px-4 sm:px-6 py-4 bg-gradient-to-t from-slate-950 via-slate-950/90 to-transparent">
            <!-- Category & Optional Caption -->
            <div class="max-w-4xl mx-auto text-center space-y-1.5 mb-3">
                <p
                    x-show="currentImage.caption"
                    x-cloak
                    class="text-xs sm:text-sm text-slate-200/90 leading-relaxed max-w-2xl mx-auto"
                    x-text="currentImage.caption"
                ></p>
            </div>

            <!-- Thumbnails Horizontal Scroller -->
            <div class="max-w-3xl mx-auto flex items-center justify-center gap-2 overflow-x-auto py-1 px-2 no-scrollbar">
                <template x-for="(tImg, tIdx) in filteredImages" :key="'thumb-' + tImg.id">
                    <button
                        type="button"
                        @click.stop="currentIndex = tIdx"
                        :class="currentIndex === tIdx ? 'ring-2 ring-[#EF7F2E] scale-105 opacity-100' : 'opacity-50 hover:opacity-80 scale-95'"
                        class="relative w-12 h-10 sm:w-14 sm:h-11 rounded-lg overflow-hidden shrink-0 transition-all cursor-pointer bg-slate-800"
                    >
                        <img
                            :src="tImg.image_url"
                            :alt="tImg.category_name"
                            class="w-full h-full object-cover"
                        >
                    </button>
                </template>
            </div>
        </footer>
    </div>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
