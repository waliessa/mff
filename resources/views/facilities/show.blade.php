@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $facility->title }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $facility->excerpt }}">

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
                alt="{{ $facility->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation & Category (Inline) -->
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
                            <a href="{{ route('facilities.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>School Facilities</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $facility->title }}</span>
                        </nav>

                        @if ($facility->category)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                {{ $facility->category }}
                            </span>
                        @endif
                    </div>

                    <!-- Facility Title -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $facility->title }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: FACILITY CONTENT & DETAILS ================= -->
        <section class="py-12 sm:py-16 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12 items-start">
                    <!-- Main Body Column -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Photograph Banner -->
                        <div class="relative w-full aspect-[16/10] rounded-3xl overflow-hidden shadow-lg bg-slate-100 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-800">
                            <img
                                src="{{ $facility->image_url }}"
                                alt="{{ $facility->title }}"
                                class="w-full h-full object-cover object-center"
                            >
                        </div>

                        <!-- Full Rich Text Content -->
                        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-10 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>Facility Overview &amp; Specifications</span>
                            </h2>

                            <div class="page-rich-content text-slate-700 dark:text-slate-200 leading-relaxed space-y-4">
                                {!! $facility->description !!}
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Information Card -->
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-slate-50 dark:bg-slate-900 rounded-3xl p-6 sm:p-8 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-6">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                                <span>Facility Specifications</span>
                            </h3>

                            <ul class="space-y-4 text-xs sm:text-sm">
                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <strong class="block text-slate-900 dark:text-white font-semibold">Campus Location</strong>
                                        <span class="text-slate-600 dark:text-slate-400">Mehnaz Fatima Complex, Jutial, Gilgit</span>
                                    </div>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <strong class="block text-slate-900 dark:text-white font-semibold">Accessibility Standards</strong>
                                        <span class="text-slate-600 dark:text-slate-400">100% Barrier-Free, Wheelchair Ramps &amp; Wide Access</span>
                                    </div>
                                </li>

                                <li class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-blue-100 dark:bg-blue-950/60 text-blue-600 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <strong class="block text-slate-900 dark:text-white font-semibold">Supervision &amp; Faculty</strong>
                                        <span class="text-slate-600 dark:text-slate-400">Licensed Specialists &amp; Trained Inclusion Educators</span>
                                    </div>
                                </li>
                            </ul>

                            <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-3">
                                <a
                                    href="{{ route('contact') }}"
                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-xs sm:text-sm transition-all shadow-md !no-underline"
                                >
                                    <span>Schedule a Campus Visit</span>
                                    <span>&rarr;</span>
                                </a>

                                <a
                                    href="{{ route('facilities.index') }}"
                                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 font-semibold text-xs transition-colors hover:bg-slate-100 dark:hover:bg-slate-700 !no-underline"
                                >
                                    <span>&larr; View All Facilities</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Facilities -->
                @if ($relatedFacilities && $relatedFacilities->isNotEmpty())
                    <div class="mt-16 sm:mt-20 pt-12 border-t border-slate-200 dark:border-slate-800">
                        <div class="max-w-3xl mb-8">
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                                Other Learning &amp; Therapeutic Spaces
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">
                                Discover more purpose-built facilities across the Mehnaz Fatima Foundation campus.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                            @foreach ($relatedFacilities as $related)
                                <article class="bg-white dark:bg-slate-900 rounded-3xl p-5 shadow-xs border border-slate-200/80 dark:border-slate-800 hover:shadow-lg transition-all flex flex-col justify-between group">
                                    <div>
                                        <a href="{{ route('facilities.show', $related->slug) }}" class="block relative aspect-[16/10] rounded-2xl overflow-hidden mb-4 bg-slate-100 dark:bg-slate-800 !no-underline">
                                            <img
                                                src="{{ $related->image_url }}"
                                                alt="{{ $related->title }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                            >
                                        </a>
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug">
                                            <a href="{{ route('facilities.show', $related->slug) }}" class="!no-underline text-inherit">
                                                {{ $related->title }}
                                            </a>
                                        </h3>
                                    </div>
                                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800">
                                        <a href="{{ route('facilities.show', $related->slug) }}" class="text-xs font-bold text-[#EF7F2E] hover:underline !no-underline inline-flex items-center gap-1">
                                            <span>Explore &rarr;</span>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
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
