@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = asset('images/bredcrum.jpg');
    $pageTitle = 'Our Academic & Inclusive Programs';
    $pageSubtitle = 'Comprehensive educational, rehabilitation, and developmental programs tailored to stimulate potential and nurture every learner.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ Str::limit($pageSubtitle, 160) }}">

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
        <!-- ================= HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $pageTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Programs &amp; Pillars</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            All Disciplines
                        </span>
                    </div>

                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $pageTitle }}
                    </h1>

                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $pageSubtitle }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= CATEGORY SECTIONS WITH PROGRAMS ================= -->
        <section class="py-12 sm:py-16 bg-slate-50/60 dark:bg-slate-950 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
                @foreach ($categories as $cat)
                    <div id="category-{{ $cat->slug }}" class="scroll-mt-28 space-y-6">
                        <!-- Category Header Bar -->
                        <div class="flex items-center justify-between gap-4 p-5 sm:p-6 rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-orange-500/10 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                    <x-category-icon :icon="$cat->resolved_icon" class="w-6 h-6" />
                                </div>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                    {{ $cat->name }}
                                </h2>
                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                {{ $cat->programs->count() }} {{ Str::plural('Program', $cat->programs->count()) }}
                            </span>
                        </div>

                        <!-- Category Programs -->
                        @if ($cat->programs->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                                @foreach ($cat->programs as $prog)
                                    @php
                                        $isGreen = ($prog->color === 'green' || ($loop->index % 2 === 1));
                                        $accentColorClass = $isGreen ? 'text-[#2AAC59]' : 'text-[#EF7F2E]';
                                        $accentBgClass = $isGreen ? 'bg-emerald-500/10 dark:bg-emerald-500/20' : 'bg-orange-500/10 dark:bg-orange-500/20';
                                        $hoverBorderClass = $isGreen ? 'hover:border-[#2AAC59]/60' : 'hover:border-[#EF7F2E]/60';
                                        $btnBgClass = $isGreen ? 'bg-[#2AAC59] hover:bg-[#23924b]' : 'bg-[#EF7F2E] hover:bg-[#d96e22]';
                                        $topBarGradient = $isGreen ? 'from-[#2AAC59] via-[#34D399] to-[#2AAC59]' : 'from-[#EF7F2E] via-[#F59E0B] to-[#EF7F2E]';
                                    @endphp

                                    <article class="group bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs hover:shadow-xl hover:-translate-y-1.5 {{ $hoverBorderClass }} transition-all duration-300 overflow-hidden flex flex-col justify-between">
                                        <div>
                                            <!-- Top Decorative Color Accent Bar -->
                                            <div class="h-1.5 w-full bg-gradient-to-r {{ $topBarGradient }}"></div>

                                            <div class="p-6 sm:p-7 space-y-4">
                                                <div class="flex items-center justify-between">
                                                    <div class="w-13 h-13 rounded-2xl {{ $accentBgClass }} {{ $accentColorClass }} flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                                                        <x-category-icon :icon="$prog->icon ?: $cat->resolved_icon" class="w-6 h-6" />
                                                    </div>
                                                    @if ($prog->badge)
                                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-slate-100 dark:bg-slate-800 {{ $accentColorClass }}">
                                                            {{ $prog->badge }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug">
                                                    <a href="{{ route('programs.show', $prog->slug) }}" class="hover:no-underline no-underline text-inherit">
                                                        {{ $prog->title }}
                                                    </a>
                                                </h3>
                                            </div>
                                        </div>

                                        <div class="p-6 sm:p-7 pt-0">
                                            <a
                                                href="{{ route('programs.show', $prog->slug) }}"
                                                class="w-full inline-flex items-center justify-center gap-2 text-xs sm:text-sm font-bold text-white px-4 py-2.5 rounded-xl {{ $btnBgClass }} shadow-xs group-hover:shadow-md transition-all duration-200 !no-underline"
                                            >
                                                <span>View Program Details</span>
                                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 px-4 bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700">
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Programs in {{ $cat->name }} are currently being updated.
                                </p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
