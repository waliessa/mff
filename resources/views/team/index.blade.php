@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->team_hero_bg_image_url ?? $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Our Team — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="Meet our dedicated team of educators, therapists, and professionals driving Mehnaz Fatima Foundation's mission forward across Gilgit-Baltistan.">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="{
        modalOpen: false,
        activeMember: null,
        openProfile(member) {
            this.activeMember = member;
            this.modalOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeProfile() {
            this.modalOpen = false;
            document.body.classList.remove('overflow-hidden');
            setTimeout(() => { this.activeMember = null; }, 300);
        }
    }"
    @keydown.escape.window="closeProfile()"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="Mehnaz Fatima Foundation Team Banner"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Our Team</span>
                        </nav>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $siteSettings?->team_hero_title ?: 'Our Team' }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: INTRO NARRATIVE (THE PEOPLE BEHIND MFF) ================= -->
        <section class="py-10 sm:py-12 bg-white dark:bg-slate-950 transition-colors">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/80 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                    <span>Leadership &amp; Faculty</span>
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    {{ $siteSettings?->team_hero_subtitle ?: 'The People Behind MFF' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl mx-auto">
                    {{ $siteSettings?->team_hero_description ?: 'Our dedicated team of educators, therapists, and professionals drives Mehnaz Fatima Foundation’s mission forward. With passion, expertise, and compassion, they work every day to create inclusive learning spaces, empower persons with disabilities, and build a stronger, more equitable future for Gilgit-Baltistan.' }}
                </p>
            </div>
        </section>

        <!-- ================= SECTION 3: PATRONS ================= -->
        @if (($siteSettings?->team_show_patrons ?? true) && $patrons->isNotEmpty())
            <section id="patrons" class="py-10 sm:py-14 bg-slate-50 dark:bg-slate-950 border-t border-slate-200/70 dark:border-slate-800 transition-colors">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 space-y-1.5">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $siteSettings?->team_patrons_title ?: 'Patrons' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl mx-auto">
                            {{ $siteSettings?->team_patrons_subtitle ?: 'With their vision and support, our Patrons help Mehnaz Fatima Foundation grow as a beacon of hope and inclusive learning in Gilgit-Baltistan.' }}
                        </p>
                    </div>

                    <!-- 3-Column Compact Card Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 justify-center">
                        @foreach ($patrons as $member)
                            @include('team.partials.member-card', ['member' => $member, 'currentCategory' => 'patrons'])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 4: BOARD MEMBERS ================= -->
        @if (($siteSettings?->team_show_board ?? true) && $boardMembers->isNotEmpty())
            <section id="board" class="py-10 sm:py-14 lg:py-16 bg-white dark:bg-slate-950 border-t border-slate-200/70 dark:border-slate-800 transition-colors">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 space-y-1.5">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $siteSettings?->team_board_title ?: 'Board Members' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl mx-auto">
                            {{ $siteSettings?->team_board_subtitle ?: 'MFF’s Board Members play a vital role in shaping our vision, upholding our values, and leading the foundation with integrity and purpose.' }}
                        </p>
                    </div>

                    <!-- 3-Column Compact Card Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 justify-center">
                        @foreach ($boardMembers as $member)
                            @include('team.partials.member-card', ['member' => $member, 'currentCategory' => 'board_members'])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 5: FOUNDING MEMBERS ================= -->
        @if (($siteSettings?->team_show_founding ?? true) && $foundingMembers->isNotEmpty())
            <section id="founding-members" class="py-10 sm:py-14 lg:py-16 bg-slate-50 dark:bg-slate-950 border-t border-slate-200/70 dark:border-slate-800 transition-colors">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 space-y-1.5">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $siteSettings?->team_founding_title ?: 'Founding Member' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl mx-auto">
                            {{ $siteSettings?->team_founding_subtitle ?: 'MFF’s Founding Members envisioned a future of inclusion and education for all, establishing the foundation’s enduring legacy of service and growth.' }}
                        </p>
                    </div>

                    <!-- 3-Column Compact Card Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 justify-center">
                        @foreach ($foundingMembers as $member)
                            @include('team.partials.member-card', ['member' => $member, 'currentCategory' => 'founding_members'])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 6: EXECUTIVE LEADERSHIP / FACULTY (IF ANY) ================= -->
        @if ($leadership->isNotEmpty())
            <section id="leadership" class="py-10 sm:py-14 bg-white dark:bg-slate-950 border-t border-slate-200/70 dark:border-slate-800 transition-colors">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 space-y-1.5">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                            Executive Leadership &amp; Management
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl mx-auto">
                            Guiding day-to-day operations, pedagogical innovation, clinical programs, and community expansion.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 justify-center">
                        @foreach ($leadership as $member)
                            @include('team.partials.member-card', ['member' => $member, 'currentCategory' => 'leadership'])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($faculty->isNotEmpty())
            <section id="faculty" class="py-10 sm:py-14 bg-slate-50 dark:bg-slate-950 border-t border-slate-200/70 dark:border-slate-800 transition-colors">
                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10 space-y-1.5">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                            Academic &amp; Therapy Faculty
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl mx-auto">
                            Our master educators, speech pathologists, occupational therapists, and special pedagogues.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 justify-center">
                        @foreach ($faculty as $member)
                            @include('team.partials.member-card', ['member' => $member, 'currentCategory' => 'faculty'])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 7: ORGANOGRAM (FROM MOCKUP) ================= -->
        @if (($siteSettings?->team_show_organogram ?? true) && $organogramNodes->isNotEmpty())
            <div class="border-t border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-950">
                <x-organogram-chart :nodes="$organogramNodes" />
            </div>
        @endif

        <!-- ================= SECTION 8: ANNUAL REPORTS / GOVERNANCE (FROM MOCKUP) ================= -->
        @if (($siteSettings?->team_show_annual_reports ?? true) && $annualReports->isNotEmpty())
            <div class="border-t border-slate-200/80 dark:border-slate-800">
                <x-annual-reports-table :reports="$annualReports" class="bg-slate-50 dark:bg-slate-950" />
            </div>
        @endif
    </main>

    <!-- ================= FULL PROFILE DETAILS MODAL (ALPINE.JS) ================= -->
    <div
        x-show="modalOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:py-12 flex items-center justify-center"
        role="dialog"
        aria-modal="true"
        style="display: none;"
    >
        <!-- Backdrop -->
        <div
            class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm transition-opacity"
            @click="closeProfile()"
            aria-hidden="true"
        ></div>

        <!-- Modal Dialog Box -->
        <div
            x-show="modalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative w-full max-w-4xl bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200/90 dark:border-slate-800 overflow-hidden z-10 my-auto text-left"
            @click.stop
        >
            <!-- Close Button -->
            <button
                type="button"
                @click="closeProfile()"
                class="absolute top-4 right-4 sm:top-6 sm:right-6 z-20 w-10 h-10 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white flex items-center justify-center transition shadow-xs cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]"
                aria-label="Close Profile"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <template x-if="activeMember">
                <div class="p-6 sm:p-8 lg:p-10 max-h-[85vh] overflow-y-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-10">
                        <!-- Left Column: Portrait & Highlights -->
                        <div class="lg:col-span-4 space-y-5">
                            <!-- Portrait Card -->
                            <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 shadow-md border-2 border-orange-200/60 dark:border-slate-700 relative">
                                <img
                                    :src="activeMember.photo_url"
                                    :alt="activeMember.name"
                                    class="w-full h-full object-cover object-top"
                                >
                            </div>

                            <!-- Role Badges & Department -->
                            <div class="space-y-2">
                                <span
                                    class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-400"
                                    x-text="activeMember.designation"
                                ></span>

                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight leading-tight" x-text="activeMember.name"></h3>

                                <template x-if="activeMember.qualifications">
                                    <p class="text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-300" x-text="activeMember.qualifications"></p>
                                </template>

                                <template x-if="activeMember.department">
                                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 flex items-center gap-1.5 pt-1">
                                        <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                        <span x-text="activeMember.department"></span>
                                    </p>
                                </template>
                            </div>

                            <!-- Contact Points & Social Links -->
                            <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800 space-y-2.5 text-xs">
                                <template x-if="activeMember.email">
                                    <a :href="'mailto:' + activeMember.email" class="flex items-center gap-2 text-slate-700 dark:text-slate-300 hover:text-[#EF7F2E] transition-colors !no-underline">
                                        <svg class="w-4 h-4 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <span class="truncate" x-text="activeMember.email"></span>
                                    </a>
                                </template>

                                <template x-if="activeMember.phone">
                                    <div class="flex items-center gap-2 text-slate-700 dark:text-slate-300">
                                        <svg class="w-4 h-4 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span x-text="activeMember.phone"></span>
                                    </div>
                                </template>

                                <!-- Social Media Links -->
                                <div class="flex items-center gap-2.5 pt-2">
                                    <template x-if="activeMember.linkedin_url">
                                        <a :href="activeMember.linkedin_url" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-[#0077b5] text-slate-600 hover:text-white dark:bg-slate-800 dark:hover:bg-[#0077b5] flex items-center justify-center transition" title="LinkedIn Profile">
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                        </a>
                                    </template>

                                    <template x-if="activeMember.twitter_url">
                                        <a :href="activeMember.twitter_url" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-900 text-slate-600 hover:text-white dark:bg-slate-800 dark:hover:bg-slate-700 flex items-center justify-center transition" title="Twitter / X Profile">
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                        </a>
                                    </template>

                                    <template x-if="activeMember.website_url">
                                        <a :href="activeMember.website_url" target="_blank" rel="noopener noreferrer" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-[#EF7F2E] text-slate-600 hover:text-white dark:bg-slate-800 dark:hover:bg-[#EF7F2E] flex items-center justify-center transition" title="Personal Website">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                            </svg>
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Biography, Expertise, Key Achievements -->
                        <div class="lg:col-span-8 space-y-6">
                            <!-- Biography Heading -->
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-[#EF7F2E] mb-2 flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    <span>Full Profile &amp; Biography</span>
                                </h4>
                                <div class="prose prose-sm dark:prose-invert max-w-none text-slate-700 dark:text-slate-300 leading-relaxed space-y-3" x-html="activeMember.bio || '<p>' + (activeMember.summary || 'Profile narrative coming soon.') + '</p>'">
                                </div>
                            </div>

                            <!-- Areas of Expertise Tags -->
                            <template x-if="activeMember.expertise_areas && activeMember.expertise_areas.length > 0">
                                <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-2.5">
                                        Areas of Expertise &amp; Specialization
                                    </h4>
                                    <div class="flex flex-wrap gap-2">
                                        <template x-for="tag in activeMember.expertise_areas" :key="tag">
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-[#2AAC59] dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200/60 dark:border-emerald-900/50" x-text="tag"></span>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <!-- Key Achievements / Highlights -->
                            <template x-if="activeMember.achievements && activeMember.achievements.length > 0">
                                <div class="pt-4 border-t border-slate-200/80 dark:border-slate-800">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white mb-2.5">
                                        Key Highlights &amp; Contributions
                                    </h4>
                                    <ul class="space-y-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                                        <template x-for="achievement in activeMember.achievements" :key="achievement">
                                            <li class="flex items-start gap-2.5">
                                                <svg class="w-4 h-4 text-[#2AAC59] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                </svg>
                                                <span x-text="achievement"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
