<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $settings?->hero_title ? $settings->hero_title . ' — ' : 'Volunteer With Us — ' }}{{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $settings?->hero_subtitle ?? 'Join our community of changemakers empowering children and families in Gilgit-Baltistan through education and inclusive support.' }}">

    <!-- Google Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Cloudflare Turnstile (automatically skipped on local) -->
    @php
        $turnstileService = app(\App\Services\TurnstileService::class);
        $isTurnstileActive = $isTurnstileActive ?? $turnstileService->shouldRenderWidget(
            customEnabled: $settings?->turnstile_enabled ?? $siteSettings?->turnstile_enabled,
            customSiteKey: $settings?->turnstile_site_key,
            siteSettings: $siteSettings,
        );
        $turnstileSiteKey = $turnstileSiteKey ?? $turnstileService->resolveSiteKey($settings?->turnstile_site_key, $siteSettings);
    @endphp

    @if ($isTurnstileActive && filled($turnstileSiteKey))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>

<body
    class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-[#EF7F2E] selection:text-white bg-white dark:bg-slate-950"
    x-data="{
        applyModalOpen: {{ $errors->any() ? 'true' : 'false' }},
        selectedRole: '{{ old('preferred_role', '') }}',
        openApplyModal(role = '') {
            if (role) { this.selectedRole = role; }
            this.applyModalOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeApplyModal() {
            this.applyModalOpen = false;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    x-init="
        if (window.location.hash === '#apply') {
            openApplyModal();
        }
        window.addEventListener('hashchange', () => {
            if (window.location.hash === '#apply') {
                openApplyModal();
            }
        });
    "
>
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content -->
    <main class="flex-1">
        <!-- Flash Success Notification (if redirected back) -->
        @if (session('volunteer_success'))
            <div class="bg-emerald-50 dark:bg-emerald-950/60 border-b border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 py-3.5 px-4 sm:px-6">
                <div class="max-w-7xl mx-auto flex items-center justify-between gap-3 text-xs sm:text-sm font-semibold">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('volunteer_success') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.parentElement.remove()" class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-900">&times;</button>
                </div>
            </div>
        @endif

        <!-- Hero & Breadcrumb Banner -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Photo (full clarity) -->
            <img
                src="{{ $settings?->hero_bg_image_url ?? asset('images/volunteer/volunteer-hero-bg.jpg') }}"
                alt="{{ $settings?->hero_title ?? 'Volunteer at Mehnaz Fatima Foundation' }}"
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
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            <a href="{{ url('/#involved') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                Get involved
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">{{ $settings?->hero_breadcrumb_label ?: 'Volunteer' }}</span>
                        </nav>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $settings?->hero_title ?: 'Make a difference volunteer with us' }}
                    </h1>
                    <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $settings?->hero_subtitle ?: 'Join our community of changemakers empowering children and families in Gilgit-Baltistan through education and inclusive support.' }}
                    </p>
                    <div class="pt-1">
                        <button
                            type="button"
                            @click="openApplyModal()"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-xs hover:shadow transition-all cursor-pointer"
                        >
                            <span>{{ $settings?->hero_button_label ?: 'Become a volunteer' }}</span>
                            <span class="transition-transform group-hover:translate-x-0.5">&rarr;</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
        </section>

        {{-- SECTION 1: WHY VOLUNTEER (PURPOSE & IMPACT) --}}
        @if ($settings?->why_is_active ?? true)
            <section id="purpose-impact" class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                        <!-- Left Column: Narrative (5 cols) -->
                        <div class="lg:col-span-5 space-y-5">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/70 text-[#EF7F2E] dark:bg-orange-950/40 dark:text-orange-400 mb-3">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    <span>{{ $settings?->why_kicker ?: 'PURPOSE & IMPACT' }}</span>
                                </span>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                                    {{ $settings?->why_title ?: 'Why Volunteer (Purpose & Impact)' }}
                                </h2>
                            </div>

                            <div class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed space-y-3">
                                <p>
                                    {!! nl2br(e($settings?->why_description ?: "At Mehnaz Fatima Foundation, volunteers help children with special needs, support inclusive classrooms, and raise awareness in the community.\n\nYour time can change lives one lesson, one smile at a time.")) !!}
                                </p>
                            </div>

                            <div class="pt-2">
                                <button
                                    type="button"
                                    @click="openApplyModal()"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm hover:shadow transition-all cursor-pointer"
                                >
                                    <span>{{ $settings?->why_button_label ?: 'Become a volunteer' }}</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        </div>

                        <!-- Right Column: 3 Impact Cards (7 cols) -->
                        <div class="lg:col-span-7 space-y-4">
                            @php
                                $whyPoints = $settings?->why_points;
                                if (empty($whyPoints) || !is_array($whyPoints)) {
                                    $whyPoints = [
                                        [
                                            'title' => 'Empower Children with Special Needs',
                                            'description' => 'Support and empower children with special needs to learn, grow, and thrive.',
                                            'icon' => 'heart',
                                            'color' => 'orange',
                                        ],
                                        [
                                            'title' => 'Support Inclusive Education',
                                            'description' => 'Promote inclusive learning by supporting children of all abilities in the classroom.',
                                            'icon' => 'academic-cap',
                                            'color' => 'green',
                                        ],
                                        [
                                            'title' => 'Engage in Community awareness',
                                            'description' => 'Raise awareness and promote positive change within the community.',
                                            'icon' => 'user-group',
                                            'color' => 'orange',
                                        ],
                                    ];
                                }
                            @endphp

                            @foreach ($whyPoints as $point)
                                @php
                                    $isGreen = ($point['color'] ?? '') === 'green';
                                @endphp
                                <div class="p-5 sm:p-6 rounded-2xl border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm hover:shadow-md transition-all flex items-start gap-4 sm:gap-5">
                                    <div class="w-12 h-12 rounded-2xl flex-shrink-0 flex items-center justify-center {{ $isGreen ? 'bg-emerald-50 dark:bg-emerald-950/40 text-[#2AAC59]' : 'bg-orange-50 dark:bg-orange-950/40 text-[#EF7F2E]' }}">
                                        @if (($point['icon'] ?? '') === 'academic-cap')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                        @elseif (($point['icon'] ?? '') === 'user-group')
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        @else
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-snug">
                                            {{ $point['title'] ?? '' }}
                                        </h3>
                                        <p class="mt-1 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                            {{ $point['description'] ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- SECTION 2: HOW IT WORKS (MATCHING EXACT DESIGN WITH BACKGROUND) --}}
        @if ($settings?->process_is_active ?? true)
            <section id="how-it-works" class="relative py-14 sm:py-20 bg-slate-50 dark:bg-slate-900/70 border-y border-slate-200/80 dark:border-slate-800 overflow-hidden transition-colors">
                <!-- Background Image (if uploaded) -->
                @if ($settings?->process_bg_image_url)
                    <img
                        src="{{ $settings->process_bg_image_url }}"
                        alt="How It Works Background"
                        class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none"
                    >
                    <div class="absolute inset-0 bg-white/92 dark:bg-slate-950/92 pointer-events-none"></div>
                @else
                    <!-- Ambient subtle dot grid pattern -->
                    <div class="absolute inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:24px_24px] dark:bg-[radial-gradient(#334155_1px,transparent_1px)] pointer-events-none opacity-40"></div>
                @endif

                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Clean Headline -->
                    <div class="text-center mb-12 sm:mb-16">
                        <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $settings?->process_title ?: 'How It Works' }}
                        </h2>
                        @if ($settings?->process_subtitle)
                            <p class="mt-2.5 text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                                {{ $settings->process_subtitle }}
                            </p>
                        @endif
                    </div>

                    <!-- 3 Steps Pathway with Green Dotted Arrows -->
                    <div class="flex flex-col md:flex-row items-center justify-center max-w-5xl mx-auto gap-6 md:gap-3 lg:gap-6 px-4">
                        <!-- Step 1 Card -->
                        <div class="flex-1 flex flex-col items-center text-center p-6 sm:p-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-all w-full max-w-xs group">
                            <div class="h-28 sm:h-32 flex items-center justify-center mb-3">
                                <img
                                    src="{{ asset('images/volunteer/how-it-works/step-1-form.png') }}"
                                    srcset="{{ asset('images/volunteer/how-it-works/step-1-form@2x.png') }} 2x"
                                    alt="Step 1: Fill the volunteer form"
                                    class="max-h-28 sm:max-h-32 w-auto object-contain transition-transform group-hover:scale-105"
                                >
                            </div>
                            <span class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Step 1
                            </span>
                            <h3 class="text-base sm:text-lg font-bold text-[#EF7F2E] mt-1 leading-snug">
                                Fill the volunteer form
                            </h3>
                        </div>

                        <!-- Arrow 1 -> 2 (Desktop) -->
                        <div class="hidden md:flex items-center justify-center w-12 lg:w-20 text-[#2AAC59] shrink-0 self-center">
                            <svg class="w-full h-6" viewBox="0 0 100 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <line x1="2" y1="12" x2="86" y2="12" stroke="#2AAC59" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round" />
                                <path d="M84 6L94 12L84 18" stroke="#2AAC59" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Mobile Vertical Arrow 1 -> 2 -->
                        <div class="flex md:hidden items-center justify-center text-[#2AAC59] py-1">
                            <svg class="w-6 h-8" viewBox="0 0 24 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <line x1="12" y1="2" x2="12" y2="24" stroke="#2AAC59" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round" />
                                <path d="M6 22L12 28L18 22" stroke="#2AAC59" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Step 2 Card -->
                        <div class="flex-1 flex flex-col items-center text-center p-6 sm:p-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-all w-full max-w-xs group">
                            <div class="h-28 sm:h-32 flex items-center justify-center mb-3">
                                <img
                                    src="{{ asset('images/volunteer/how-it-works/step-2-training.png') }}"
                                    srcset="{{ asset('images/volunteer/how-it-works/step-2-training@2x.png') }} 2x"
                                    alt="Step 2: Attend Orientation / Training"
                                    class="max-h-28 sm:max-h-32 w-auto object-contain transition-transform group-hover:scale-105"
                                >
                            </div>
                            <span class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Step 2
                            </span>
                            <h3 class="text-base sm:text-lg font-bold text-[#EF7F2E] mt-1 leading-snug">
                                Attend Orientation / Training
                            </h3>
                        </div>

                        <!-- Arrow 2 -> 3 (Desktop) -->
                        <div class="hidden md:flex items-center justify-center w-12 lg:w-20 text-[#2AAC59] shrink-0 self-center">
                            <svg class="w-full h-6" viewBox="0 0 100 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <line x1="2" y1="12" x2="86" y2="12" stroke="#2AAC59" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round" />
                                <path d="M84 6L94 12L84 18" stroke="#2AAC59" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Mobile Vertical Arrow 2 -> 3 -->
                        <div class="flex md:hidden items-center justify-center text-[#2AAC59] py-1">
                            <svg class="w-6 h-8" viewBox="0 0 24 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <line x1="12" y1="2" x2="12" y2="24" stroke="#2AAC59" stroke-width="2.5" stroke-dasharray="4 4" stroke-linecap="round" />
                                <path d="M6 22L12 28L18 22" stroke="#2AAC59" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Step 3 Card -->
                        <div class="flex-1 flex flex-col items-center text-center p-6 sm:p-7 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md transition-all w-full max-w-xs group">
                            <div class="h-28 sm:h-32 flex items-center justify-center mb-3">
                                <img
                                    src="{{ asset('images/volunteer/how-it-works/step-3-assignment.png') }}"
                                    srcset="{{ asset('images/volunteer/how-it-works/step-3-assignment@2x.png') }} 2x"
                                    alt="Step 3: Get your role Assignment"
                                    class="max-h-28 sm:max-h-32 w-auto object-contain transition-transform group-hover:scale-105"
                                >
                            </div>
                            <span class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                Step 3
                            </span>
                            <h3 class="text-base sm:text-lg font-bold text-[#EF7F2E] mt-1 leading-snug">
                                Get your role Assignment
                            </h3>
                        </div>
                    </div>

                    <!-- Centered CTA Button -->
                    <div class="mt-12 sm:mt-14 text-center">
                        <button
                            type="button"
                            @click="openApplyModal()"
                            class="inline-flex items-center gap-2 px-8 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm hover:shadow transition-all cursor-pointer"
                        >
                            <span>{{ $settings?->process_button_label ?: 'Become a volunteer' }}</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>
            </section>
        @endif

        {{-- SECTION 3: VOLUNTEER ROLES / AREAS (4-CARD GRID) --}}
        @if ($settings?->roles_is_active ?? true)
            <section id="roles" class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/70 text-[#EF7F2E] dark:bg-orange-950/40 dark:text-orange-400 mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $settings?->roles_kicker ?: 'VOLUNTEER ROLES / AREAS' }}</span>
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $settings?->roles_title ?: 'Volunteer Roles / Areas' }}
                        </h2>
                        @if ($settings?->roles_subtitle)
                            <p class="mt-2 text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                {{ $settings->roles_subtitle }}
                            </p>
                        @endif
                    </div>

                    <!-- 4-Card Roles Grid -->
                    @php
                        if (!isset($roles) || $roles->isEmpty()) {
                            $roles = collect([
                                (object) [
                                    'title' => 'Classroom support',
                                    'badge' => 'Inclusive Classroom',
                                    'icon' => 'academic-cap',
                                    'icon_image_url' => null,
                                    'description' => 'Assist teachers in creating an inclusive learning environment by helping children with special needs in classroom activities and learning tasks.',
                                    'color' => 'orange',
                                ],
                                (object) [
                                    'title' => 'Rehabilitation Assistance',
                                    'badge' => 'Clinical Therapy',
                                    'icon' => 'heart',
                                    'icon_image_url' => null,
                                    'description' => 'Support therapists in rehabilitation sessions by assisting children with exercises and activities that enhance their physical and cognitive development.',
                                    'color' => 'green',
                                ],
                                (object) [
                                    'title' => 'Community Outreach',
                                    'badge' => 'Advocacy & Awareness',
                                    'icon' => 'user-group',
                                    'icon_image_url' => null,
                                    'description' => 'Participate in awareness programs and community events to promote inclusion and support for children with special needs.',
                                    'color' => 'orange',
                                ],
                                (object) [
                                    'title' => 'Event & Fundraising Support',
                                    'badge' => 'Resource Mobilization',
                                    'icon' => 'gift',
                                    'icon_image_url' => null,
                                    'description' => 'Assist in organizing events and fundraising activities to help generate awareness and resources for children with special needs.',
                                    'color' => 'green',
                                ],
                            ]);
                        }
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($roles as $role)
                            @php
                                $isGreen = ($role->color ?? '') === 'green';
                            @endphp
                            <div class="flex flex-col h-full p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all group">
                                <!-- Card Header Icon -->
                                <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center {{ $isGreen ? 'bg-emerald-50 dark:bg-emerald-950/40 text-[#2AAC59]' : 'bg-orange-50 dark:bg-orange-950/40 text-[#EF7F2E]' }}">
                                    @if ($role->icon_image_url)
                                        <img src="{{ $role->icon_image_url }}" alt="{{ $role->title }}" class="w-7 h-7 object-contain">
                                    @elseif (($role->icon ?? '') === 'academic-cap')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                    @elseif (($role->icon ?? '') === 'user-group')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    @elseif (($role->icon ?? '') === 'gift')
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V4a2 2 0 112 2h-2zm0 0V4a2 2 0 10-2 2h2m0 0v13m0 0h6a2 2 0 002-2V9a2 2 0 00-2-2h-6m0 13H6a2 2 0 01-2-2V9a2 2 0 012-2h6"/></svg>
                                    @else
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                    @endif
                                </div>

                                @if (!empty($role->badge))
                                    <span class="inline-block self-start text-[11px] font-bold uppercase tracking-wider {{ $isGreen ? 'text-[#2AAC59]' : 'text-[#EF7F2E]' }} mb-1.5">
                                        {{ $role->badge }}
                                    </span>
                                @endif

                                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white mb-2 leading-snug">
                                    {{ $role->title }}
                                </h3>

                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed flex-1">
                                    {{ $role->description }}
                                </p>

                                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-800/80">
                                    <button
                                        type="button"
                                        @click="openApplyModal('{{ addslashes($role->title) }}')"
                                        class="inline-flex items-center gap-1.5 text-xs font-bold {{ $isGreen ? 'text-[#2AAC59] hover:text-[#23924b]' : 'text-[#EF7F2E] hover:text-[#d96b1d]' }} transition-colors cursor-pointer"
                                    >
                                        <span>Apply for this role</span>
                                        <span>&rarr;</span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Centered CTA Button -->
                    <div class="mt-10 sm:mt-12 text-center">
                        <button
                            type="button"
                            @click="openApplyModal()"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm hover:shadow transition-all cursor-pointer"
                        >
                            <span>{{ $settings?->roles_button_label ?: 'Become a volunteer' }}</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>
            </section>
        @endif

        {{-- SECTION 4: REQUIREMENTS & BENEFITS --}}
        @if ($settings?->req_is_active ?? true)
            <section id="requirements-benefits" class="py-12 sm:py-16 lg:py-20 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Section Header -->
                    <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/70 text-[#EF7F2E] dark:bg-orange-950/40 dark:text-orange-400 mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $settings?->req_kicker ?: 'REQUIREMENTS & BENEFITS' }}</span>
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                            {{ $settings?->req_title ?: 'Requirements & Benefits' }}
                        </h2>
                    </div>

                    <!-- 2-Card Layout -->
                    @php
                        $reqList = $settings?->requirements_list;
                        if (empty($reqList) || !is_array($reqList)) {
                            $reqList = [
                                'Interest in education or child development.',
                                'Willingness to work with children with special needs.',
                                'Minimum 4 hours per week (flexible).',
                            ];
                        }

                        $benList = $settings?->benefits_list;
                        if (empty($benList) || !is_array($benList)) {
                            $benList = [
                                'Certificate of participation.',
                                'Experience in inclusive education.',
                                'Chance to make meaningful impact.',
                            ];
                        }
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 max-w-4xl mx-auto">
                        <!-- Left Card: Requirements -->
                        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                            <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center bg-orange-50 dark:bg-orange-950/40 text-[#EF7F2E]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">
                                {{ $settings?->requirements_title ?: 'Requirements' }}
                            </h3>
                            <ul class="space-y-3">
                                @foreach ($reqList as $item)
                                    <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        <svg class="w-4 h-4 text-[#EF7F2E] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ is_array($item) ? ($item['item'] ?? '') : $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Right Card: Benefits -->
                        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-sm">
                            <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center bg-emerald-50 dark:bg-emerald-950/40 text-[#2AAC59]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-4">
                                {{ $settings?->benefits_title ?: 'Benefits' }}
                            </h3>
                            <ul class="space-y-3">
                                @foreach ($benList as $item)
                                    <li class="flex items-start gap-3 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        <svg class="w-4 h-4 text-[#2AAC59] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ is_array($item) ? ($item['item'] ?? '') : $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <!-- Centered CTA Button -->
                    <div class="mt-10 sm:mt-12 text-center">
                        <button
                            type="button"
                            @click="openApplyModal()"
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm hover:shadow transition-all cursor-pointer"
                        >
                            <span>{{ $settings?->req_button_label ?: 'Become a volunteer' }}</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>
            </section>
        @endif

        {{-- SECTION 5: APPLY CALLOUT BANNER --}}
        <section id="apply" class="py-14 sm:py-20 bg-orange-50/70 dark:bg-slate-900 border-t border-orange-100 dark:border-slate-800 transition-colors">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-400 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                    <span>READY TO MAKE A DIFFERENCE?</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    Join Our Volunteer Family Today
                </h2>
                <p class="mt-2.5 text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                    Your time, empathy, and skills can brighten the future of hundreds of children across Gilgit-Baltistan. Submit your application in just two minutes.
                </p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-4">
                    <button
                        type="button"
                        @click="openApplyModal()"
                        class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-md hover:shadow-lg transition-all text-xs sm:text-sm cursor-pointer"
                    >
                        <span>Fill Volunteer Application Form</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- ======================================================== -->
    <!-- VOLUNTEER APPLICATION MODAL (Alpine.js)                  -->
    <!-- ======================================================== -->
    <div
        x-show="applyModalOpen"
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="apply-modal-title"
        role="dialog"
        aria-modal="true"
        @keydown.escape.window="closeApplyModal()"
    >
        <!-- Backdrop with Blur -->
        <div
            x-show="applyModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm transition-opacity"
            @click="closeApplyModal()"
        ></div>

        <!-- Modal Dialog Positioning -->
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-6">
            <div
                x-show="applyModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl"
                @click.stop
            >
                <!-- Modal Header -->
                <div class="px-6 pt-6 pb-4 sm:px-8 sm:pt-7 border-b border-slate-100 dark:border-slate-800 flex items-start justify-between">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-orange-100/80 text-[#EF7F2E] dark:bg-orange-950/50 dark:text-orange-400 mb-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>APPLY TODAY</span>
                        </span>
                        <h3 id="apply-modal-title" class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white">
                            Become a Volunteer
                        </h3>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                            Fill in your details below. Our volunteer coordination team will review your application and reach out for orientation.
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="closeApplyModal()"
                        class="rounded-xl p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                        aria-label="Close"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Modal Body with Form -->
                <div class="px-6 py-6 sm:px-8 max-h-[72vh] overflow-y-auto">
                    <!-- Validation Errors Alert -->
                    @if ($errors->any())
                        <div class="mb-5 p-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300 text-xs sm:text-sm space-y-1">
                            <p class="font-bold">Please correct the following errors:</p>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('volunteer.apply') }}" method="POST" class="space-y-4">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Full Name -->
                            <div>
                                <label for="modal_full_name" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                    Full Name <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="modal_full_name"
                                    name="full_name"
                                    value="{{ old('full_name') }}"
                                    required
                                    placeholder="e.g. Fatima Zahra"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                                >
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="modal_email" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                    Email Address <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="modal_email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="name@example.com"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Phone -->
                            <div>
                                <label for="modal_phone" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                    Phone / WhatsApp <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="tel"
                                    id="modal_phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    required
                                    placeholder="+92 300 1234567"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                                >
                            </div>

                            <!-- City -->
                            <div>
                                <label for="modal_city" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                    City / District
                                </label>
                                <input
                                    type="text"
                                    id="modal_city"
                                    name="city"
                                    value="{{ old('city') }}"
                                    placeholder="e.g. Gilgit, Jutial, Danyore"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Preferred Role -->
                            <div>
                                <label for="modal_preferred_role" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                    Preferred Role / Area
                                </label>
                                <select
                                    id="modal_preferred_role"
                                    name="preferred_role"
                                    x-model="selectedRole"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                                >
                                    <option value="">Select an area (optional)</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->title }}">{{ $role->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Weekly Hours Availability -->
                            <div>
                                <label for="modal_hours_per_week" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                    Weekly Time Commitment
                                </label>
                                <select
                                    id="modal_hours_per_week"
                                    name="hours_per_week"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                                >
                                    <option value="4-6 hours / week" {{ old('hours_per_week') === '4-6 hours / week' ? 'selected' : '' }}>4 – 6 hours / week</option>
                                    <option value="6-10 hours / week" {{ old('hours_per_week') === '6-10 hours / week' ? 'selected' : '' }}>6 – 10 hours / week</option>
                                    <option value="10+ hours / week" {{ old('hours_per_week') === '10+ hours / week' ? 'selected' : '' }}>10+ hours / week (Full Commitment)</option>
                                    <option value="Flexible / Weekends only" {{ old('hours_per_week') === 'Flexible / Weekends only' ? 'selected' : '' }}>Flexible / Weekends only</option>
                                </select>
                            </div>
                        </div>

                        <!-- Motivation / Background -->
                        <div>
                            <label for="modal_motivation" class="block text-xs sm:text-sm font-semibold text-slate-900 dark:text-white mb-1">
                                Why would you like to volunteer with MFF? (Optional)
                            </label>
                            <textarea
                                id="modal_motivation"
                                name="motivation"
                                rows="3"
                                placeholder="Tell us briefly about your skills, prior volunteer experience, or what motivates you..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-900 dark:text-white text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/40 focus:border-[#EF7F2E]"
                            >{{ old('motivation') }}</textarea>
                        </div>

                        <!-- Cloudflare Turnstile (automatically skipped on local) -->
                        @if ($isTurnstileActive && filled($turnstileSiteKey))
                            <div class="pt-1">
                                <div class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}" data-theme="auto"></div>
                                @error('turnstile')
                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800">
                            <button
                                type="button"
                                @click="closeApplyModal()"
                                class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm hover:shadow transition-all text-xs sm:text-sm cursor-pointer"
                            >
                                <span>Submit Volunteer Application</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
