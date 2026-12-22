@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $alumniSetting = $alumniSetting ?? rescue(fn () => \App\Models\AlumniSetting::current(), null, false);
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $pageTitle = ($alumniSetting?->registration_page_title ?: 'Alumni Registration') . ' — ' . $schoolName;
    $heroTitle = $alumniSetting?->registration_page_title ?: 'Alumni Registration';
    $heroSubtitle = $alumniSetting?->registration_page_subtitle ?: 'Join the Mehnaz Fatima Foundation Alumni Network. Reconnect with fellow graduates, mentor current students, and share your inspiring journey with our community.';
    $heroBgImage = $alumniSetting?->breadcrumb_image_url ?? ($siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png'));
    $breadcrumbLabel = $alumniSetting?->hero_breadcrumb_label ?: 'Alumni';

    $isTurnstileActive = (bool) ($isTurnstileEnabled && filled($turnstileSiteKey));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $heroSubtitle }}">
    <meta property="og:title" content="{{ $pageTitle }}">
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

    <!-- Cloudflare Turnstile Script (if enabled) -->
    @if ($isTurnstileActive)
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full flex flex-col font-sans bg-slate-50/70 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">

    <!-- Header -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">

        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800/80">
            <!-- Background Image Uploaded via Admin -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $heroTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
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
                            <a href="{{ route('alumni.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                {{ $breadcrumbLabel }}
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Registration</span>
                        </nav>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                            </svg>
                            Alumni Network
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $heroTitle }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                        {{ $heroSubtitle }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: REGISTRATION FORM ================= -->
        <section class="py-12 sm:py-16 lg:py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Success Banner -->
                @if (session('success'))
                    <div class="mb-8 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 p-5 sm:p-6 shadow-xs flex items-start gap-4">
                        <div class="w-10 h-10 rounded-xl bg-[#2AAC59] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-bold text-emerald-900 dark:text-emerald-200">Registration Successful!</h3>
                            <p class="text-xs sm:text-sm text-emerald-700 dark:text-emerald-300 mt-1 leading-relaxed">
                                {{ session('success') }}
                            </p>
                            <div class="mt-3 flex items-center gap-3">
                                <a href="{{ route('alumni.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2AAC59] hover:underline">
                                    <span>Browse Alumni Stories</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Validation Errors Alert -->
                @if (isset($errors) && $errors->any())
                    <div class="mb-8 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 p-5 shadow-xs flex items-start gap-3">
                        <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <h4 class="text-sm font-bold text-rose-800 dark:text-rose-200">Please correct the errors in the form:</h4>
                            <ul class="mt-1 list-disc list-inside text-xs text-rose-700 dark:text-rose-300 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Form Card: Polished with Brand Theme Colors -->
                <div
                    class="relative bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xl p-6 sm:p-10 lg:p-12 overflow-hidden"
                    x-data="{
                        publishConsent: '{{ old('publish_story_consent', 'No') }}',
                        volunteerInterest: '{{ old('volunteer_with_mff', 'No') }}'
                    }"
                >
                    <!-- Brand Top Accent Line -->
                    <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#EF7F2E] via-[#f59e0b] to-[#2AAC59]"></div>

                    <!-- Form Header Section -->
                    <div class="mb-8 pb-6 border-b border-slate-100 dark:border-slate-800">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-[#EF7F2E]/10 text-[#EF7F2E] border border-[#EF7F2E]/20 mb-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>MFF ALUMNI NETWORK</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            Would you like to volunteer with us?
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                            Fill out the registration form below to stay connected with Mehnaz Fatima Foundation, share your professional journey, and give back to future generations.
                        </p>
                    </div>

                    <form action="{{ route('alumni.register.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Row 1: Name & Age -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            <div>
                                <label for="name" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Name<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="e.g. Dr. Shagoofa"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('name') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('name')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="age" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Age<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="age"
                                    id="age"
                                    value="{{ old('age') }}"
                                    required
                                    placeholder="e.g. 26"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('age') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('age')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 2: Gender & Region -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            <div>
                                <label class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Gender<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <div class="grid grid-cols-3 gap-2.5 pt-0.5">
                                    @foreach (['Male', 'Female', 'Other'] as $genderOption)
                                        <label class="relative flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 hover:border-[#EF7F2E] dark:hover:border-[#EF7F2E] cursor-pointer transition-all bg-white dark:bg-slate-800/80 text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300 has-checked:border-[#EF7F2E] has-checked:bg-orange-50/50 dark:has-checked:bg-orange-950/20 has-checked:text-[#EF7F2E] has-checked:font-semibold">
                                            <input
                                                type="radio"
                                                name="gender"
                                                value="{{ $genderOption }}"
                                                {{ old('gender', 'Male') === $genderOption ? 'checked' : '' }}
                                                class="w-4 h-4 text-[#EF7F2E] focus:ring-[#EF7F2E] border-slate-300 dark:border-slate-600 cursor-pointer"
                                                required
                                            >
                                            <span>{{ $genderOption }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('gender')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="region" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Region<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="region"
                                    id="region"
                                    value="{{ old('region') }}"
                                    required
                                    placeholder="e.g. Gilgit-Baltistan, Hunza, Nagar"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('region') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('region')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 3: Language & Current Occupation -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            <div>
                                <label for="language" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Language<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="language"
                                    id="language"
                                    value="{{ old('language') }}"
                                    required
                                    placeholder="e.g. Shina, Burushaski, Urdu, English"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('language') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('language')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="current_occupation" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Current Occupation<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="current_occupation"
                                    id="current_occupation"
                                    value="{{ old('current_occupation') }}"
                                    required
                                    placeholder="e.g. Doctor, Software Engineer, Teacher"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('current_occupation') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('current_occupation')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 4: Year of Graduation & Current City -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            <div>
                                <label for="graduation_year" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Year of Graduation<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="graduation_year"
                                    id="graduation_year"
                                    value="{{ old('graduation_year') }}"
                                    required
                                    placeholder="e.g. 2018 or Class of 2018"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('graduation_year') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('graduation_year')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="current_city" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Current City<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="current_city"
                                    id="current_city"
                                    value="{{ old('current_city') }}"
                                    required
                                    placeholder="e.g. Gilgit, Islamabad, Karachi"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('current_city') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('current_city')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 5: Phone Number & Email Address -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            <div>
                                <label for="phone" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Phone Number<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="tel"
                                    name="phone"
                                    id="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="e.g. +92 300 1234567"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('phone') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('phone')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                    Email Address<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="e.g. you@example.com"
                                    class="w-full px-4 py-2.5 sm:py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all duration-150 @error('email') border-rose-500 focus:border-rose-500 focus:ring-rose-500/20 @enderror"
                                >
                                @error('email')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Row 6: Field dropdown -->
                        <div class="max-w-md">
                            <label for="field" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Field
                            </label>
                            <div class="relative">
                                <select
                                    name="field"
                                    id="field"
                                    class="w-full appearance-none px-4 py-2.5 sm:py-3 pr-10 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800/80 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all cursor-pointer"
                                >
                                    <option value="Rehabilitation" {{ old('field', 'Rehabilitation') === 'Rehabilitation' ? 'selected' : '' }}>Rehabilitation</option>
                                    <option value="Inclusive Education" {{ old('field') === 'Inclusive Education' ? 'selected' : '' }}>Inclusive Education</option>
                                    <option value="Early Childhood Development" {{ old('field') === 'Early Childhood Development' ? 'selected' : '' }}>Early Childhood Development (ECD)</option>
                                    <option value="Healthcare & Medicine" {{ old('field') === 'Healthcare & Medicine' ? 'selected' : '' }}>Healthcare &amp; Medicine</option>
                                    <option value="Engineering & Technology" {{ old('field') === 'Engineering & Technology' ? 'selected' : '' }}>Engineering &amp; Technology</option>
                                    <option value="Social Sciences & Humanities" {{ old('field') === 'Social Sciences & Humanities' ? 'selected' : '' }}>Social Sciences &amp; Humanities</option>
                                    <option value="Business & Administration" {{ old('field') === 'Business & Administration' ? 'selected' : '' }}>Business &amp; Administration</option>
                                    <option value="Other" {{ old('field') === 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Row 7: Volunteer with MFF? -->
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Volunteer with MFF?<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-3 max-w-xs pt-0.5">
                                @foreach (['Yes', 'No'] as $volOption)
                                    <label class="relative flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 hover:border-[#EF7F2E] dark:hover:border-[#EF7F2E] cursor-pointer transition-all bg-white dark:bg-slate-800/80 text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300 has-checked:border-[#EF7F2E] has-checked:bg-orange-50/50 dark:has-checked:bg-orange-950/20 has-checked:text-[#EF7F2E] has-checked:font-semibold">
                                        <input
                                            type="radio"
                                            name="volunteer_with_mff"
                                            value="{{ $volOption }}"
                                            x-model="volunteerInterest"
                                            class="w-4 h-4 text-[#EF7F2E] focus:ring-[#EF7F2E] border-slate-300 dark:border-slate-600 cursor-pointer"
                                            required
                                        >
                                        <span>{{ $volOption }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('volunteer_with_mff')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Row 8: Do you want your success story to be published on the website? -->
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1.5">
                                Do you want your success story to be published on the website?<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                            </label>
                            <div class="grid grid-cols-2 gap-3 max-w-xs pt-0.5">
                                @foreach (['Yes', 'No'] as $pubOption)
                                    <label class="relative flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-slate-300 dark:border-slate-700 hover:border-[#EF7F2E] dark:hover:border-[#EF7F2E] cursor-pointer transition-all bg-white dark:bg-slate-800/80 text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-300 has-checked:border-[#EF7F2E] has-checked:bg-orange-50/50 dark:has-checked:bg-orange-950/20 has-checked:text-[#EF7F2E] has-checked:font-semibold">
                                        <input
                                            type="radio"
                                            name="publish_story_consent"
                                            value="{{ $pubOption }}"
                                            x-model="publishConsent"
                                            class="w-4 h-4 text-[#EF7F2E] focus:ring-[#EF7F2E] border-slate-300 dark:border-slate-600 cursor-pointer"
                                            required
                                        >
                                        <span>{{ $pubOption }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('publish_story_consent')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Optional Story & Photo (expanded with Brand Theme styling when consent is Yes) -->
                        <div
                            x-show="publishConsent === 'Yes'"
                            x-cloak
                            x-transition:enter="ease-out duration-250"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-2"
                            class="p-6 rounded-2xl bg-orange-50/50 dark:bg-slate-800/60 border border-orange-200/80 dark:border-orange-950/60 space-y-5"
                        >
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#EF7F2E]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span>Alumni Spotlight Submission</span>
                            </div>

                            <div>
                                <label for="story" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1">
                                    Share Your Story / Fond Memories of MFF
                                </label>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-2 leading-relaxed">
                                    Tell us about your educational foundation at MFF, the teachers who inspired you, and what milestones you've reached today.
                                </p>
                                <textarea
                                    name="story"
                                    id="story"
                                    rows="4"
                                    placeholder="Write your story here..."
                                    class="w-full px-4 py-3 text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/25 focus:border-[#EF7F2E] hover:border-slate-400 dark:hover:border-slate-600 transition-all resize-y"
                                >{{ old('story') }}</textarea>
                            </div>

                            <div>
                                <label for="photo" class="block text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1">
                                    Portrait Photograph (Optional)
                                </label>
                                <input
                                    type="file"
                                    name="photo"
                                    id="photo"
                                    accept="image/*"
                                    class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EF7F2E]/10 file:text-[#EF7F2E] hover:file:bg-[#EF7F2E]/20 transition-colors cursor-pointer"
                                >
                                <p class="text-[11px] text-slate-400 mt-1">PNG, JPG, or WEBP up to 5MB.</p>
                            </div>
                        </div>

                        <!-- Cloudflare Turnstile Integration (if enabled) -->
                        @if ($isTurnstileActive)
                            <div class="pt-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-2">
                                    Security Verification<span class="text-[#EF7F2E] ml-0.5 font-bold">*</span>
                                </label>
                                <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-theme="auto"></div>
                                @error('turnstile')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Submit Button: Themed in MFF Signature Brand Orange -->
                        <div class="pt-4">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2.5 px-9 py-3.5 rounded-xl font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm hover:shadow-md hover:shadow-[#EF7F2E]/25 transition-all duration-200 transform hover:-translate-y-0.5 cursor-pointer text-sm sm:text-base group"
                            >
                                <span>Register</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </section>

    </main>

    <!-- Footer -->
    @include('partials.footer')

</body>
</html>
