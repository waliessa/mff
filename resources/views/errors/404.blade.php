@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');

    $phoneRaw = $siteSettings?->phone ?? '';
    $phoneNumbers = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $phoneRaw)));
    $primaryPhone = !empty($phoneNumbers) ? reset($phoneNumbers) : '+92-5811 454966';

    $emailRaw = $siteSettings?->email ?? '';
    $emailAddresses = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $emailRaw)));
    $primaryEmail = !empty($emailAddresses) ? reset($emailAddresses) : 'info@mff.org.pk';

    $whatsappNumber = preg_replace('/[^0-9]/', '', $siteSettings?->whatsapp_number ?? '923455184284');
    if (empty($whatsappNumber)) {
        $whatsappNumber = '923455184284';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">

    <title>404 - Page Not Found — {{ $schoolName }}</title>
    <meta name="description" content="The page you are looking for could not be found on {{ $schoolName }}. Explore our programs, annual reports, downloads, and contact channels.">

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
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $schoolName }} Campus"
                class="absolute inset-0 w-full h-full object-cover object-center transform scale-105 opacity-40 dark:opacity-30"
            >
            <!-- Ambient Gradient Overlay -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Error 404</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E] animate-pulse"></span>
                            Page Not Found
                        </span>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        Oops! We Can't Find That Page
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: 404 HERO CONTENT & ACTIONS ================= -->
        <section class="py-12 sm:py-16 lg:py-20 bg-slate-50 dark:bg-slate-900/40 relative">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                <!-- Visual 404 Centrepiece -->
                <div class="relative inline-flex items-center justify-center mb-8">
                    <!-- Ambient Glow Behind 404 -->
                    <div class="absolute -inset-4 bg-gradient-to-r from-[#EF7F2E]/20 via-amber-500/15 to-[#2AAC59]/20 rounded-full blur-2xl -z-10"></div>

                    <div class="flex items-center justify-center gap-2 sm:gap-4">
                        <span class="text-7xl sm:text-9xl font-black tracking-tight text-slate-900 dark:text-white select-none">
                            4
                        </span>

                        <!-- Brand Logo Badge representing 0 -->
                        <div class="w-20 h-20 sm:w-28 sm:h-28 rounded-3xl bg-gradient-to-br from-[#EF7F2E] to-[#2AAC59] p-1 shadow-xl shadow-[#EF7F2E]/25 hover:scale-105 transition-transform duration-300">
                            <div class="w-full h-full rounded-[22px] bg-white dark:bg-slate-900 flex items-center justify-center p-2.5 sm:p-3.5">
                                <img
                                    src="{{ $siteSettings?->logo_url ?? asset('images/logo.png') }}"
                                    alt="{{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation Logo' }}"
                                    class="w-full h-full object-contain select-none pointer-events-none"
                                    loading="eager"
                                >
                            </div>
                        </div>

                        <span class="text-7xl sm:text-9xl font-black tracking-tight text-slate-900 dark:text-white select-none">
                            4
                        </span>
                    </div>
                </div>

                <!-- Descriptive Message -->
                <div class="max-w-2xl mx-auto space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Lost Your Way Around Our Campus?
                    </h2>
                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                        The link you followed may be broken, outdated, or the page might have moved to a new home. Don't worry — all our core programs, admissions, annual reports, and donation channels are just a click away!
                    </p>
                </div>

                <!-- Primary Call-to-Action Buttons -->
                <div class="mt-8 sm:mt-10 flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                    <a
                        href="{{ url('/') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-bold text-sm text-white bg-[#EF7F2E] hover:bg-[#D96B1D] shadow-lg shadow-[#EF7F2E]/25 hover:shadow-xl hover:shadow-[#EF7F2E]/35 transform hover:-translate-y-0.5 transition-all !no-underline"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Back to Homepage</span>
                    </a>

                    <a
                        href="{{ route('donate') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-bold text-sm text-white bg-[#2AAC59] hover:bg-[#187A3C] shadow-lg shadow-[#2AAC59]/20 hover:shadow-xl hover:shadow-[#2AAC59]/30 transform hover:-translate-y-0.5 transition-all !no-underline"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <span>Support Our Cause</span>
                    </a>

                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-semibold text-sm text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 hover:border-[#EF7F2E] hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] shadow-sm transform hover:-translate-y-0.5 transition-all !no-underline"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <span>Contact Office</span>
                    </a>
                </div>

            </div>
        </section>

        <!-- ================= SECTION 3: POPULAR DESTINATIONS GRID ================= -->
        <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#EF7F2E] block mb-1">
                        Helpful Navigation
                    </span>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Looking For Something Specific?
                    </h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                        Explore these frequently visited sections of {{ $schoolName }}.
                    </p>
                </div>

                <!-- Navigation Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">

                    <!-- Card 1: Programs -->
                    <a
                        href="{{ url('/#programs') }}"
                        class="group p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-[#EF7F2E] hover:shadow-lg hover:shadow-[#EF7F2E]/10 transition-all duration-200 !no-underline flex flex-col justify-between"
                    >
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center mb-4 group-hover:bg-[#EF7F2E] group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors mb-1.5 flex items-center gap-1.5">
                                Inclusive Education &amp; Programs
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-[#EF7F2E] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Early childhood Montessori, inclusive secondary school affiliated with AKU-EB, and clinical rehabilitation therapies.
                            </p>
                        </div>
                        <span class="mt-4 text-xs font-semibold text-[#EF7F2E] inline-flex items-center gap-1">
                            Explore Programs &rarr;
                        </span>
                    </a>

                    <!-- Card 2: Annual Reports -->
                    <a
                        href="{{ url('/annual-reports') }}"
                        class="group p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-[#2AAC59] hover:shadow-lg hover:shadow-[#2AAC59]/10 transition-all duration-200 !no-underline flex flex-col justify-between"
                    >
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-[#2AAC59]/10 text-[#2AAC59] flex items-center justify-center mb-4 group-hover:bg-[#2AAC59] group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#2AAC59] transition-colors mb-1.5 flex items-center gap-1.5">
                                Annual Reports &amp; Financials
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-[#2AAC59] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Download our official audited balance sheets, SECP governance disclosures, and yearly institutional achievements.
                            </p>
                        </div>
                        <span class="mt-4 text-xs font-semibold text-[#2AAC59] inline-flex items-center gap-1">
                            Download Reports &rarr;
                        </span>
                    </a>

                    <!-- Card 3: Downloads & Admissions -->
                    <a
                        href="{{ url('/downloads') }}"
                        class="group p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/10 transition-all duration-200 !no-underline flex flex-col justify-between"
                    >
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-blue-500/10 text-blue-500 flex items-center justify-center mb-4 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-blue-500 transition-colors mb-1.5 flex items-center gap-1.5">
                                Downloads &amp; Forms
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-500 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Access admission application forms, fee remission policies, academic circulars, and student guidelines.
                            </p>
                        </div>
                        <span class="mt-4 text-xs font-semibold text-blue-500 inline-flex items-center gap-1">
                            Browse Documents &rarr;
                        </span>
                    </a>

                    <!-- Card 4: School Facilities -->
                    <a
                        href="{{ url('/facilities') }}"
                        class="group p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-purple-500 hover:shadow-lg hover:shadow-purple-500/10 transition-all duration-200 !no-underline flex flex-col justify-between"
                    >
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-purple-500/10 text-purple-500 flex items-center justify-center mb-4 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-purple-500 transition-colors mb-1.5 flex items-center gap-1.5">
                                Campus &amp; Therapy Facilities
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-500 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Take a look at our sensory integration room, speech &amp; occupational therapy clinics, science labs, and playgrounds.
                            </p>
                        </div>
                        <span class="mt-4 text-xs font-semibold text-purple-500 inline-flex items-center gap-1">
                            Tour Campus &rarr;
                        </span>
                    </a>

                    <!-- Card 5: About the Foundation -->
                    <a
                        href="{{ route('about') }}"
                        class="group p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-amber-500 hover:shadow-lg hover:shadow-amber-500/10 transition-all duration-200 !no-underline flex flex-col justify-between"
                    >
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-amber-500/10 text-amber-500 flex items-center justify-center mb-4 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-amber-500 transition-colors mb-1.5 flex items-center gap-1.5">
                                About Our Journey &amp; Impact
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-amber-500 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Learn about our 25+ years of history, leadership, vision, PCP accreditation, and SECP Section 42 non-profit registration.
                            </p>
                        </div>
                        <span class="mt-4 text-xs font-semibold text-amber-500 inline-flex items-center gap-1">
                            Read Our Story &rarr;
                        </span>
                    </a>

                    <!-- Card 6: Volunteer / Get Involved -->
                    <a
                        href="{{ route('volunteer') }}"
                        class="group p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:border-emerald-500 hover:shadow-lg hover:shadow-emerald-500/10 transition-all duration-200 !no-underline flex flex-col justify-between"
                    >
                        <div>
                            <div class="w-11 h-11 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-emerald-500 transition-colors mb-1.5 flex items-center gap-1.5">
                                Volunteer &amp; Get Involved
                                <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-500 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </h4>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                Join our cause by sharing your time, teaching skills, or clinical expertise to enrich the lives of young learners.
                            </p>
                        </div>
                        <span class="mt-4 text-xs font-semibold text-emerald-500 inline-flex items-center gap-1">
                            Join Our Mission &rarr;
                        </span>
                    </a>

                </div>

            </div>
        </section>

        <!-- ================= SECTION 4: DIRECT ASSISTANCE BANNER ================= -->
        <section class="py-10 bg-slate-100 dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="rounded-2xl p-6 sm:p-8 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="space-y-1.5 text-center md:text-left">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#EF7F2E]">Direct Helpline</span>
                        <h4 class="text-lg font-bold text-slate-900 dark:text-white">
                            Need Immediate Assistance or Suspect a Broken Link?
                        </h4>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                            Our administration team in Jutial, Gilgit is happy to assist you directly.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                        <a
                            href="tel:{{ preg_replace('/[^0-9+]/', '', $primaryPhone) }}"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white transition-all !no-underline"
                        >
                            <svg class="w-4 h-4 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <span>{{ $primaryPhone }}</span>
                        </a>

                        <a
                            href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello Mehnaz Fatima Foundation, I encountered a 404 page on your website and need help finding information.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-[#25D366] hover:bg-[#128C7E] transition-all !no-underline shadow-sm"
                        >
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                            <span>WhatsApp Helpline</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
