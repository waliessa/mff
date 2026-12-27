@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $alumniSetting = $alumniSetting ?? rescue(fn () => \App\Models\AlumniSetting::current(), null, false);
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $heroTitle = $alumniSetting?->hero_title ?: 'Alumni Stories & Milestones';
    $heroSubtitle = $alumniSetting?->hero_subtitle ?: 'Celebrating the inspiring journeys, professional milestones, and higher education achievements of Mehnaz Fatima Foundation graduates.';
    $heroBgImage = $alumniSetting?->breadcrumb_image_url ?? ($siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png'));
    $breadcrumbLabel = $alumniSetting?->hero_breadcrumb_label ?: 'Alumni';

    $alumniPayload = $alumnis->map(function ($a) {
        return [
            'id' => $a->id,
            'name' => (string) $a->name,
            'photo' => $a->photo,
            'photo_url' => $a->photo_url,
            'has_photo' => filled($a->photo),
            'profession' => (string) ($a->profession ?? ''),
            'institution' => (string) ($a->institution ?? ''),
            'batch' => (string) ($a->batch ?? ''),
            'story' => (string) $a->story,
            'is_featured' => (bool) $a->is_featured,
            'sort_order' => (int) $a->sort_order,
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

    <!-- Cloudflare Turnstile (automatically skipped on local) -->
    @if ($siteSettings?->shouldRenderTurnstileWidget())
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body
    class="min-h-full flex flex-col font-sans bg-slate-50/70 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="{
        searchQuery: '',
        activeFilter: 'all',
        allAlumni: {{ Js::from($alumniPayload) }},
        photoModalOpen: false,
        activePhotoUrl: '',
        activePhotoName: '',
        activePhotoMeta: '',
        registrationModalOpen: false,

        openPhotoModal(url, name, meta) {
            this.activePhotoUrl = url;
            this.activePhotoName = name;
            this.activePhotoMeta = meta;
            this.photoModalOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closePhotoModal() {
            this.photoModalOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        openRegistrationModal() {
            this.registrationModalOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeRegistrationModal() {
            this.registrationModalOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        get filteredAlumni() {
            return this.allAlumni.filter(a => {
                if (this.activeFilter === 'featured' && !a.is_featured) return false;
                if (this.activeFilter === 'with_photos' && !a.has_photo) return false;
                if (this.activeFilter === 'without_photos' && a.has_photo) return false;

                const q = this.searchQuery.trim().toLowerCase();
                if (!q) return true;

                return (a.name && a.name.toLowerCase().includes(q)) ||
                       (a.profession && a.profession.toLowerCase().includes(q)) ||
                       (a.institution && a.institution.toLowerCase().includes(q)) ||
                       (a.batch && a.batch.toLowerCase().includes(q)) ||
                       (a.story && a.story.toLowerCase().includes(q));
            });
        }
    }"
    @keydown.escape.window="closePhotoModal(); closeRegistrationModal()"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Breadcrumb Image Uploaded via Admin -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $heroTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">{{ $breadcrumbLabel }}</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                            </svg>
                            Graduates &amp; Achievements
                        </span>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $heroTitle }}
                    </h1>

                </div>
            </div>
        </section>
        <!-- ================= SECTION 2: STATS / HIGHLIGHTS ================= -->
        <section class="py-5 sm:py-6 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 divide-y sm:divide-y-0 md:divide-x divide-slate-200 dark:divide-slate-800">
                    <div class="flex items-center gap-3 pt-2 sm:pt-0">
                        <div class="w-10 h-10 rounded-xl bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ $totalCount }}</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Alumni Stories</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 sm:pl-4">
                        <div class="w-10 h-10 rounded-xl bg-[#2AAC59]/10 text-[#2AAC59] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">{{ $institutionsCount > 0 ? $institutionsCount : 4 }}+</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Institutions &amp; Hubs</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 md:pl-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">Global</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Scholarships &amp; YES</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 md:pl-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white leading-none">100%</div>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Inclusive Roots</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: TOOLBAR & CONTROLS ================= -->
        <section id="alumni-directory" class="py-4 sm:py-5 bg-slate-100/70 dark:bg-slate-900/60 border-b border-slate-200/80 dark:border-slate-800 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">

                    <!-- Filter Buttons -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button
                            type="button"
                            @click="activeFilter = 'all'"
                            :class="activeFilter === 'all'
                                ? 'bg-[#EF7F2E] text-white shadow-xs border-transparent'
                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <span>All Alumni</span>
                            <span
                                :class="activeFilter === 'all' ? 'bg-white/25 text-white' : 'bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300'"
                                class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                                x-text="allAlumni.length"
                            ></span>
                        </button>

                        <button
                            type="button"
                            @click="activeFilter = 'featured'"
                            :class="activeFilter === 'featured'
                                ? 'bg-[#EF7F2E] text-white shadow-xs border-transparent'
                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            <span>Featured Stories</span>
                        </button>

                        <button
                            type="button"
                            @click="activeFilter = 'with_photos'"
                            :class="activeFilter === 'with_photos'
                                ? 'bg-[#EF7F2E] text-white shadow-xs border-transparent'
                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>With Photos</span>
                        </button>

                        <button
                            type="button"
                            @click="activeFilter = 'without_photos'"
                            :class="activeFilter === 'without_photos'
                                ? 'bg-[#EF7F2E] text-white shadow-xs border-transparent'
                                : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:border-[#EF7F2E] border-slate-200 dark:border-slate-700'"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all inline-flex items-center gap-1.5 cursor-pointer"
                        >
                            <span>Quotes &amp; Testimonials</span>
                        </button>
                    </div>

                    <!-- Search Input -->
                    <div class="relative w-full md:w-64 shrink-0">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            x-model="searchQuery"
                            placeholder="Search alumni, school, batch..."
                            class="w-full pl-9 pr-8 py-1.5 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E] focus:border-transparent transition-all"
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

        <!-- ================= SECTION 4: ALUMNI CARDS GRID ================= -->
        <section class="py-10 sm:py-14 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Live Result Count Feedback -->
                <div class="mb-6 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <div>
                        Showing <strong class="text-slate-900 dark:text-white" x-text="filteredAlumni.length"></strong> alumni profiles
                        <span x-show="searchQuery" x-cloak>for "<span class="text-[#EF7F2E] font-medium" x-text="searchQuery"></span>"</span>
                    </div>
                    <div x-show="filteredAlumni.length !== allAlumni.length" x-cloak>
                        <button
                            type="button"
                            @click="searchQuery = ''; activeFilter = 'all'"
                            class="text-xs text-[#EF7F2E] hover:underline font-semibold cursor-pointer"
                        >
                            Clear filters
                        </button>
                    </div>
                </div>

                <!-- Empty State -->
                <div
                    x-show="filteredAlumni.length === 0"
                    x-cloak
                    class="py-16 text-center bg-slate-50 dark:bg-slate-900/40 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800"
                >
                    <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                    </svg>
                    <h3 class="text-base font-bold text-slate-800 dark:text-slate-200">No Alumni Found</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto mt-1">
                        Try modifying your search term or select "All Alumni" to see the full list of student stories.
                    </p>
                    <button
                        type="button"
                        @click="searchQuery = ''; activeFilter = 'all'"
                        class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#EF7F2E] text-white hover:bg-[#d96e20] transition-colors"
                    >
                        Reset Search
                    </button>
                </div>

                <!-- Alumni Grid: matching the exact 2-column card design from the screenshot -->
                <div
                    x-show="filteredAlumni.length > 0"
                    class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 items-start"
                >
                    <template x-for="alumnus in filteredAlumni" :key="alumnus.id">
                        <div
                            class="bg-white dark:bg-slate-900 rounded-xl sm:rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-200 p-5 sm:p-6 flex flex-col justify-between h-full relative group"
                        >
                            <!-- Featured Ribbon (if applicable) -->
                            <div
                                x-show="alumnus.is_featured"
                                class="absolute top-3 right-3 text-[#EF7F2E]"
                                title="Featured Alumni Story"
                            >
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            </div>

                            <!-- CARD TYPE 1: WITH PHOTO (Dr. Shagoofa & Amal Arif style) -->
                            <template x-if="alumnus.has_photo">
                                <div class="flex flex-col sm:flex-row gap-5 sm:gap-6 items-start">
                                    <!-- Portrait Photo -->
                                    <div
                                        class="w-36 h-48 sm:w-44 sm:h-56 shrink-0 mx-auto sm:mx-0 overflow-hidden rounded-lg sm:rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-800 shadow-xs relative cursor-pointer"
                                        @click="openPhotoModal(alumnus.photo_url, alumnus.name, alumnus.profession || alumnus.institution)"
                                    >
                                        <img
                                            :src="alumnus.photo_url"
                                            :alt="alumnus.name"
                                            class="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-300"
                                        >
                                        <div class="absolute inset-0 bg-slate-950/20 opacity-0 hover:opacity-100 transition-opacity flex items-center justify-center text-white">
                                            <span class="p-1.5 bg-black/60 rounded-full">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Content Column -->
                                    <div class="flex-1 flex flex-col justify-between w-full">
                                        <div>
                                            <!-- Name Header -->
                                            <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white text-center sm:text-center tracking-tight" x-text="alumnus.name"></h3>

                                            <!-- Subtle Horizontal Line (as in screenshot) -->
                                            <hr class="my-2.5 border-slate-200 dark:border-slate-800">

                                            <!-- Story Body Text -->
                                            <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed font-normal whitespace-pre-line" x-text="alumnus.story"></p>
                                        </div>

                                        <!-- Meta Footer (Institution / Role) -->
                                        <div class="mt-4 pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-xs">
                                            <span
                                                x-show="alumnus.profession"
                                                class="font-medium text-slate-700 dark:text-slate-300"
                                                x-text="alumnus.profession"
                                            ></span>
                                            <span
                                                x-show="alumnus.institution"
                                                class="font-semibold text-[#EF7F2E] ml-auto"
                                                x-text="alumnus.institution"
                                            ></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- CARD TYPE 2: WITHOUT PHOTO (Sara Noor & Siraj Alam quote style) -->
                            <template x-if="!alumnus.has_photo">
                                <div class="flex flex-col justify-between h-full">
                                    <div>
                                        <!-- Name Header -->
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white text-center tracking-tight" x-text="alumnus.name"></h3>

                                        <!-- Subtle Horizontal Line (as in screenshot) -->
                                        <hr class="my-2.5 border-slate-200 dark:border-slate-800">

                                        <!-- Story Body Text -->
                                        <div class="relative py-1">
                                            <p class="text-xs sm:text-[13px] text-slate-600 dark:text-slate-300 leading-relaxed font-normal text-center sm:text-left whitespace-pre-line" x-text="alumnus.story"></p>
                                        </div>
                                    </div>

                                    <!-- Bottom Details with Right-Aligned Institution (e.g. AKHSS Hunza, AKHSS Gilgit) -->
                                    <div class="mt-6 pt-3 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                                        <span
                                            x-show="alumnus.batch"
                                            class="text-xs text-slate-400 font-medium"
                                            x-text="alumnus.batch"
                                        ></span>
                                        <div class="ml-auto text-right">
                                            <span
                                                x-show="alumnus.institution"
                                                class="text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] transition-colors"
                                                x-text="alumnus.institution"
                                            ></span>
                                        </div>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </template>
                </div>

            </div>
        </section>

        <!-- ================= SECTION 5: REGISTRATION & ENGAGEMENT CTA ================= -->
        <section id="register" class="py-12 sm:py-16 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-900 text-white relative overflow-hidden border-t border-slate-800">
            <!-- Decorative background elements -->
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#EF7F2E]/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-[#2AAC59]/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#2AAC59]/20 text-[#2AAC59] border border-[#2AAC59]/30 mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    MFF Alumni Community
                </span>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight">
                    {{ $alumniSetting?->registration_title ?: 'Are You an MFF Alumnus?' }}
                </h2>

                <p class="mt-3 text-sm sm:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    {{ $alumniSetting?->registration_description ?: 'Stay connected with your alma mater, share your career journey, mentor the next generation of students, or collaborate with us on community impact.' }}
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-4">
                    <a
                        href="{{ route('alumni.register') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold bg-[#EF7F2E] hover:bg-[#d96e20] text-white shadow-lg shadow-[#EF7F2E]/25 transition-all transform hover:-translate-y-0.5 cursor-pointer !no-underline"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>{{ $alumniSetting?->registration_button_text ?: 'Register as Alumnus' }}</span>
                    </a>

                    <a
                        href="{{ url('/contact') }}"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold bg-white/10 hover:bg-white/20 text-white border border-white/20 backdrop-blur-xs transition-all !no-underline"
                    >
                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Contact Alumni Desk</span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- ================= PHOTO PREVIEW LIGHTBOX MODAL ================= -->
    <div
        x-show="photoModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-sm"
        @click.self="closePhotoModal()"
    >
        <div class="relative max-w-lg w-full bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-2xl p-4 sm:p-5">
            <button
                type="button"
                @click="closePhotoModal()"
                class="absolute top-3 right-3 text-slate-400 hover:text-white bg-slate-800/80 hover:bg-slate-700 p-2 rounded-full transition-colors z-10 cursor-pointer"
                aria-label="Close modal"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="aspect-[3/4] max-h-[70vh] rounded-xl overflow-hidden bg-slate-950 mx-auto">
                <img :src="activePhotoUrl" :alt="activePhotoName" class="w-full h-full object-contain">
            </div>

            <div class="mt-4 text-center">
                <h4 class="text-base sm:text-lg font-bold text-white" x-text="activePhotoName"></h4>
                <p class="text-xs text-slate-400 mt-0.5" x-text="activePhotoMeta"></p>
            </div>
        </div>
    </div>

    <!-- ================= ALUMNI REGISTRATION MODAL ================= -->
    <div
        x-show="registrationModalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm overflow-y-auto"
        @click.self="closeRegistrationModal()"
    >
        <div class="relative max-w-xl w-full my-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden shadow-2xl">
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/80 flex items-center justify-between">
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white">Alumni Registration</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Share your details with the Mehnaz Fatima Foundation Alumni Desk.</p>
                </div>
                <button
                    type="button"
                    @click="closeRegistrationModal()"
                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1.5 rounded-lg transition-colors cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form action="{{ route('contact.submit') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="subject" value="Alumni Registration Submission">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Full Name <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="e.g. Dr. Shagoofa"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input
                            type="email"
                            name="email"
                            required
                            placeholder="you@example.com"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Phone / WhatsApp</label>
                        <input
                            type="text"
                            name="phone"
                            placeholder="+92 300 1234567"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Years / Batch at MFF</label>
                        <input
                            type="text"
                            name="batch_period"
                            placeholder="e.g. 2012–2018 or Class of 2018"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Current Profession / Title</label>
                        <input
                            type="text"
                            name="current_role"
                            placeholder="e.g. Doctor, Software Engineer, Student"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Higher Education / Organization</label>
                        <input
                            type="text"
                            name="institution_current"
                            placeholder="e.g. AKHSS, IMDC, KIU, LUMS"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Your MFF Memories &amp; Journey <span class="text-red-500">*</span></label>
                    <textarea
                        name="message"
                        rows="4"
                        required
                        placeholder="Tell us about how MFF influenced your personal growth, cherished memories with teachers and peers, and what you are doing now..."
                        class="w-full px-3 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E]"
                    ></textarea>
                </div>

                @if ($siteSettings?->shouldRenderTurnstileWidget())
                    <div class="pt-1">
                        <div class="cf-turnstile" data-sitekey="{{ $siteSettings->effective_turnstile_site_key }}" data-theme="auto"></div>
                        @error('cf-turnstile-response')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="closeRegistrationModal()"
                        class="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors cursor-pointer"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-lg text-xs font-bold bg-[#EF7F2E] hover:bg-[#d96e20] text-white shadow-xs transition-colors cursor-pointer"
                    >
                        Submit Registration
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
