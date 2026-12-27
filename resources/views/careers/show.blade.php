@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $careerSetting = $careerSetting ?? rescue(fn () => \App\Models\CareerSetting::current(), null, false);
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $pageTitle = $job->title . ' — ' . $schoolName . ' Careers';
    $heroBgImage = $careerSetting?->breadcrumb_image_url ?? ($siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png'));
    $breadcrumbLabel = $careerSetting?->hero_breadcrumb_label ?: 'Careers';
    $isClosed = $job->isClosed();
    $daysRemaining = $job->daysRemaining();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($job->description), 160) }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($job->description), 160) }}">
    <meta property="og:type" content="article">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Cloudflare Turnstile (if active) -->
    @if ($isTurnstileActive)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    <style>
        [x-cloak] { display: none !important; }
        .prose-content ul { list-style-type: disc; margin-left: 1.25rem; margin-top: 0.5rem; margin-bottom: 0.5rem; }
        .prose-content li { margin-top: 0.25rem; margin-bottom: 0.25rem; }
        .prose-content p { margin-top: 0.5rem; margin-bottom: 0.5rem; }
    </style>
</head>
<body class="min-h-full flex flex-col font-sans bg-slate-50/70 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">

    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $job->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation & Badges (Inline) -->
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
                            <a href="{{ route('careers.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                {{ $breadcrumbLabel }}
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $job->title }}</span>
                        </nav>

                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-[#2AAC59]/20 text-[#2AAC59] border border-[#2AAC59]/30 drop-shadow-xs">
                            {{ $job->department }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-white/10 text-white border border-white/15 drop-shadow-xs">
                            {{ $job->employment_type }}
                        </span>

                        @if ($isClosed)
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30 inline-flex items-center gap-1 drop-shadow-xs">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Closed</span>
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 inline-flex items-center gap-1 drop-shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>Open &bull; {{ $daysRemaining === 0 ? 'Closes today!' : $daysRemaining . ' days left' }}</span>
                            </span>
                        @endif
                    </div>

                    <!-- Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $job->title }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-200/90">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span>{{ $job->location }}</span>
                        </span>
                        <span>&bull;</span>
                        <span>Posted: <strong class="text-white">{{ $job->posted_date ? $job->posted_date->format('M d, Y') : 'Recently' }}</strong></span>
                        <span>&bull;</span>
                        <span>Deadline: <strong class="text-white">{{ $job->closing_date ? $job->closing_date->format('M d, Y') : 'Open' }}</strong></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: ARCHIVED / CLOSED BANNER (If Closed) ================= -->
        @if ($isClosed)
            <div class="bg-amber-500/10 border-b border-amber-500/20 py-3.5 px-4">
                <div class="max-w-7xl mx-auto flex items-center justify-between gap-3 text-xs sm:text-sm text-amber-900 dark:text-amber-300">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>
                            <strong>Notice:</strong> This job vacancy is archived. Applications closed on {{ $job->closing_date ? $job->closing_date->format('F d, Y') : 'the specified deadline' }}.
                        </span>
                    </div>
                    <a href="{{ route('careers.index') }}" class="font-bold underline hover:text-[#EF7F2E] shrink-0">
                        View Current Openings &rarr;
                    </a>
                </div>
            </div>
        @endif

        <!-- ================= SECTION 3: JOB DETAILS & APPLICATION FORM ================= -->
        <section class="py-10 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Success Alert -->
                @if (session('success'))
                    <div class="mb-8 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-5 shadow-xs flex items-start gap-3.5">
                        <svg class="w-6 h-6 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <div>
                            <h3 class="text-base font-bold text-emerald-900 dark:text-emerald-200">Application Submitted!</h3>
                            <p class="text-xs sm:text-sm text-emerald-700 dark:text-emerald-300 mt-1 leading-relaxed">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Validation Errors Alert -->
                @if (isset($errors) && $errors->any())
                    <div class="mb-8 rounded-2xl bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-800 p-5 shadow-xs flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-red-800 dark:text-red-200">Please review the following errors:</h4>
                            <ul class="mt-1 list-disc list-inside text-xs text-red-700 dark:text-red-300 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-12 items-start">

                    <!-- Left 2 Cols: Main Content & Application -->
                    <div class="lg:col-span-2 space-y-8">

                        <!-- Role Summary & Key Specs Strip -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs text-xs">
                            <div>
                                <span class="text-slate-400 block">Department</span>
                                <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $job->department }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Employment Type</span>
                                <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $job->employment_type }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Experience</span>
                                <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $job->experience_level }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">No. of Positions</span>
                                <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $job->positions_count }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Compensation</span>
                                <span class="font-bold text-slate-900 dark:text-white mt-0.5 block">{{ $job->salary_range ?: 'Market Competitive' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Deadline</span>
                                <span class="font-bold {{ $isClosed ? 'text-red-500' : 'text-[#2AAC59]' }} mt-0.5 block">
                                    {{ $job->closing_date ? $job->closing_date->format('M d, Y') : 'Open' }}
                                </span>
                            </div>
                        </div>

                        <!-- Job Description Section -->
                        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-6">
                            <div>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
                                    <span class="w-1.5 h-5 bg-[#2AAC59] rounded-full"></span>
                                    <span>About the Position</span>
                                </h2>
                                <div class="prose-content text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed font-normal">
                                    {!! $job->description !!}
                                </div>
                            </div>

                            @if (filled($job->responsibilities))
                                <div class="pt-6 border-t border-slate-100 dark:border-slate-800">
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
                                        <span class="w-1.5 h-5 bg-[#EF7F2E] rounded-full"></span>
                                        <span>Key Responsibilities &amp; Duties</span>
                                    </h3>
                                    <div class="prose-content text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed font-normal">
                                        {!! $job->responsibilities !!}
                                    </div>
                                </div>
                            @endif

                            @if (filled($job->requirements))
                                <div class="pt-6 border-t border-slate-100 dark:border-slate-800">
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-3">
                                        <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                                        <span>Qualifications &amp; Requirements</span>
                                    </h3>
                                    <div class="prose-content text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed font-normal">
                                        {!! $job->requirements !!}
                                    </div>
                                </div>
                            @endif

                            @if (filled($job->benefits))
                                <div class="pt-6 border-t border-slate-100 dark:border-slate-800">
                                    <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2 mb-2">
                                        <span class="w-1.5 h-5 bg-amber-500 rounded-full"></span>
                                        <span>Remuneration &amp; Benefits</span>
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                                        {{ $job->benefits }}
                                    </p>
                                </div>
                            @endif
                        </div>

                        <!-- APPLICATION SUBMISSION CARD -->
                        <div id="apply" class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-sm scroll-mt-20">
                            @if ($isClosed)
                                <!-- Closed Notice in Application Card -->
                                <div class="text-center py-6">
                                    <div class="w-12 h-12 rounded-full bg-amber-100 dark:bg-amber-950/60 text-amber-600 mx-auto flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Applications Closed</h3>
                                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto mt-1 leading-relaxed">
                                        The application window for {{ $job->title }} ended on {{ $job->closing_date ? $job->closing_date->format('M d, Y') : 'the specified date' }}. New applications are not being accepted for this archived cycle.
                                    </p>
                                    <div class="mt-5">
                                        <a
                                            href="{{ route('careers.index') }}"
                                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-[#2AAC59] hover:bg-[#23924a] text-white shadow-xs !no-underline"
                                        >
                                            <span>Explore Current Vacancies</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <!-- Online Application Form (When Open) -->
                                <div>
                                    <div class="mb-6">
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Apply for this Position</h2>
                                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                                            Submit your resume and credentials directly to our HR team for <strong>{{ $job->title }}</strong>.
                                        </p>
                                    </div>

                                    <form action="{{ route('careers.apply', $job->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                                        @csrf

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label for="applicant_name" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                    Full Name <span class="text-red-500">*</span>
                                                </label>
                                                <input
                                                    type="text"
                                                    name="applicant_name"
                                                    id="applicant_name"
                                                    value="{{ old('applicant_name') }}"
                                                    required
                                                    class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                                >
                                            </div>

                                            <div>
                                                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                    Email Address <span class="text-red-500">*</span>
                                                </label>
                                                <input
                                                    type="email"
                                                    name="email"
                                                    id="email"
                                                    value="{{ old('email') }}"
                                                    required
                                                    class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                                >
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                            <div>
                                                <label for="phone" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                    Phone Number <span class="text-red-500">*</span>
                                                </label>
                                                <input
                                                    type="tel"
                                                    name="phone"
                                                    id="phone"
                                                    value="{{ old('phone') }}"
                                                    required
                                                    placeholder="+92 300 1234567"
                                                    class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                                >
                                            </div>

                                            <div>
                                                <label for="city" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                    Current City
                                                </label>
                                                <input
                                                    type="text"
                                                    name="city"
                                                    id="city"
                                                    value="{{ old('city') }}"
                                                    placeholder="e.g. Gilgit, Islamabad"
                                                    class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                                >
                                            </div>

                                            <div>
                                                <label for="experience_years" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                    Years of Experience
                                                </label>
                                                <input
                                                    type="text"
                                                    name="experience_years"
                                                    id="experience_years"
                                                    value="{{ old('experience_years') }}"
                                                    placeholder="e.g. 2 Years"
                                                    class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                                >
                                            </div>
                                        </div>

                                        <div>
                                            <label for="current_position" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                Current / Most Recent Position
                                            </label>
                                            <input
                                                type="text"
                                                name="current_position"
                                                id="current_position"
                                                value="{{ old('current_position') }}"
                                                placeholder="e.g. Special Educator at XYZ Foundation"
                                                class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                            >
                                        </div>

                                        <div>
                                            <label for="cover_letter" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                Statement of Interest / Cover Letter
                                            </label>
                                            <textarea
                                                name="cover_letter"
                                                id="cover_letter"
                                                rows="4"
                                                placeholder="Briefly describe your relevant qualifications and motivation to join MFF..."
                                                class="w-full px-3.5 py-2 text-xs rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:outline-hidden focus:ring-2 focus:ring-[#2AAC59]"
                                            >{{ old('cover_letter') }}</textarea>
                                        </div>

                                        <!-- Resume Upload -->
                                        <div>
                                            <label for="resume" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                                Attach Resume / CV (PDF, DOC, DOCX) <span class="text-red-500">*</span>
                                            </label>
                                            <input
                                                type="file"
                                                name="resume"
                                                id="resume"
                                                required
                                                accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                                class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#2AAC59]/10 file:text-[#2AAC59] hover:file:bg-[#2AAC59]/20 cursor-pointer"
                                            >
                                            <p class="text-[11px] text-slate-400 mt-1">Maximum file size: 10MB.</p>
                                        </div>

                                        <!-- Cloudflare Turnstile (if enabled) -->
                                        @if ($isTurnstileActive)
                                            <div class="pt-2">
                                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">
                                                    Security Verification <span class="text-red-500">*</span>
                                                </label>
                                                <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-theme="auto"></div>
                                                @error('turnstile')
                                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        @endif

                                        <div class="pt-3">
                                            <button
                                                type="submit"
                                                class="w-full sm:w-auto px-8 py-3 rounded-xl font-bold text-white bg-[#2AAC59] hover:bg-[#23924a] shadow-xs hover:shadow-md transition-all duration-150 transform hover:-translate-y-0.5 cursor-pointer text-sm inline-flex items-center justify-center gap-2"
                                            >
                                                <span>Submit Job Application</span>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>

                    </div>

                    <!-- Right Col: Sidebar Meta & Contact -->
                    <div class="space-y-6">

                        <!-- Application Deadline & Status Card -->
                        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4">
                                Recruitment Timeline
                            </h3>

                            <div class="space-y-3.5 text-xs">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <span class="text-slate-500 dark:text-slate-400">Date Posted:</span>
                                    <span class="font-semibold text-slate-800 dark:text-slate-200">
                                        {{ $job->posted_date ? $job->posted_date->format('M d, Y') : '—' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <span class="text-slate-500 dark:text-slate-400">Closing Date:</span>
                                    <span class="font-bold {{ $isClosed ? 'text-red-500' : 'text-[#2AAC59]' }}">
                                        {{ $job->closing_date ? $job->closing_date->format('M d, Y') : 'Open until filled' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">Status:</span>
                                    @if ($isClosed)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300">
                                            Archived / Closed
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                            Active
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if (! $isClosed)
                                <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <a
                                        href="#apply"
                                        class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl text-xs font-bold bg-[#2AAC59] hover:bg-[#23924a] text-white transition-colors !no-underline"
                                    >
                                        <span>Apply Online Now</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                    </a>
                                </div>
                            @endif

                            @if ($job->attachment_file_url)
                                <div class="mt-3">
                                    <a
                                        href="{{ $job->attachment_file_url }}"
                                        target="_blank"
                                        download
                                        class="w-full inline-flex items-center justify-center gap-2 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 transition-colors !no-underline"
                                    >
                                        <svg class="w-4 h-4 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Download Application Form / TORs</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- HR Support & Inquiries Card -->
                        <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#2AAC59]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <span>HR Questions &amp; Support</span>
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed font-normal">
                                For inquiries regarding recruitment, accommodations for candidates with disabilities, or submission issues:
                            </p>

                            <div class="space-y-2 text-xs pt-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400">Email:</span>
                                    <a href="mailto:{{ $job->application_email ?: ($careerSetting?->hr_email ?: 'hro@mff.org.pk') }}" class="text-[#2AAC59] font-bold hover:underline">
                                        {{ $job->application_email ?: ($careerSetting?->hr_email ?: 'hro@mff.org.pk') }}
                                    </a>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-400">Phone:</span>
                                    <span class="font-medium text-slate-700 dark:text-slate-300">{{ $careerSetting?->hr_phone ?: '+92-5811 454966' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Other Current Vacancies -->
                        @if ($otherOpenJobs->isNotEmpty())
                            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-3">
                                    Other Open Vacancies
                                </h3>
                                <ul class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                                    @foreach ($otherOpenJobs as $other)
                                        <li class="py-2.5">
                                            <a href="{{ route('careers.show', $other->slug) }}" class="font-semibold text-slate-800 dark:text-slate-200 hover:text-[#2AAC59] transition-colors block">
                                                {{ $other->title }}
                                            </a>
                                            <div class="text-[11px] text-slate-400 mt-0.5 flex items-center justify-between">
                                                <span>{{ $other->department }}</span>
                                                <span class="text-emerald-600 font-medium">Closes {{ $other->closing_date ? $other->closing_date->format('M d') : 'soon' }}</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </div>

                </div>

            </div>
        </section>

    </main>

    <!-- Footer -->
    @include('partials.footer')

</body>
</html>
