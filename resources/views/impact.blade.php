@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->impact_hero_bg_image_url ?? asset('images/bredcrum.jpg');

    // Default Stats matching the design
    $defaultStats = collect([
        (object) [
            'value' => '500+',
            'title' => 'Student enrolled',
            'description' => 'Children receiving quality education',
            'theme' => 'blue',
            'color' => '#3B82F6',
            'bg_class' => 'bg-blue-50/70 dark:bg-slate-900 border-blue-100 dark:border-slate-800',
            'icon_bg' => 'bg-blue-100 text-blue-600 dark:bg-blue-950/70 dark:text-blue-400',
            'text_color' => 'text-blue-600 dark:text-blue-400',
            'icon' => 'user-group',
        ],
        (object) [
            'value' => '500+',
            'title' => 'Scholarships awarded',
            'description' => 'Children receiving quality education',
            'theme' => 'pink',
            'color' => '#EC4899',
            'bg_class' => 'bg-pink-50/70 dark:bg-slate-900 border-pink-100 dark:border-slate-800',
            'icon_bg' => 'bg-pink-100 text-pink-600 dark:bg-pink-950/70 dark:text-pink-400',
            'text_color' => 'text-pink-600 dark:text-pink-400',
            'icon' => 'academic-cap',
        ],
        (object) [
            'value' => '50+',
            'title' => 'Teachers Trained',
            'description' => 'Inclusive education support',
            'theme' => 'orange',
            'color' => '#EF7F2E',
            'bg_class' => 'bg-orange-50/70 dark:bg-slate-900 border-orange-100 dark:border-slate-800',
            'icon_bg' => 'bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/70 dark:text-orange-400',
            'text_color' => 'text-[#EF7F2E] dark:text-orange-400',
            'icon' => 'user',
        ],
        (object) [
            'value' => '250+',
            'title' => 'community Programs',
            'description' => 'Successfully completed Programs',
            'theme' => 'amber',
            'color' => '#F59E0B',
            'bg_class' => 'bg-amber-50/70 dark:bg-slate-900 border-amber-100 dark:border-slate-800',
            'icon_bg' => 'bg-amber-100 text-amber-600 dark:bg-amber-950/70 dark:text-amber-400',
            'text_color' => 'text-amber-500 dark:text-amber-400',
            'icon' => 'sparkles',
        ],
        (object) [
            'value' => '50+',
            'title' => 'Academic Achievements',
            'description' => 'Inclusive education support',
            'theme' => 'green',
            'color' => '#2AAC59',
            'bg_class' => 'bg-emerald-50/70 dark:bg-slate-900 border-emerald-100 dark:border-slate-800',
            'icon_bg' => 'bg-emerald-100 text-[#2AAC59] dark:bg-emerald-950/70 dark:text-emerald-400',
            'text_color' => 'text-[#2AAC59] dark:text-emerald-400',
            'icon' => 'check-badge',
        ],
    ]);

    // Default Success Story matching design
    if (!isset($successStories) || $successStories->isEmpty()) {
        $successStories = collect([
            (object) [
                'name' => 'Shehzada shadab Ali',
                'title' => 'Success Stories',
                'description' => 'Shehzada Shadab Ali, a beacon of academic excellence and leadership, passed SSC-II with an outstanding 94%, marking the beginning of a promising future filled with opportunities and achievements.',
                'image_url' => asset('images/about/about-story-history.png'),
                'accent_color' => '#F59E0B',
            ],
        ]);
    }

    // Default Testimonials matching design
    if (!isset($testimonials) || $testimonials->isEmpty()) {
        $testimonials = collect([
            (object) [
                'name' => 'Mrs. Sara Khan',
                'role' => 'Parent of Grade 5 Student',
                'content' => 'Mehnaz Fatima School has transformed my child’s learning experience. The teachers truly understand each student’s strengths and challenges, and they go the extra mile to support them. I’ve seen my daughter grow more confident, responsible, and motivated every day.',
                'rating' => 5,
                'is_featured' => true,
                'avatar_url' => 'https://ui-avatars.com/api/?name=Sara+Khan&background=EF7F2E&color=ffffff&bold=true',
            ],
            (object) [
                'name' => 'Mr. Ahmed Ali',
                'role' => 'Parent of Grade 7 Student',
                'content' => 'The inclusive environment at Mehnaz Fatima School has not only helped my son academically but has also made him feel valued and accepted. The extracurricular activities available have sparked his passion for learning outside of the classroom.',
                'rating' => 5,
                'is_featured' => false,
                'avatar_url' => 'https://ui-avatars.com/api/?name=Ahmed+Ali&background=2AAC59&color=ffffff&bold=true',
            ],
            (object) [
                'name' => 'Mrs. Aisha Rahman',
                'role' => 'Parent of Grade 3 Student',
                'content' => 'As a parent, I am impressed with the school’s dedication to fostering creativity and critical thinking. My child loves going to school and is thriving in such a nurturing atmosphere. I couldn’t ask for a better learning environment.',
                'rating' => 5,
                'is_featured' => false,
                'avatar_url' => 'https://ui-avatars.com/api/?name=Aisha+Rahman&background=F59E0B&color=ffffff&bold=true',
            ],
            (object) [
                'name' => 'Ali Raza',
                'role' => 'Alumnus & Software Engineer',
                'content' => 'The inclusive and compassionate foundation I received at Mehnaz Fatima gave me the confidence to pursue higher education and build a career in technology. I am forever grateful for the dedicated educators who believed in me.',
                'rating' => 5,
                'is_featured' => false,
                'avatar_url' => 'https://ui-avatars.com/api/?name=Ali+Raza&background=3B82F6&color=ffffff&bold=true',
            ],
            (object) [
                'name' => 'Dr. Farhana Begum',
                'role' => 'Community Partner & Pediatric Specialist',
                'content' => 'The therapy and rehabilitation facilities at MFF are regional benchmarks. The individualized attention given to children with neurodevelopmental needs creates measurable, life-changing progress.',
                'rating' => 5,
                'is_featured' => false,
                'avatar_url' => 'https://ui-avatars.com/api/?name=Farhana+Begum&background=EC4899&color=ffffff&bold=true',
            ],
            (object) [
                'name' => 'Mr. Tariq Mehmood',
                'role' => 'Parent of Inclusive Learning Student',
                'content' => 'Seeing my child flourish alongside peers of diverse abilities has been an extraordinary blessing. The empathy and professionalism of the MFF therapists and faculty are truly unmatched in Gilgit-Baltistan.',
                'rating' => 5,
                'is_featured' => false,
                'avatar_url' => 'https://ui-avatars.com/api/?name=Tariq+Mehmood&background=10B981&color=ffffff&bold=true',
            ],
        ]);
    }

    // Default News & Events matching design
    if (!isset($latestUpdates) || $latestUpdates->isEmpty()) {
        $latestUpdates = collect([
            (object) [
                'title' => 'Mehnaz Fatima School Awarded for Excellence',
                'excerpt' => 'The Mehnaz Fatima School receives accolades for its innovative approach to education and commitment to student success.',
                'image_url' => asset('images/about/about-intro-classroom.png'),
                'slug' => 'mehnaz-fatima-school-awarded-for-excellence',
            ],
            (object) [
                'title' => 'Product Achievement Alert',
                'excerpt' => 'We are delighted to share that Ayima Ikram, a student of Mehnaz Fatima Foundation, has secured a provisional group-wise position in SSC Computer Science.',
                'image_url' => asset('images/hero-community.jpg'),
                'slug' => 'product-achievement-alert',
            ],
            (object) [
                'title' => 'At Mehnaz Fatima Foundation, a Special Guidance Session',
                'excerpt' => 'A special guidance session was organized for senior students focusing on self-care, emotional well-being, and behavioral transitions.',
                'image_url' => asset('images/about/about-story-history.png'),
                'slug' => 'at-mehnaz-fatima-foundation-a-special-session',
            ],
            (object) [
                'title' => 'Ms. Jennifer Shield, Inclusive Education Training Workshop',
                'excerpt' => 'Ms. Jennifer Shield, an Inclusive Education expert from Canada, conducted an intensive 3-day training workshop for academic and clinical therapy staff.',
                'image_url' => asset('images/about/about-intro-classroom.png'),
                'slug' => 'ms-jennifer-shield-an-inclusive-education-expert',
            ],
            (object) [
                'title' => 'Annual Inclusive Sports Gala & Athletics Day',
                'excerpt' => 'Students across all grade levels and specialized abilities participated in track events, relay races, and sensory motor games with immense spirit.',
                'image_url' => asset('images/hero-community.jpg'),
                'slug' => 'annual-inclusive-sports-gala-athletics-day',
            ],
            (object) [
                'title' => 'Community Clean Water & Inclusive Health Drive',
                'excerpt' => 'MFF partnered with local healthcare volunteers to provide clean water distribution and specialized pediatric health screenings in rural Gilgit communities.',
                'image_url' => asset('images/about/about-story-history.png'),
                'slug' => 'community-clean-water-inclusive-health-drive',
            ],
        ]);
    }

    // Default Achievements & Awards matching design
    if (!isset($achievements) || $achievements->isEmpty()) {
        $achievements = collect([
            (object) [
                'title' => 'YES Youth Exchange & Study Program in USA',
                'description' => 'Students selected for international cultural and academic exchange programs.',
                'image_url' => asset('images/about/about-story-history.png'),
                'category' => 'Exchange Program',
                'date' => null,
                'formatted_date' => null,
            ],
            (object) [
                'title' => 'Provincial Inclusive Sports Championship',
                'description' => 'Athletes winning gold medals in regional special athletics.',
                'image_url' => asset('images/about/about-intro-classroom.png'),
                'category' => 'Sports',
                'date' => null,
                'formatted_date' => null,
            ],
            (object) [
                'title' => 'Best Special Education Model Award',
                'description' => 'Awarded for regional leadership in neurodiverse classroom inclusion.',
                'image_url' => asset('images/hero-community.jpg'),
                'category' => 'Award Ceremony',
                'date' => null,
                'formatted_date' => null,
            ],
        ]);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Our Impact — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $siteSettings?->impact_hero_subtitle ?? 'At Mehnaz Fatima School, our impact goes beyond classrooms. We take pride in the growth of our students, the achievements of our teachers, and the difference we make in our community.' }}">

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
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER WITH IMAGE ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $siteSettings?->school_name ?? 'Our Impact — Mehnaz Fatima Foundation' }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Impact</span>
                        </nav>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $siteSettings?->impact_hero_title ?: 'Our Impact' }}
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $siteSettings?->impact_hero_subtitle ?: 'At Mehnaz Fatima School, our impact goes beyond classrooms. We take pride in the growth of our students, the achievements of our teachers, and the difference we make in our community.' }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: IMPACT AT A GLANCE (STATS & INFOGRAPHICS) ================= -->
        <section class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Heading -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Impact at a Glance (Stats &amp; Infographics)
                    </h2>
                </div>

                <!-- 5 Stat Cards (Row 1: 3 cards, Row 2: 2 cards centered) -->
                <div class="space-y-4 sm:space-y-6 max-w-5xl mx-auto">
                    <!-- Top Row: 3 Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                        @foreach ($defaultStats->slice(0, 3) as $stat)
                            <div class="p-5 sm:p-6 rounded-2xl border {{ $stat->bg_class }} shadow-xs hover:shadow-md transition-shadow">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-xl {{ $stat->icon_bg }} flex items-center justify-center shrink-0">
                                        @if ($stat->icon === 'user-group')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        @elseif ($stat->icon === 'academic-cap')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                            </svg>
                                        @elseif ($stat->icon === 'user')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-2xl sm:text-3xl font-black {{ $stat->text_color }} tracking-tight">
                                            {{ $stat->value }}
                                        </div>
                                        <div class="font-bold text-slate-900 dark:text-white text-sm sm:text-base mt-0.5">
                                            {{ $stat->title }}
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-snug">
                                            {{ $stat->description }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Bottom Row: 2 Cards Centered -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 max-w-2xl mx-auto">
                        @foreach ($defaultStats->slice(3, 2) as $stat)
                            <div class="p-5 sm:p-6 rounded-2xl border {{ $stat->bg_class }} shadow-xs hover:shadow-md transition-shadow">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 rounded-xl {{ $stat->icon_bg }} flex items-center justify-center shrink-0">
                                        @if ($stat->icon === 'sparkles')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                            </svg>
                                        @elseif ($stat->icon === 'check-badge')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-2xl sm:text-3xl font-black {{ $stat->text_color }} tracking-tight">
                                            {{ $stat->value }}
                                        </div>
                                        <div class="font-bold text-slate-900 dark:text-white text-sm sm:text-base mt-0.5">
                                            {{ $stat->title }}
                                        </div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-snug">
                                            {{ $stat->description }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: SUCCESS STORIES ================= -->
        @if ($successStories && $successStories->isNotEmpty())
            <section class="py-12 sm:py-16 lg:py-20 bg-[#FAF7F2] dark:bg-slate-900/60 border-t border-slate-200/70 dark:border-slate-800">
                <div
                    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
                    x-data="{
                        activeIndex: 0,
                        total: {{ $successStories->count() }},
                        goTo(index) {
                            this.activeIndex = index;
                            $dispatch('success-story-slide-changed');
                        },
                        next() {
                            this.goTo((this.activeIndex + 1) % this.total);
                        },
                        prev() {
                            this.goTo((this.activeIndex - 1 + this.total) % this.total);
                        }
                    }"
                >
                    <div class="relative">
                        @foreach ($successStories as $index => $story)
                            <div
                                x-show="activeIndex === {{ $index }}"
                                @if ($index > 0) x-cloak @endif
                                x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                            >
                                <x-success-story-card :story="$story" />
                            </div>
                        @endforeach
                    </div>

                    <!-- Unified Story Controls (Arrows + Indicator Dots) -->
                    @if ($successStories->count() > 1)
                        <div class="flex items-center justify-center gap-4 mt-8 sm:mt-10">
                            <button
                                type="button"
                                @click="prev()"
                                class="w-10 h-10 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-[#EF7F2E] hover:border-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 transition-all flex items-center justify-center cursor-pointer shadow-xs focus:outline-hidden"
                                aria-label="Previous Success Story"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </button>

                            <div class="flex items-center justify-center gap-2">
                                @foreach ($successStories as $index => $story)
                                    <button
                                        type="button"
                                        @click="goTo({{ $index }})"
                                        :class="activeIndex === {{ $index }} ? 'w-7 bg-[#EF7F2E]' : 'w-2.5 bg-slate-300 dark:bg-slate-700 hover:bg-slate-400'"
                                        class="h-2.5 rounded-full transition-all duration-300 cursor-pointer focus:outline-hidden"
                                        aria-label="Go to story {{ $index + 1 }}"
                                    ></button>
                                @endforeach
                            </div>

                            <button
                                type="button"
                                @click="next()"
                                class="w-10 h-10 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-[#EF7F2E] hover:border-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 transition-all flex items-center justify-center cursor-pointer shadow-xs focus:outline-hidden"
                                aria-label="Next Success Story"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <!-- ================= SECTION 4: TESTIMONIALS SLIDER ================= -->
        @if ($testimonials && $testimonials->isNotEmpty())
            @php
                $testimonialChunks = $testimonials->chunk(3);
            @endphp
            <section
                class="relative py-14 sm:py-18 lg:py-22 bg-gradient-to-b from-[#FAF7F2] via-[#FAF7F2]/65 to-white dark:from-slate-900/60 dark:via-slate-950 dark:to-slate-950 border-t border-slate-200/70 dark:border-slate-800 overflow-hidden"
                x-data="{
                    activeSlide: 0,
                    totalSlides: {{ $testimonialChunks->count() }},
                    autoplayTimer: null,
                    modalActive: false,
                    init() {
                        this.startAutoplay();
                    },
                    startAutoplay() {
                        if (this.totalSlides <= 1 || this.modalActive) return;
                        this.stopAutoplay();
                        this.autoplayTimer = setInterval(() => {
                            this.next();
                        }, 6000);
                    },
                    stopAutoplay() {
                        if (this.autoplayTimer) {
                            clearInterval(this.autoplayTimer);
                            this.autoplayTimer = null;
                        }
                    },
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                    },
                    goTo(index) {
                        this.activeSlide = index;
                    }
                }"
                @mouseenter="stopAutoplay()"
                @mouseleave="startAutoplay()"
                @testimonial-modal-opened.window="modalActive = true; stopAutoplay()"
                @testimonial-modal-closed.window="modalActive = false; startAutoplay()"
            >
                <!-- Subtle Ambient Background Accent -->
                <div class="pointer-events-none absolute -top-24 right-1/4 w-72 h-72 rounded-full bg-[#EF7F2E]/8 blur-3xl dark:bg-[#EF7F2E]/10" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-24 left-1/4 w-72 h-72 rounded-full bg-[#2AAC59]/8 blur-3xl dark:bg-[#2AAC59]/10" aria-hidden="true"></div>

                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 dark:bg-orange-950/50 border border-[#EF7F2E]/20 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E] mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>Voices From Our Community</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-3">
                            Testimonials
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed mb-0">
                            Heartfelt reflections from parents, families, and partners experiencing our inclusive learning environment firsthand.
                        </p>
                    </div>

                    <!-- Testimonial Slider Container -->
                    <div class="relative max-w-6xl mx-auto">
                        <!-- Slides -->
                        <div class="relative">
                            @foreach ($testimonialChunks as $chunkIndex => $chunk)
                                <div
                                    x-show="activeSlide === {{ $chunkIndex }}"
                                    @if ($chunkIndex > 0) x-cloak @endif
                                    x-transition:enter="transition ease-out duration-400"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-7 items-stretch"
                                >
                                    @foreach ($chunk as $testimonial)
                                        <x-testimonial-card :testimonial="$testimonial" class="h-full" />
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <!-- Unified Slider Controls (Arrows + Pagination Dots) -->
                        @if ($testimonialChunks->count() > 1)
                            <div class="flex items-center justify-center gap-4 mt-9 sm:mt-11">
                                <button
                                    type="button"
                                    @click="prev()"
                                    class="w-10 h-10 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-[#EF7F2E] hover:border-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 transition-all flex items-center justify-center cursor-pointer shadow-xs focus:outline-hidden"
                                    aria-label="Previous Testimonials"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>

                                <div class="flex items-center justify-center gap-2">
                                    @foreach ($testimonialChunks as $chunkIndex => $chunk)
                                        <button
                                            type="button"
                                            @click="goTo({{ $chunkIndex }})"
                                            :class="activeSlide === {{ $chunkIndex }} ? 'w-7 bg-[#EF7F2E]' : 'w-2.5 bg-slate-300 dark:bg-slate-700 hover:bg-slate-400'"
                                            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer focus:outline-hidden"
                                            aria-label="Go to testimonials slide {{ $chunkIndex + 1 }}"
                                        ></button>
                                    @endforeach
                                </div>

                                <button
                                    type="button"
                                    @click="next()"
                                    class="w-10 h-10 rounded-full bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 hover:bg-[#EF7F2E] hover:border-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 transition-all flex items-center justify-center cursor-pointer shadow-xs focus:outline-hidden"
                                    aria-label="Next Testimonials"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= SECTION 5: ACHIEVEMENTS & AWARDS ================= -->
        <section class="border-t border-slate-200/70 dark:border-slate-800">
            <x-achievements-gallery :items="$achievements" />
        </section>

        <!-- ================= SECTION 6: NEWS & EVENTS SLIDER ================= -->
        @if ($latestUpdates && $latestUpdates->isNotEmpty())
            @php
                $updateChunks = $latestUpdates->chunk(3);
            @endphp
            <section
                class="py-12 sm:py-16 lg:py-20 bg-[#FAF7F2] dark:bg-slate-900/60 border-t border-slate-200/70 dark:border-slate-800"
                x-data="{
                    activeSlide: 0,
                    totalSlides: {{ $updateChunks->count() }},
                    autoplayTimer: null,
                    init() {
                        this.startAutoplay();
                    },
                    startAutoplay() {
                        if (this.totalSlides <= 1) return;
                        this.autoplayTimer = setInterval(() => {
                            this.next();
                        }, 6000);
                    },
                    stopAutoplay() {
                        if (this.autoplayTimer) clearInterval(this.autoplayTimer);
                    },
                    next() {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                    },
                    goTo(index) {
                        this.activeSlide = index;
                    }
                }"
                @mouseenter="stopAutoplay()"
                @mouseleave="startAutoplay()"
            >
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            News &amp; Events
                        </h2>
                    </div>

                    <!-- News Slider Canvas -->
                    <div class="relative max-w-6xl mx-auto">
                        <!-- Navigation Arrows (When multiple slides exist) -->
                        @if ($updateChunks->count() > 1)
                            <div class="hidden sm:flex items-center justify-between absolute -top-14 right-0 gap-2 z-10">
                                <button
                                    type="button"
                                    @click="prev()"
                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 transition-all flex items-center justify-center cursor-pointer shadow-xs border border-slate-200/80 dark:border-slate-700 focus:outline-hidden"
                                    aria-label="Previous News Slide"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button
                                    type="button"
                                    @click="next()"
                                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 transition-all flex items-center justify-center cursor-pointer shadow-xs border border-slate-200/80 dark:border-slate-700 focus:outline-hidden"
                                    aria-label="Next News Slide"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        @endif

                        <!-- Slides -->
                        <div class="relative">
                            @foreach ($updateChunks as $chunkIndex => $chunk)
                                <div
                                    x-show="activeSlide === {{ $chunkIndex }}"
                                    x-transition:enter="transition ease-out duration-400"
                                    x-transition:enter-start="opacity-0 translate-y-3"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch"
                                >
                                    @foreach ($chunk as $update)
                                        @php
                                            $updateUrl = filled($update->slug ?? null)
                                                ? route('updates.show', $update->slug)
                                                : (isset($update->id) ? url('/updates/' . $update->id) : url('/#updates'));
                                        @endphp
                                        <article class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between group">
                                            <div>
                                                <!-- Clickable Card Image Link -->
                                                <a href="{{ $updateUrl }}" class="block aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800 relative !no-underline group-hover:opacity-95 transition-opacity">
                                                    <img
                                                        src="{{ $update->image_url ?? asset('images/about/about-intro-classroom.png') }}"
                                                        alt="{{ $update->title }}"
                                                        class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
                                                        loading="lazy"
                                                    >
                                                    @if (filled($update->category ?? null))
                                                        <span class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-black/70 backdrop-blur-xs text-white uppercase tracking-wider shadow-xs">
                                                            {{ $update->category }}
                                                        </span>
                                                    @endif
                                                </a>

                                                <div class="p-5 sm:p-6">
                                                    <!-- Clickable Title Link to Details -->
                                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-2 mb-2.5">
                                                        <a href="{{ $updateUrl }}" class="hover:text-[#EF7F2E] transition-colors !no-underline text-inherit">
                                                            {{ $update->title }}
                                                        </a>
                                                    </h3>

                                                    <!-- Excerpt -->
                                                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">
                                                        {{ $update->excerpt }}
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Card Bottom Action Link to Details -->
                                            <div class="px-5 sm:px-6 pb-5 pt-1">
                                                <a href="{{ $updateUrl }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors !no-underline group-hover:translate-x-0.5 transform transition-transform">
                                                    <span>Read details</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>

                        <!-- Interactive Pagination Indicator Dots -->
                        @if ($updateChunks->count() > 1)
                            <div class="flex items-center justify-center gap-2 mt-8 sm:mt-10">
                                @foreach ($updateChunks as $chunkIndex => $chunk)
                                    <button
                                        type="button"
                                        @click="goTo({{ $chunkIndex }})"
                                        :class="activeSlide === {{ $chunkIndex }} ? 'w-6 bg-[#EF7F2E]' : 'w-2 bg-slate-300 dark:bg-slate-700 hover:bg-slate-400'"
                                        class="h-2 rounded-full transition-all duration-300 cursor-pointer focus:outline-hidden"
                                        aria-label="Go to news slide {{ $chunkIndex + 1 }}"
                                    ></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
