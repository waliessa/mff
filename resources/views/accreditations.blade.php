@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $pageTitle = 'Accreditations & Achievements';
    $pageSubtitle = 'Mehnaz Fatima Foundation is rigorously accredited, certified, and endorsed by national statutory authorities, educational boards, and philanthropic governance bodies.';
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
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $pageTitle }}"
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
                            <a href="{{ url('/about') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>About Us</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Accreditations &amp; Achievements</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            Governance &amp; Distinction
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $pageTitle }}
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $pageSubtitle }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: QUICK JUMP TABS ================= -->
        <div class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/60 sticky top-0 z-30 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <nav class="flex items-center gap-6 overflow-x-auto no-scrollbar py-3 text-xs sm:text-sm font-semibold">
                    <a href="#accreditations" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                        <span>Institutional Accreditations</span>
                    </a>
                    <a href="#achievements" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#2AAC59]"></span>
                        <span>Key Achievements &amp; Awards</span>
                    </a>
                    <a href="#governance" class="text-slate-700 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors whitespace-nowrap !no-underline flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        <span>Governance &amp; Audits</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- ================= SECTION 3: INSTITUTIONAL ACCREDITATIONS & CERTIFICATIONS ================= -->
        <section id="accreditations" class="py-12 sm:py-16 lg:py-20 bg-[#FDF6EB] dark:bg-slate-950 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                        <span>Regulatory Compliance &amp; Standards</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                        Institutional Accreditations &amp; Certifications
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        Mehnaz Fatima Foundation is rigorously evaluated, accredited, and audited by premier statutory authorities, international curriculum boards, and non-profit accreditation bodies.
                    </p>
                </div>

                <!-- Accreditation Cards Grid -->
                @if ($accreditations && $accreditations->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($accreditations as $acc)
                            <article class="bg-white dark:bg-slate-900 rounded-3xl p-6 shadow-sm border border-amber-100/90 dark:border-slate-800 hover:shadow-xl hover:border-[#EF7F2E]/40 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group">
                                <div>
                                    <div class="h-16 w-auto flex items-center justify-start mb-4">
                                        @if (!empty($acc->logo_url))
                                            <img
                                                src="{{ $acc->logo_url }}"
                                                alt="{{ $acc->title }}"
                                                class="max-h-14 max-w-[160px] object-contain group-hover:scale-105 transition-transform duration-300"
                                                loading="lazy"
                                            >
                                        @else
                                            <div class="w-14 h-14 rounded-2xl bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-400 flex items-center justify-center font-black text-sm shadow-xs">
                                                {{ $acc->acronym ?? 'MFF' }}
                                            </div>
                                        @endif
                                    </div>
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white mb-2.5 leading-snug group-hover:text-[#EF7F2E] transition-colors">
                                        {{ $acc->title }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $acc->description }}
                                    </p>
                                </div>
                                @if (!empty($acc->badge) || !empty($acc->website_url))
                                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2 text-xs font-semibold">
                                        @if (!empty($acc->badge))
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-100 dark:bg-orange-950/80 text-[#EF7F2E] dark:text-orange-300 border border-orange-200 dark:border-orange-800">
                                                {{ $acc->badge }}
                                            </span>
                                        @endif
                                        @if (!empty($acc->website_url))
                                            <a
                                                href="{{ $acc->website_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1.5 text-slate-500 hover:text-[#EF7F2E] transition-colors !no-underline group/link"
                                                title="Visit authority verification website"
                                            >
                                                <span class="text-xs font-medium">Verify Authority</span>
                                                <svg class="w-3.5 h-3.5 transition-transform group-hover/link:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 4: KEY ACHIEVEMENTS & AWARDS HIGHLIGHTS ================= -->
        <section id="achievements" class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-900/60 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Milestones &amp; Honors</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                        Major Achievements &amp; Awards
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        From inclusive education distinctions to national athletic gold medals and international cultural exchanges, celebrating our community’s milestones.
                    </p>
                </div>

                @if ($achievements && $achievements->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($achievements->take(6) as $item)
                            <article class="bg-white dark:bg-slate-900 rounded-3xl p-5 sm:p-6 shadow-xs hover:shadow-xl border border-slate-200/80 dark:border-slate-800 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group">
                                <div>
                                    <!-- Card Image -->
                                    <div class="relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 mb-5">
                                        <img
                                            src="{{ $item->image_url }}"
                                            alt="{{ $item->title }}"
                                            class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
                                            loading="lazy"
                                        >
                                        @if ($item->category)
                                            <div class="absolute top-3.5 left-3.5">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/95 dark:bg-slate-900/95 text-[#EF7F2E] backdrop-blur-xs shadow-xs">
                                                    {{ $item->category }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Date Metadata -->
                                    @if ($item->formatted_date)
                                        <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2">
                                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>{{ $item->formatted_date }}</span>
                                        </div>
                                    @endif

                                    <!-- Title -->
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug line-clamp-2 mb-2 group-hover:text-[#EF7F2E] transition-colors">
                                        {{ $item->title }}
                                    </h3>

                                    <!-- Description -->
                                    @if ($item->description)
                                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-3 leading-relaxed">
                                            {{ $item->description }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Button to Full Filterable Gallery -->
                    <div class="mt-10 sm:mt-12 text-center">
                        <a
                            href="{{ route('achievements.index') }}"
                            class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-lg hover:shadow-orange-500/30 hover:-translate-y-0.5 transition-all !no-underline group cursor-pointer"
                        >
                            <span>Browse All Achievements &amp; Awards Gallery</span>
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 5: GOVERNANCE & AUDIT ASSURANCE ================= -->
        <section id="governance" class="py-12 sm:py-16 lg:py-20 bg-slate-50 dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mx-auto text-center mb-10 sm:mb-14">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-100 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300 mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        <span>Institutional Transparency</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                        Governance, Audits &amp; Compliance Assurances
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        We adhere to the highest codes of corporate governance and fiscal stewardship under statutory regulations in Pakistan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                    <!-- Pillar 1 -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-7 shadow-xs border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                                Statutory Registration &amp; SECP
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                Incorporated under Section 42 of the Companies Act 2017 as a non-profit company with public-benefit objectives.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs font-semibold text-[#EF7F2E]">
                            <span>Section 42 License</span>
                        </div>
                    </div>

                    <!-- Pillar 2 -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-7 shadow-xs border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                                External Independent Audits
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                Annual accounts are audited independently by certified chartered accountant firms, ensuring donor transparency and zero discrepancies.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs font-semibold text-emerald-600">
                            <span>Chartered Accountants Audited</span>
                        </div>
                    </div>

                    <!-- Pillar 3 -->
                    <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 sm:p-7 shadow-xs border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-950/60 text-blue-600 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                                PCP Governance Certification
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                Awarded certification by the Pakistan Centre for Philanthropy (PCP) for excellence in governance, financial transparency, and program efficacy.
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 text-xs font-semibold text-blue-600">
                            <span>PCP Certified NPO</span>
                        </div>
                    </div>
                </div>

                <div class="mt-10 sm:mt-12 text-center">
                    <a
                        href="{{ route('downloads.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 hover:bg-slate-800 dark:hover:bg-slate-100 font-semibold text-xs sm:text-sm transition-all shadow-md !no-underline"
                    >
                        <span>Download Annual Audit &amp; Governance Reports</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 6: CALL TO ACTION BANNER ================= -->
        @if ($cta)
            <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="relative overflow-hidden rounded-3xl {{ $cta->background_classes ?? 'bg-gradient-to-r from-[#EF7F2E] via-[#E26F1E] to-[#2AAC59]' }} text-white p-8 sm:p-12 lg:p-16 shadow-xl">
                        <!-- Ambient Pattern Overlay -->
                        <div class="absolute inset-0 bg-[radial-gradient(#ffffff18_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none opacity-60"></div>
                        <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

                        <div class="relative z-10 max-w-3xl space-y-4">
                            @if (!empty($cta->badge_text))
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 text-white backdrop-blur-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                    <span>{{ $cta->badge_text }}</span>
                                </span>
                            @endif

                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                                {{ $cta->heading }}
                            </h2>

                            <p class="text-sm sm:text-base text-white/95 leading-relaxed font-medium">
                                {{ $cta->description }}
                            </p>

                            @if (!empty($cta->primary_button_text) || !empty($cta->secondary_button_text))
                                <div class="flex flex-wrap items-center gap-3 pt-3">
                                    @if (!empty($cta->primary_button_text))
                                        <a
                                            href="{{ str_starts_with($cta->primary_button_url, 'http') ? $cta->primary_button_url : url($cta->primary_button_url ?: '/#involved') }}"
                                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white text-[#212529] font-bold text-xs sm:text-sm hover:bg-slate-100 transition shadow-md !no-underline"
                                        >
                                            <span>{{ $cta->primary_button_text }}</span>
                                            <span>&rarr;</span>
                                        </a>
                                    @endif

                                    @if (!empty($cta->secondary_button_text))
                                        <a
                                            href="{{ str_starts_with($cta->secondary_button_url, 'http') ? $cta->secondary_button_url : url($cta->secondary_button_url ?: '/#contact') }}"
                                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-black/20 hover:bg-black/30 border border-white/40 text-white font-bold text-xs sm:text-sm transition !no-underline"
                                        >
                                            <span>{{ $cta->secondary_button_text }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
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
