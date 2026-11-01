@php
    if (!isset($milestones) || $milestones->isEmpty()) {
        $milestones = collect([
            (object) [
                'id' => 1,
                'year' => '1998',
                'year_badge' => '1998',
                'title' => 'Mehnaz Fatima Educational & Welfare Organization (MFEWO) Established',
                'summary' => 'Founded as MFEWO; launched the first Montessori in Gilgit.',
                'body' => 'Launched the first Montessori center in Gilgit with 9 young students, introducing progressive early childhood learning methodologies and a vision for inclusive community welfare.',
                'key_achievement' => 'Pioneered early years Montessori education across Gilgit-Baltistan.',
            ],
            (object) [
                'id' => 2,
                'year' => '2005',
                'year_badge' => '2005',
                'title' => 'Regional Expansion & Master Teacher Training Alliances',
                'summary' => 'Enrolment grew past 750 students across Gilgit-Baltistan.',
                'body' => 'Established formal partnerships with the Pakistan Montessori Association (PMA Karachi) and the International School of Islamabad (ISOI), training master educators and scaling capacity.',
                'key_achievement' => 'Standardized early learning curricula and trained hundreds of regional teachers.',
            ],
            (object) [
                'id' => 3,
                'year' => '2010',
                'year_badge' => '2010',
                'title' => 'Pioneering Inclusive Education & Special Needs Integration',
                'summary' => 'Introduced community-based rehabilitation and special education programs.',
                'body' => 'Recognizing that neurodiverse children and persons with disabilities were excluded from schooling, MFF integrated clinical speech therapy, occupational therapy, and physiotherapy directly into classrooms.',
                'key_achievement' => "Established GB's first integrated special education and therapy model.",
            ],
            (object) [
                'id' => 4,
                'year' => '2017',
                'year_badge' => '2017',
                'title' => 'Incorporation under Section 42 of Companies Act with SECP',
                'summary' => 'Officially registered as Mehnaz Fatima Foundation with SECP.',
                'body' => 'Transformed into Mehnaz Fatima Foundation (MFF) — registered under Section 42 with the Securities & Exchange Commission of Pakistan to broaden governance, transparency, and donor accountability.',
                'key_achievement' => 'Awarded formal non-profit corporate status with an independent board.',
            ],
            (object) [
                'id' => 5,
                'year' => 'Today',
                'year_badge' => 'Today',
                'title' => 'State-of-the-Art Rehabilitation Centre & Inclusive High School',
                'summary' => 'Serving over 750+ children daily with specialized facilities.',
                'body' => 'Now operating a complete inclusive secondary school affiliated with AKU-EB alongside a premier State-of-the-Art Rehabilitation & Clinical Therapy Centre offering assistive diagnostics and therapies.',
                'key_achievement' => 'Over 25 years of recognized regional impact and community leadership.',
            ],
        ]);
    }

    if (!isset($pillars) || $pillars->isEmpty()) {
        $pillars = collect([
            (object) [
                'type' => 'vision',
                'title' => 'Vision',
                'description' => 'A society where every child and person with a disability can reach their full potential through inclusive education and empowerment.',
                'badge' => 'Equal Opportunity for All',
                'icon' => 'heroicon-o-eye',
                'color' => '#EF7F2E',
                'items' => null,
            ],
            (object) [
                'type' => 'mission',
                'title' => 'Mission',
                'description' => 'To provide quality education and rehabilitation services that integrate inclusivity, compassion, and excellence at every level.',
                'badge' => 'Compassion & Excellence',
                'icon' => 'heroicon-o-shield-check',
                'color' => '#2AAC59',
                'items' => null,
            ],
            (object) [
                'type' => 'core_values',
                'title' => 'Core Values',
                'description' => 'Our core values underpin all pedagogical frameworks, therapeutic methods, and organizational relationships.',
                'badge' => 'Unwavering Ethical Principles',
                'icon' => 'heroicon-o-heart',
                'color' => '#EF7F2E',
                'items' => [
                    'Respect & Dignity',
                    'Neurodiversity & Inclusion',
                    'Innovation in Pedagogy',
                    'Integrity & Transparency',
                    'Collaborative Community',
                ],
            ],
        ]);
    }

    if (!isset($accreditations) || $accreditations->isEmpty()) {
        $accreditations = collect([
            (object) [
                'title' => 'Registered with Securities & Exchange Commission of Pakistan (SECP)',
                'acronym' => 'SECP',
                'badge' => 'Section 42 Non-Profit',
                'description' => 'Formally registered under Section 42 of the Companies Act, 2017 as a licensed non-profit company with regular external audits and annual filings.',
                'logo_url' => asset('images/about/accreditation-secp.png'),
                'website_url' => 'https://www.secp.gov.pk',
            ],
            (object) [
                'title' => 'Certified by Pakistan Centre for Philanthropy (PCP)',
                'acronym' => 'PCP',
                'badge' => 'PCP Governance Certified',
                'description' => 'Certified for fulfilling rigorous national standards in organizational governance, financial management, and program delivery credibility.',
                'logo_url' => asset('images/about/accreditation-pcp.png'),
                'website_url' => 'https://www.pcp.org.pk',
            ],
            (object) [
                'title' => 'Certification with Economic Affairs Division (EAD)',
                'acronym' => 'EAD',
                'badge' => 'EAD Bilateral Clearance',
                'description' => 'Authorized by the Government of Pakistan Economic Affairs Division to receive bilateral assistance, international grants, and CSR partnerships.',
                'logo_url' => asset('images/about/accreditation-ead.png'),
                'website_url' => 'https://www.ead.gov.pk',
            ],
            (object) [
                'title' => 'Affiliated with Pakistan Montessori Association (PMA)',
                'acronym' => 'PMA',
                'badge' => 'PMA Montessori Standards',
                'description' => 'Recognized by PMA Karachi to ensure adherence to certified Maria Montessori pedagogy, continuous educator development, and early years excellence.',
                'logo_url' => asset('images/about/accreditation-pma.png'),
                'website_url' => 'https://www.pakistanmontessori.org',
            ],
            (object) [
                'title' => 'Certified with Provincial Forum for Inclusive Education (GB)',
                'acronym' => 'PFIE',
                'badge' => 'Inclusive Education Advocacy',
                'description' => 'Core contributing partner to Gilgit-Baltistan provincial policy frameworks advocating inclusive classrooms and disability rights.',
                'logo_url' => asset('images/about/accreditation-pfie.png'),
                'website_url' => null,
            ],
            (object) [
                'title' => 'Affiliated with Aga Khan University Education Board (AKU-EB)',
                'acronym' => 'AKU-EB',
                'badge' => 'AKU-EB Academic Rigor',
                'description' => 'Partnered with AKU-EB for secondary examination standards, conceptual student assessments, teacher capacity building, and academic accreditation.',
                'logo_url' => asset('images/about/accreditation-aku-eb.png'),
                'website_url' => 'https://examinationboard.aku.edu',
            ],
        ]);
    }

    if (!isset($cta) || !$cta) {
        $cta = (object) [
            'badge_text' => 'Make A Difference',
            'heading' => 'Transforming Lives Through Education',
            'description' => "Your support can transform a child's future. Whether through donations, volunteering, or partnerships, every contribution creates lasting impact.",
            'primary_button_text' => 'Learn more',
            'primary_button_url' => '/#involved',
            'secondary_button_text' => 'Contact Us',
            'secondary_button_url' => '/#contact',
            'background_classes' => 'bg-gradient-to-r from-[#EF7F2E] via-[#E26F1E] to-[#2AAC59]',
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - Shaping the Future of Young Minds - Mehnaz Fatima Foundation</title>
    <meta name="description" content="Discover Mehnaz Fatima Foundation (MFF), a non-profit organization in Gilgit-Baltistan dedicated to inclusive education, early childhood development, and specialized rehabilitation therapies since 1998.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-[#EF7F2E] selection:text-white bg-white dark:bg-slate-950">
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Hero & Breadcrumb Banner -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-6 sm:py-8 lg:py-10 border-b border-slate-800">
            <!-- Background Photo (clearly visible with natural colors) -->
            <img
                src="{{ $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png') }}"
                alt="{{ $siteSettings?->about_hero_title ?: 'About Mehnaz Fatima Foundation' }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/50 to-slate-950/35 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-25"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs (Home: #fff, Current: MFF-Orange #EF7F2E, Small Heading) -->
                <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-300/80 mb-2.5 font-medium" aria-label="Breadcrumb">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-slate-200 transition-colors !no-underline">
                        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="text-white">Home</span>
                    </a>
                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="text-[#EF7F2E] font-semibold">{{ $siteSettings?->about_hero_breadcrumb_label ?: 'Introduction' }}</span>
                </nav>

                <!-- Page Headline -->
                <div class="max-w-3xl">
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white tracking-tight leading-tight drop-shadow-sm">
                        {{ $siteSettings?->about_hero_title ?: 'Shaping the Future of Young Minds' }}
                    </h2>
                    <p class="mt-1.5 text-xs sm:text-sm text-slate-200/95 leading-relaxed max-w-2xl drop-shadow-xs">
                        {{ $siteSettings?->about_hero_subtitle ?: 'Nurturing inclusive education, therapeutic rehabilitation, and empowering children of all abilities in Gilgit-Baltistan since 1998.' }}
                    </p>
                </div>
            </div>
        </section>

        <!-- SECTION 1: INTRODUCTION -->
        @if ($siteSettings?->about_intro_is_active ?? true)
            <section id="introduction" class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <!-- Text Content (7 cols) -->
                        <div class="lg:col-span-7 space-y-6">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/70 text-[#EF7F2E] dark:bg-orange-950/40 dark:text-orange-400 mb-3">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    <span>{{ $siteSettings?->about_intro_kicker ?: 'INTRODUCTION' }}</span>
                                </span>
                                <h3 class="text-2xl sm:text-3xl lg:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                                    {{ $siteSettings?->about_intro_title ?: 'About Mehnaz Fatima Foundation (MFF)' }}
                                </h3>
                            </div>

                            <div class="space-y-4 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                                <p>
                                    {!! nl2br(e($siteSettings?->about_intro_paragraph_1 ?: 'Mehnaz Fatima Foundation (MFF) is a not-for-profit organization dedicated to inclusive education, rehabilitation of persons with disabilities (PWDs), food security, emergency relief, and human resource development in Gilgit-Baltistan, Pakistan.')) !!}
                                </p>
                                <p>
                                    {!! nl2br(e($siteSettings?->about_intro_paragraph_2 ?: 'Since 1998, MFF has worked tirelessly to create opportunities for every child — especially those with special needs — to learn, grow, and thrive side-by-side in an inclusive, dignified environment.')) !!}
                                </p>
                            </div>

                            <!-- 3 Stat Badges / Callouts -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 pt-2">
                                <!-- Stat 1 -->
                                <div class="p-4 rounded-2xl bg-orange-50/70 dark:bg-slate-900 border border-orange-100 dark:border-slate-800 transition hover:border-[#EF7F2E]/40 flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-slate-900 dark:text-white">{{ $siteSettings?->about_intro_badge_1_value ?: 'Over 25 years' }}</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $siteSettings?->about_intro_badge_1_label ?: 'of continuous impact' }}</span>
                                    </div>
                                </div>

                                <!-- Stat 2 -->
                                <div class="p-4 rounded-2xl bg-emerald-50/70 dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 transition hover:border-[#2AAC59]/40 flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#2AAC59]/10 text-[#2AAC59] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-slate-900 dark:text-white">{{ $siteSettings?->about_intro_badge_2_value ?: '750+ Educated' }}</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $siteSettings?->about_intro_badge_2_label ?: 'students empowered' }}</span>
                                    </div>
                                </div>

                                <!-- Stat 3 -->
                                <div class="p-4 rounded-2xl bg-orange-50/70 dark:bg-slate-900 border border-orange-100 dark:border-slate-800 transition hover:border-[#EF7F2E]/40 flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                    </svg>
                                    </div>
                                    <div>
                                        <span class="block text-xs font-bold text-slate-900 dark:text-white">{{ $siteSettings?->about_intro_badge_3_value ?: 'State-of-the-Art' }}</span>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $siteSettings?->about_intro_badge_3_label ?: 'Rehabilitation Centre' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Framed Photo (5 cols) -->
                        <div class="lg:col-span-5 relative">
                            <div class="relative mx-auto max-w-md lg:max-w-none">
                                <!-- Warm Decorative Backing Card -->
                                <div class="absolute -inset-2 sm:-inset-3 bg-gradient-to-tr from-[#EF7F2E]/20 via-[#2AAC59]/15 to-transparent rounded-3xl blur-sm -z-10"></div>

                                <!-- Main Image -->
                                <div class="overflow-hidden rounded-2xl border-4 border-white dark:border-slate-800 shadow-xl bg-slate-100 dark:bg-slate-900 ring-1 ring-slate-900/10">
                                    <img
                                        src="{{ $siteSettings?->about_intro_image_url ?? asset('images/about/about-intro-classroom.png') }}"
                                        alt="Mehnaz Fatima Foundation Inclusive Classroom"
                                        class="w-full h-auto object-cover transform hover:scale-[1.02] transition-transform duration-500"
                                    >
                                </div>

                                <!-- Decorative Floating Badge -->
                                @if ($siteSettings?->about_intro_image_badge)
                                    <div class="absolute -bottom-4 -left-3 sm:-left-4 bg-white dark:bg-slate-900 rounded-xl px-4 py-2.5 shadow-lg border border-slate-200/80 dark:border-slate-800 flex items-center gap-2.5">
                                        <div class="w-3 h-3 rounded-full bg-[#2AAC59] animate-pulse"></div>
                                        <span class="text-xs font-bold text-slate-800 dark:text-slate-200">{{ $siteSettings->about_intro_image_badge }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- SECTION 2: OUR STORY / JOURNEY -->
        @if ($siteSettings?->about_story_is_active ?? true)
            <section id="story" class="py-12 sm:py-16 lg:py-20 bg-slate-50 dark:bg-slate-900/50 transition-colors border-t border-slate-200/70 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <!-- Left Framed Image (5 cols) -->
                        <div class="lg:col-span-5 order-2 lg:order-1 relative">
                            <div class="relative mx-auto max-w-md lg:max-w-none">
                                <div class="absolute -inset-2 sm:-inset-3 bg-gradient-to-br from-[#2AAC59]/20 via-[#EF7F2E]/15 to-transparent rounded-3xl blur-sm -z-10"></div>
                                <div class="overflow-hidden rounded-2xl border-4 border-white dark:border-slate-800 shadow-xl bg-slate-100 dark:bg-slate-900 ring-1 ring-slate-900/10">
                                    <img
                                        src="{{ $siteSettings?->about_story_image_url ?? asset('images/about/about-story-history.png') }}"
                                        alt="Mehnaz Fatima Foundation Founding Journey"
                                        class="w-full h-auto object-cover transform hover:scale-[1.02] transition-transform duration-500"
                                    >
                                </div>
                                @if ($siteSettings?->about_story_image_badge)
                                    <div class="absolute -bottom-4 -right-3 sm:-right-4 bg-white dark:bg-slate-900 rounded-xl px-4 py-2.5 shadow-lg border border-slate-200/80 dark:border-slate-800 flex items-center gap-2">
                                        <span class="text-xs font-bold text-[#EF7F2E]">Est. 1998</span>
                                        <span class="text-slate-300 dark:text-slate-700">•</span>
                                        <span class="text-xs font-medium text-slate-600 dark:text-slate-400">{{ $siteSettings->about_story_image_badge }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Right Milestones List (7 cols) -->
                        <div class="lg:col-span-7 order-1 lg:order-2 space-y-6">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/70 text-[#EF7F2E] dark:bg-orange-950/40 dark:text-orange-400 mb-3">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    <span>{{ $siteSettings?->about_story_kicker ?: 'OUR STORY / JOURNEY' }}</span>
                                </span>
                                <h3 class="text-2xl sm:text-3xl lg:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                                    {{ $siteSettings?->about_story_title ?: 'From a Small Montessori to a Regional Movement' }}
                                </h3>
                            </div>

                            @php
                                $storyMilestones = $siteSettings?->about_story_milestones;
                                if (empty($storyMilestones) || !is_array($storyMilestones)) {
                                    $storyMilestones = [
                                        ['era' => '1998', 'bold_text' => 'Founded as Mehnaz Fatima Educational & Welfare Organization (MFEWO)', 'description' => '— launched the first Montessori-based Early Childhood Development (ECD) program in Gilgit.', 'color' => 'orange'],
                                        ['era' => '2000s', 'bold_text' => 'Expanded from 9 to over 750 students;', 'description' => 'established teacher training partnerships with the Pakistan Montessori Association (Karachi) and International School of Islamabad (ISOI).', 'color' => 'green'],
                                        ['era' => '2010–17', 'bold_text' => 'Introduced community-based support and specialized education', 'description' => 'for persons with special needs, making therapy an integral part of everyday learning.', 'color' => 'orange'],
                                        ['era' => '2017', 'bold_text' => 'Transformed into Mehnaz Fatima Foundation (MFF)', 'description' => '— registered under Section 42 with SECP to broaden its mission, governance, and institutional accountability.', 'color' => 'green'],
                                        ['era' => 'Today', 'bold_text' => 'Operating an inclusive high school,', 'description' => 'a "State of the Art" Rehabilitation Centre, and comprehensive community rehabilitation programs across Gilgit-Baltistan.', 'color' => 'orange'],
                                    ];
                                }
                            @endphp

                            <!-- Timeline Milestones -->
                            <div class="space-y-4">
                                @foreach ($storyMilestones as $m)
                                    @php
                                        $isGreen = (($m['color'] ?? 'orange') === 'green');
                                        $badgeColorClass = $isGreen ? 'bg-emerald-100 text-[#2AAC59] dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-300';
                                        $borderHover = $isGreen ? 'hover:border-[#2AAC59]/40' : 'hover:border-[#EF7F2E]/40';
                                    @endphp
                                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800 shadow-xs {{ $borderHover }} transition">
                                        <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-black {{ $badgeColorClass }}">
                                            {{ $m['era'] ?? '' }}
                                        </span>
                                        <div class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                            <strong class="text-slate-900 dark:text-white font-semibold">{{ $m['bold_text'] ?? '' }}</strong>
                                            <span>{{ $m['description'] ?? '' }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- SECTION 3: VISION, MISSION & CORE VALUES (Dynamic from Backend) -->
        @if ($siteSettings?->about_values_is_active ?? true)
            <section id="values" class="py-12 sm:py-16 lg:py-20 bg-[#FDF6EB] dark:bg-slate-950 transition-colors border-t border-amber-100/80 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $siteSettings?->about_values_kicker ?: 'Vision, Mission & Core Value' }}</span>
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                            {{ $siteSettings?->about_values_title ?: 'Guiding Principles Behind Every Smile' }}
                        </h2>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            {{ $siteSettings?->about_values_subtitle ?: 'Rooted in dignity, compassion, and excellence, our pillars ensure that every child reaches their highest potential.' }}
                        </p>
                    </div>

                    <!-- Dynamic Pillars Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($pillars as $pillar)
                            @php
                                $isGreen = ($pillar->type === 'mission' || ($pillar->color ?? null) === '#2AAC59');
                                $iconBgClass = $isGreen ? 'bg-[#2AAC59]/10 text-[#2AAC59]' : 'bg-[#EF7F2E]/10 text-[#EF7F2E]';
                                $tagClass = $isGreen ? 'text-[#2AAC59]' : 'text-[#EF7F2E]';
                            @endphp
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 sm:p-8 shadow-sm border border-amber-100/90 dark:border-slate-800 flex flex-col justify-between hover:shadow-md transition">
                                <div>
                                    <div class="w-12 h-12 rounded-xl {{ $iconBgClass }} flex items-center justify-center mb-5">
                                        @if ($pillar->icon === 'heroicon-o-eye' || $pillar->type === 'vision')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        @elseif ($pillar->icon === 'heroicon-o-shield-check' || $pillar->type === 'mission')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                        @elseif ($pillar->icon === 'heroicon-o-heart' || $pillar->type === 'core_values')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                            </svg>
                                        @endif
                                    </div>

                                    <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white mb-3">
                                        {{ $pillar->title }}
                                    </h3>

                                    @if ($pillar->description)
                                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed mb-4">
                                            {{ $pillar->description }}
                                        </p>
                                    @endif

                                    @if (!empty($pillar->items) && is_array($pillar->items))
                                        <ul class="space-y-2 text-xs sm:text-sm text-slate-600 dark:text-slate-300 font-medium">
                                            @foreach ($pillar->items as $idx => $item)
                                                <li class="flex items-center gap-2">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $idx % 2 === 0 ? 'bg-[#EF7F2E]' : 'bg-[#2AAC59]' }}"></span>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                @if ($pillar->badge)
                                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center gap-1.5 text-xs font-semibold {{ $tagClass }}">
                                        <span>{{ $pillar->badge }}</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- SECTION 4: OUR HISTORY (Dynamic Interactive Milestone Timeline from Backend) -->
        @if ($siteSettings?->about_history_is_active ?? true)
            @php
                $milestonesData = $milestones->mapWithKeys(function ($m) {
                    return [
                        $m->id => [
                            'id' => $m->id,
                            'year' => $m->year,
                            'yearBadge' => $m->year_badge ?: $m->year,
                            'title' => $m->title,
                            'summary' => $m->summary,
                            'body' => $m->body,
                            'keyAchievement' => $m->key_achievement,
                        ]
                    ];
                });
                $milestoneKeys = $milestones->pluck('id')->values()->all();
                $firstMilestoneId = $milestones->first()?->id ?? 1;
            @endphp

            <section id="history" class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-900 transition-colors border-t border-slate-200/70 dark:border-slate-800">
                <div
                    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
                    x-data="{
                        activeYear: {{ $firstMilestoneId }},
                        activeId: {{ $firstMilestoneId }},
                        keys: {{ json_encode($milestoneKeys) }},
                        milestones: {{ json_encode($milestonesData) }},
                        next() {
                            const idx = this.keys.indexOf(this.activeId);
                            if (idx < this.keys.length - 1) {
                                this.activeId = this.keys[idx + 1];
                                this.activeYear = this.activeId;
                            }
                        },
                        prev() {
                            const idx = this.keys.indexOf(this.activeId);
                            if (idx > 0) {
                                this.activeId = this.keys[idx - 1];
                                this.activeYear = this.activeId;
                            }
                        }
                    }"
                >
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $siteSettings?->about_history_kicker ?: 'OUR HISTORY' }}</span>
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                            {{ $siteSettings?->about_history_title ?: "Here's our story" }}
                        </h2>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            {{ $siteSettings?->about_history_subtitle ?: 'Explore key milestones that shaped Mehnaz Fatima Foundation from its humble beginnings in 1998 to a premier regional institution.' }}
                        </p>
                    </div>

                    @if ($milestones->isNotEmpty())
                        <!-- Interactive Horizontal Stepper Nav -->
                        <div class="max-w-4xl mx-auto mb-8 sm:mb-10">
                            <div class="relative flex items-center justify-between">
                                <!-- Horizontal Connecting Line -->
                                <div class="absolute top-1/2 left-4 right-4 -translate-y-1/2 h-1 bg-slate-200 dark:bg-slate-800 -z-0"></div>

                                <!-- Stepper Buttons -->
                                @foreach ($milestones as $m)
                                    <button
                                        type="button"
                                        @click="activeId = {{ $m->id }}; activeYear = {{ $m->id }};"
                                        :class="activeId === {{ $m->id }} ? 'bg-[#EF7F2E] text-white ring-4 ring-[#EF7F2E]/30 scale-110 shadow-md' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-300 dark:border-slate-700 hover:border-[#EF7F2E]'"
                                        class="relative z-10 px-3.5 sm:px-5 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer focus:outline-none"
                                    >
                                        <span>{{ $m->year }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Milestone Story Display Box -->
                        <div class="max-w-4xl mx-auto">
                            <div class="bg-[#FDF6EB] dark:bg-slate-950 rounded-3xl p-6 sm:p-10 border border-amber-200/70 dark:border-slate-800 shadow-sm relative overflow-hidden transition-all duration-300">
                                <!-- Decorative Watermark Year -->
                                <div
                                    class="absolute -right-4 -bottom-6 text-7xl sm:text-9xl font-black text-amber-200/30 dark:text-slate-800/40 select-none pointer-events-none"
                                    x-text="milestones[activeId]?.year ?? ''"
                                ></div>

                                <div class="relative z-10 space-y-4">
                                    <!-- Milestone Year Badge -->
                                    <div class="flex items-center justify-between">
                                        <span
                                            class="inline-block px-3 py-1 rounded-lg text-xs font-black bg-[#EF7F2E] text-white tracking-wide"
                                            x-text="milestones[activeId]?.yearBadge ?? ''"
                                        ></span>

                                        <!-- Stepper Arrow Controls -->
                                        <div class="flex items-center gap-2">
                                            <button
                                                type="button"
                                                @click="prev()"
                                                :disabled="keys.indexOf(activeId) === 0"
                                                :class="keys.indexOf(activeId) === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-amber-200/60 dark:hover:bg-slate-800 cursor-pointer'"
                                                class="w-8 h-8 rounded-full border border-amber-300/80 dark:border-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 transition"
                                                aria-label="Previous milestone"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                                </svg>
                                            </button>
                                            <button
                                                type="button"
                                                @click="next()"
                                                :disabled="keys.indexOf(activeId) === keys.length - 1"
                                                :class="keys.indexOf(activeId) === keys.length - 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-amber-200/60 dark:hover:bg-slate-800 cursor-pointer'"
                                                class="w-8 h-8 rounded-full border border-amber-300/80 dark:border-slate-700 flex items-center justify-center text-slate-700 dark:text-slate-200 transition"
                                                aria-label="Next milestone"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Milestone Title -->
                                    <h3
                                        class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight"
                                        x-text="milestones[activeId]?.title ?? ''"
                                    ></h3>

                                    <!-- Milestone Summary Highlight -->
                                    <template x-if="milestones[activeId]?.summary">
                                        <p
                                            class="text-xs sm:text-sm font-semibold text-[#EF7F2E] dark:text-orange-400"
                                            x-text="milestones[activeId]?.summary"
                                        ></p>
                                    </template>

                                    <!-- Milestone Body -->
                                    <p
                                        class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed"
                                        x-text="milestones[activeId]?.body ?? ''"
                                    ></p>

                                    <!-- Milestone Achievement Callout -->
                                    <template x-if="milestones[activeId]?.keyAchievement">
                                        <div class="pt-3 border-t border-amber-200/60 dark:border-slate-800 flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-300">
                                            <svg class="w-4 h-4 text-[#2AAC59] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span x-text="milestones[activeId]?.keyAchievement"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- SECTION 5: OUR ACHIEVEMENTS & ACCREDITATIONS (Dynamic from Backend) -->
        @if ($siteSettings?->about_accreditations_is_active ?? true)
            <section id="accreditations" class="py-12 sm:py-16 lg:py-20 bg-[#FDF6EB] dark:bg-slate-950 transition-colors border-t border-amber-100/80 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $siteSettings?->about_accreditations_kicker ?: 'OUR ACHIEVEMENTS & ACCREDITATIONS' }}</span>
                        </span>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                            {{ $siteSettings?->about_accreditations_title ?: 'Our Achievements & Accreditations' }}
                        </h2>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            {{ $siteSettings?->about_accreditations_subtitle ?: 'Mehnaz Fatima Foundation is rigorously accredited and endorsed by provincial, national, and international governance bodies.' }}
                        </p>
                    </div>

                    <!-- 6 Accreditation Cards (Dynamic from Database) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($accreditations as $acc)
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 shadow-sm border border-amber-100/90 dark:border-slate-800 hover:shadow-md hover:border-[#EF7F2E]/40 transition flex flex-col justify-between">
                                <div>
                                    <div class="h-16 w-auto flex items-center justify-start mb-4">
                                        @if (!empty($acc->logo_url))
                                            <img
                                                src="{{ $acc->logo_url }}"
                                                alt="{{ $acc->title }}"
                                                class="max-h-14 max-w-[150px] object-contain"
                                            >
                                        @else
                                            <div class="w-12 h-12 rounded-xl bg-orange-100 text-[#EF7F2E] flex items-center justify-center font-black text-sm">
                                                {{ $acc->acronym ?? 'MFF' }}
                                            </div>
                                        @endif
                                    </div>
                                    <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                                        {{ $acc->title }}
                                    </h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                        {{ $acc->description }}
                                    </p>
                                </div>
                                @if (!empty($acc->badge))
                                    <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-1.5 text-[11px] font-semibold text-[#EF7F2E]">
                                        <span>{{ $acc->badge }}</span>
                                        @if (!empty($acc->website_url))
                                            <a href="{{ $acc->website_url }}" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-[#EF7F2E] transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- View Dedicated Page Button -->
                    <div class="mt-10 sm:mt-12 text-center">
                        <a
                            href="{{ route('accreditations.index') }}"
                            class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-lg hover:shadow-orange-500/30 hover:-translate-y-0.5 transition-all !no-underline group cursor-pointer"
                        >
                            <span>Explore Accreditations &amp; Achievements</span>
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </section>
        @endif

        <!-- SECTION: ANNUAL REPORTS / GOVERNANCE -->
        <x-annual-reports-table id="reports" />

        <!-- SECTION 6: CALL TO ACTION (CTA BANNER - Fully Dynamic with Target Pages Option) -->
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
