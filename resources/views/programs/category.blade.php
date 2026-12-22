@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $categoryBanner = $category->formatted_banner_image_url ?: ($siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png'));
    $pageTitle = $category->name . ' Programs';
    $pageSubtitle = $category->description ?: 'Explore specialized educational, developmental, and inclusive programs under ' . $category->name . '.';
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
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-6 sm:py-8 lg:py-10 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $categoryBanner }}"
                alt="{{ $category->name }} banner"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-900/60 to-slate-950/40 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-25"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl bg-gradient-to-r from-black/85 via-slate-900/60 to-transparent rounded-2xl p-5 sm:p-7 space-y-3 text-left">
                    <!-- Breadcrumbs Navigation & Category Badge -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex items-center gap-1.5 text-xs text-slate-200 px-3 py-1.5 rounded-lg bg-black/60 border border-white/15 font-medium drop-shadow-xs" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-400 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('programs.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                Programs
                            </a>
                            <svg class="w-3 h-3 text-slate-400 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">
                                {{ $category->name }}
                            </span>
                        </nav>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                            Academic Category
                        </span>
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#EF7F2E] to-[#d96e22] text-white flex items-center justify-center shrink-0 shadow-md">
                            <x-category-icon :icon="$category->resolved_icon" class="w-6 h-6" />
                        </div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight leading-tight drop-shadow-sm">
                            {{ $category->name }}
                        </h1>
                    </div>

                    <p class="text-sm sm:text-base text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-2xl">
                        {{ $pageSubtitle }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: CATEGORY SWITCHER TABS ================= -->
        @if ($allCategories->isNotEmpty() && $allCategories->count() > 1)
            <div class="bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 transition-colors shadow-2xs">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2 overflow-x-auto scrollbar-none py-1">
                            <a
                                href="{{ route('programs.index') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 !no-underline"
                            >
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                <span>All Programs</span>
                            </a>

                            @foreach ($allCategories as $catItem)
                                @php
                                    $isCurrent = ($catItem->id === $category->id);
                                @endphp
                                <a
                                    href="{{ route('programs.category', $catItem->slug) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all shrink-0 !no-underline {{ $isCurrent ? 'bg-[#EF7F2E] text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}"
                                >
                                    <x-category-icon :icon="$catItem->resolved_icon" class="w-3.5 h-3.5 {{ $isCurrent ? 'text-white' : 'text-[#EF7F2E]' }}" />
                                    <span>{{ $catItem->name }}</span>
                                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $isCurrent ? 'bg-black/20 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }} font-extrabold">
                                        {{ $catItem->programs_count ?? $catItem->programs->count() }}
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        <a
                            href="{{ url('/#beliefs') }}"
                            class="hidden md:inline-flex items-center gap-1 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-[#EF7F2E] shrink-0 !no-underline"
                        >
                            &larr; Back to Home Categories
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- ================= SECTION 3: CATEGORY PROGRAMS LISTING ================= -->
        <section class="py-12 sm:py-16 bg-slate-50/60 dark:bg-slate-950 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header with Program Count -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 dark:border-slate-800 pb-5 mb-8 sm:mb-10">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-bold text-[#2AAC59] uppercase tracking-wider mb-1">
                            <span>Specialized Curricula &amp; Interventions</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            Programs in {{ $category->name }}
                        </h2>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70 self-start sm:self-auto">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                        {{ $programs->count() }} {{ Str::plural('Program', $programs->count()) }} Available
                    </span>
                </div>

                @if ($programs->isNotEmpty())
                    <!-- Programs Cards Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($programs as $index => $prog)
                            @php
                                $isGreen = ($prog->color === 'green' || ($index % 2 === 1));
                                $accentColor = $isGreen ? '#2AAC59' : '#EF7F2E';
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

                                    <!-- Content Body -->
                                    <div class="p-6 sm:p-7 space-y-4">
                                        <!-- Top Icon & Badge -->
                                        <div class="flex items-center justify-between">
                                            <div class="w-13 h-13 rounded-2xl {{ $accentBgClass }} {{ $accentColorClass }} flex items-center justify-center transition-transform group-hover:scale-110 duration-300 shrink-0">
                                                <x-category-icon :icon="$prog->icon ?: $category->resolved_icon" class="w-6 h-6" />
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

                                <!-- Card Footer CTA -->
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
                    <!-- Empty State -->
                    <div class="text-center py-16 px-6 bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 max-w-xl mx-auto shadow-xs">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-orange-500/10 text-[#EF7F2E] flex items-center justify-center mb-4">
                            <x-category-icon :icon="$category->resolved_icon" class="w-8 h-8" />
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">
                            Programs Under Development
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-2 max-w-md mx-auto leading-relaxed">
                            Curriculum details and specific intervention programs for <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $category->name }}</span> are currently being finalized. Please check back soon or explore our other educational programs.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                            <a
                                href="{{ route('programs.index') }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96e22] shadow-xs transition-colors !no-underline"
                            >
                                <span>Browse All Programs</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                            <a
                                href="{{ route('contact') }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors !no-underline"
                            >
                                Contact Inquiries
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 4: EXPLORE OTHER CATEGORIES ================= -->
        @php
            $otherCategories = $allCategories->where('id', '!=', $category->id);
        @endphp
        @if ($otherCategories->isNotEmpty())
            <section class="py-12 sm:py-16 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 space-y-2">
                        <div class="inline-flex items-center gap-2 text-xs font-semibold text-[#EF7F2E] uppercase tracking-wider">
                            Explore More Academic Pillars
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                            Other Categories at Mehnaz Fatima Foundation
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 max-w-4xl mx-auto">
                        @foreach ($otherCategories as $otherCat)
                            <a
                                href="{{ route('programs.category', $otherCat->slug) }}"
                                class="group p-6 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/70 hover:border-[#EF7F2E]/60 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex items-start gap-4 !no-underline"
                            >
                                <div class="w-12 h-12 rounded-xl bg-orange-500/10 text-[#EF7F2E] flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                    <x-category-icon :icon="$otherCat->resolved_icon" class="w-6 h-6" />
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors truncate">
                                            {{ $otherCat->name }}
                                        </h3>
                                        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 shrink-0">
                                            {{ $otherCat->programs_count ?? $otherCat->programs->count() }} {{ Str::plural('program', $otherCat->programs_count ?? $otherCat->programs->count()) }}
                                        </span>
                                    </div>
                                    @if ($otherCat->description)
                                        <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 mt-1">
                                            {{ $otherCat->description }}
                                        </p>
                                    @endif
                                    <span class="inline-flex items-center gap-1 text-xs font-bold text-[#EF7F2E] mt-3 group-hover:translate-x-1 transition-transform">
                                        View Category Programs &rarr;
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
