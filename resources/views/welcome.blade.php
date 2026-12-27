<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-slate-50 dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mehnaz Fatima Foundation (MFF) - Stimulating Lives Through Quality Education & Inclusive Services</title>
    <meta name="description" content="Mehnaz Fatima Foundation (MFF) is an accredited non-profit organization dedicated to inclusive education, special needs rehabilitation, early childhood development, and community empowerment.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($siteSettings?->turnstile_enabled && filled($siteSettings?->turnstile_site_key))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-emerald-600 selection:text-white">
    <!-- Header & Navigation -->
    @include('partials.header')

    <main class="flex-grow">
        @php
            $slides = $sliders ?? rescue(fn () => \App\Models\Slider::query()->active()->ordered()->get(), collect(), false);

            if ($slides->isEmpty()) {
                $slides = collect([
                    (object) [
                        'badge' => 'Empowering Every Child',
                        'badge_icon' => 'heroicon-o-heart',
                        'badge_icon_svg' => '<svg class="w-3.5 h-3.5 text-primary text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>',
                        'title' => 'Inclusive Education for Every Child in Gilgit-Baltistan',
                        'description' => 'The Mehnaz Fatima Foundation is dedicated to providing quality, inclusive education for young children and children with special needs. We believe every child deserves the opportunity to learn, grow, and thrive in their community.',
                        'image_url' => asset('images/slider-1-bg.jpg'),
                        'overlay_style' => 'medium',
                        'primary_button_label' => 'Donate Now',
                        'primary_button_url' => route('donate'),
                        'secondary_button_label' => 'Learn more about our program',
                        'secondary_button_url' => '#programs',
                    ],
                ]);
            }
        @endphp

        <!-- Hero Slider Section (Matches Figma Mockup with Continuous Autoplay) -->
        <section
            x-data="{
                activeSlide: 0,
                totalSlides: {{ $slides->count() }},
                timer: null,
                init() {
                    this.startAutoplay();
                },
                startAutoplay() {
                    if (this.timer) {
                        clearInterval(this.timer);
                    }
                    if (this.totalSlides <= 1) return;
                    this.timer = setInterval(() => {
                        this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    }, 4500);
                },
                nextSlide() {
                    if (this.totalSlides <= 1) return;
                    this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                    this.startAutoplay();
                },
                prevSlide() {
                    if (this.totalSlides <= 1) return;
                    this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides;
                    this.startAutoplay();
                },
                goToSlide(index) {
                    this.activeSlide = index;
                    this.startAutoplay();
                }
            }"
            class="relative w-full overflow-hidden bg-slate-950 min-h-[380px] aspect-[16/10] sm:min-h-[440px] sm:aspect-[16/9] md:min-h-[480px] lg:aspect-[12/5] lg:min-h-[500px] xl:min-h-[560px] max-h-[680px] flex items-end"
        >
            @foreach ($slides as $index => $slide)
                @php
                    $overlayClass = match ($slide->overlay_style ?? 'medium') {
                        'none' => '',
                        'subtle' => 'bg-gradient-to-t from-slate-950/45 via-transparent to-transparent',
                        'dark' => 'bg-gradient-to-t from-slate-950/80 via-slate-950/35 to-slate-950/15',
                        default => 'bg-gradient-to-t from-slate-950/60 via-slate-950/15 to-transparent',
                    };
                @endphp
                <div
                    x-show="activeSlide === {{ $index }}"
                    x-cloak
                    x-transition:enter="transition-opacity ease-out duration-700"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-in duration-500"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="absolute inset-0 flex items-end"
                >
                    <!-- Crisp Full-Resolution Background Image (Native Browser Resampling, Zero Blur) -->
                    <img
                        src="{{ $slide->image_url }}"
                        alt="{{ $slide->title }}"
                        class="absolute inset-0 w-full h-full object-cover object-center select-none"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                        decoding="{{ $loop->first ? 'sync' : 'async' }}"
                        fetchpriority="{{ $loop->first ? 'high' : 'auto' }}"
                    >

                    @if ($overlayClass !== '')
                        <div class="pointer-events-none absolute inset-0 {{ $overlayClass }}"></div>
                    @endif

                    <!-- Caption with Subtle Gradient Background at Lower Third -->
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 pb-8 sm:pb-12 lg:pb-14">
                        <div class="max-w-lg sm:max-w-xl bg-gradient-to-r from-black/50 via-slate-900/30 to-transparent rounded-2xl p-4 sm:p-5.5 space-y-2.5 sm:space-y-3 text-left transition-all duration-300">
                            @if (!empty($slide->badge))
                                <div class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-black/25 backdrop-blur-sm border border-white/20 text-white text-[11px] font-semibold shadow-sm">
                                    <span class="inline-flex shrink-0 w-3.5 h-3.5 items-center justify-center text-[#EF7F2E]">
                                        {!! $slide->badge_icon_svg ?? '<svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>' !!}
                                    </span>
                                    <span class="tracking-wide text-orange-200">{{ $slide->badge }}</span>
                                </div>
                            @endif

                            <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white leading-snug tracking-tight drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)]">
                                {{ $slide->title }}
                            </h1>

                            @if (!empty($slide->description) && trim(strtolower($slide->description)) !== trim(strtolower($slide->title)))
                                <p class="text-xs sm:text-sm text-white/95 font-normal leading-relaxed line-clamp-2 drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)]">
                                    {{ $slide->description }}
                                </p>
                            @endif

                            @if (!empty($slide->primary_button_label) || !empty($slide->secondary_button_label))
                                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-1">
                                    @if (!empty($slide->primary_button_label))
                                        <a
                                            href="{{ $slide->primary_button_url ?: '#donate' }}"
                                            class="inline-flex items-center gap-2 bg-[#EF7F2E] hover:bg-[#D96B1D] !text-white font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow-lg shadow-orange-500/25 hover:shadow-orange-500/40 hover:-translate-y-0.5 transition-all !no-underline"
                                        >
                                            <span>{{ $slide->primary_button_label }}</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </a>
                                    @endif

                                    @if (!empty($slide->secondary_button_label))
                                        <a
                                            href="{{ $slide->secondary_button_url ?: '#programs' }}"
                                            class="inline-flex items-center gap-2 {{ empty($slide->primary_button_label) ? 'bg-[#EF7F2E] hover:bg-[#D96B1D] text-white shadow-lg shadow-orange-500/25' : 'bg-black/25 hover:bg-black/40 text-white border border-white/20' }} font-semibold text-xs sm:text-sm px-5 py-2.5 rounded-xl backdrop-blur-sm hover:-translate-y-0.5 transition-all !no-underline"
                                        >
                                            <span>{{ $slide->secondary_button_label }}</span>
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($slides->count() > 1)
                <!-- Bottom-Right Slider Controls (Dots + Right Arrow) -->
                <div class="absolute bottom-6 right-6 sm:bottom-8 sm:right-10 z-20 flex items-center gap-3">
                    <!-- Pagination Dots -->
                    <div class="flex items-center gap-2">
                        @foreach ($slides as $index => $slide)
                            <button
                                type="button"
                                @click="goToSlide({{ $index }})"
                                class="transition-all duration-300 rounded-full"
                                :class="activeSlide === {{ $index }} ? 'w-7 h-2 bg-[#EF7F2E] shadow-sm shadow-orange-500/50' : 'w-2 h-2 bg-white/40 hover:bg-white/70'"
                                aria-label="Go to slide {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>

                    <!-- Next Slide Arrow Button -->
                    <button
                        type="button"
                        @click="nextSlide()"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/25 text-white hover:text-[#EF7F2E] backdrop-blur-sm border border-white/20 transition-all flex items-center justify-center focus:outline-none"
                        aria-label="Next Slide"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            @endif
        </section>

        <!-- Homepage Statistics Counter Section (Under Slider) -->
        @include('partials.slider-statistics')

        <!-- Educational Programs Feature Grid (Core Pillars & Categories) -->
        <div id="about" class="scroll-mt-24"></div>
        <div id="programs" class="scroll-mt-24"></div>
        <section
            id="beliefs"
            class="py-12 sm:py-16 bg-white dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 transition-colors"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @php
                    $displayCategories = ($programCategories ?? collect());
                @endphp

                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2.5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                        Academic Pillars &amp; Categories
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        We believe in the potential of every child
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl mx-auto">
                        Comprehensive educational, developmental, and inclusive categories tailored to meet the diverse needs of every child in our community.
                    </p>
                </div>

                @if ($displayCategories->isNotEmpty())
                    <!-- Category Cards Grid (Icon-Driven with Distinct MFF Brand Color Themes, No Images) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 sm:gap-8 max-w-5xl mx-auto">
                        @foreach ($displayCategories as $index => $category)
                            @php
                                $isGreen = ($index % 2 === 1);

                                $theme = $isGreen ? [
                                    'name' => 'green',
                                    'primary' => '#2AAC59',
                                    'primaryHover' => '#23924b',
                                    'topBar' => 'from-[#2AAC59] via-[#34D399] to-[#2AAC59]',
                                    'bgGradient' => 'from-emerald-50/70 via-white to-white dark:from-emerald-950/20 dark:via-slate-900 dark:to-slate-900',
                                    'cardBorder' => 'border-emerald-200/90 dark:border-emerald-900/50 hover:border-[#2AAC59] dark:hover:border-emerald-500',
                                    'cardShadow' => 'hover:shadow-2xl hover:shadow-emerald-500/15',
                                    'iconBg' => 'bg-gradient-to-br from-[#2AAC59] to-[#1e8a46] text-white shadow-lg shadow-emerald-500/25',
                                    'categoryBadge' => 'bg-emerald-100/90 text-[#2AAC59] dark:bg-emerald-950/80 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800',
                                    'countBadge' => 'bg-emerald-50 text-emerald-900 dark:bg-emerald-950/50 dark:text-emerald-200 border border-emerald-200/70 dark:border-emerald-800/60',
                                    'disciplineText' => 'text-[#2AAC59]',
                                    'titleHover' => 'group-hover:text-[#2AAC59]',
                                    'pill' => 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-emerald-200/80 dark:border-emerald-800/60 hover:border-[#2AAC59]',
                                    'footerText' => 'text-[#2AAC59]',
                                    'btn' => 'bg-[#2AAC59] hover:bg-[#23924b] text-white shadow-md shadow-emerald-500/25 hover:shadow-lg hover:shadow-emerald-500/35',
                                    'highlightBox' => 'bg-emerald-50/80 dark:bg-emerald-950/40 border border-emerald-200/80 dark:border-emerald-800/60 text-emerald-950 dark:text-emerald-200',
                                    'dot' => 'bg-[#2AAC59]',
                                ] : [
                                    'name' => 'orange',
                                    'primary' => '#EF7F2E',
                                    'primaryHover' => '#D96B1D',
                                    'topBar' => 'from-[#EF7F2E] via-[#F59E0B] to-[#EF7F2E]',
                                    'bgGradient' => 'from-orange-50/70 via-white to-white dark:from-orange-950/20 dark:via-slate-900 dark:to-slate-900',
                                    'cardBorder' => 'border-orange-200/90 dark:border-orange-900/50 hover:border-[#EF7F2E] dark:hover:border-orange-500',
                                    'cardShadow' => 'hover:shadow-2xl hover:shadow-orange-500/15',
                                    'iconBg' => 'bg-gradient-to-br from-[#EF7F2E] to-[#D96B1D] text-white shadow-lg shadow-orange-500/25',
                                    'categoryBadge' => 'bg-orange-100/90 text-[#EF7F2E] dark:bg-orange-950/80 dark:text-orange-300 border border-orange-200 dark:border-orange-800',
                                    'countBadge' => 'bg-orange-50 text-orange-900 dark:bg-orange-950/50 dark:text-orange-200 border border-orange-200/70 dark:border-orange-800/60',
                                    'disciplineText' => 'text-[#EF7F2E]',
                                    'titleHover' => 'group-hover:text-[#EF7F2E]',
                                    'pill' => 'bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 border border-orange-200/80 dark:border-orange-800/60 hover:border-[#EF7F2E]',
                                    'footerText' => 'text-[#EF7F2E]',
                                    'btn' => 'bg-[#EF7F2E] hover:bg-[#D96B1D] text-white shadow-md shadow-orange-500/25 hover:shadow-lg hover:shadow-orange-500/35',
                                    'highlightBox' => 'bg-orange-50/80 dark:bg-orange-950/40 border border-orange-200/80 dark:border-orange-800/60 text-orange-950 dark:text-orange-200',
                                    'dot' => 'bg-[#EF7F2E]',
                                ];

                                $progCount = $category->programs->count();
                                $categoryUrl = route('programs.category', $category->slug);
                            @endphp

                            <a
                                href="{{ $categoryUrl }}"
                                class="group relative bg-gradient-to-b {{ $theme['bgGradient'] }} rounded-3xl border-2 {{ $theme['cardBorder'] }} shadow-sm {{ $theme['cardShadow'] }} hover:-translate-y-1.5 transition-all duration-300 overflow-hidden flex flex-col justify-between !no-underline"
                            >
                                <!-- Top Decorative Color Accent Bar -->
                                <div class="h-1.5 w-full bg-gradient-to-r {{ $theme['topBar'] }}"></div>

                                <div class="p-6 sm:p-8 space-y-5">
                                    <!-- Header Row: Category Icon & Program Count -->
                                    <div class="flex items-start justify-between gap-4">
                                        <!-- Category Featured Icon -->
                                        <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl {{ $theme['iconBg'] }} flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:rotate-1 transition-all duration-300">
                                            <x-category-icon :icon="$category->resolved_icon" class="w-8 h-8 sm:w-9 sm:h-9" />
                                        </div>

                                        <!-- Program Count Badge -->
                                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold {{ $theme['countBadge'] }} shadow-2xs">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                            </svg>
                                            <span>{{ $progCount }} {{ Str::plural('Program', $progCount) }}</span>
                                        </span>
                                    </div>

                                    <!-- Discipline Label & Category Title -->
                                    <div class="space-y-1.5 pt-1">
                                        <span class="inline-block text-xs font-bold uppercase tracking-wider {{ $theme['disciplineText'] }}">
                                            Specialized Discipline
                                        </span>
                                        <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight {{ $theme['titleHover'] }} transition-colors leading-tight">
                                            {{ $category->name }}
                                        </h3>
                                    </div>

                                    <!-- Description -->
                                    <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $category->description ?: 'Explore specialized academic and developmental programs tailored under ' . $category->name . '.' }}
                                    </p>
                                </div>

                                <!-- Card Footer CTA -->
                                <div class="px-6 sm:px-8 py-5 border-t border-slate-100 dark:border-slate-800/90 bg-white/70 dark:bg-slate-900/70 flex items-center justify-between gap-4">
                                    <span class="text-xs font-bold {{ $theme['footerText'] }} flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                        <span>View category programs</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </span>
                                    <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-white px-5 py-2.5 rounded-xl {{ $theme['btn'] }} transition-all duration-200 shrink-0">
                                        <span>View Programs</span>
                                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <!-- Fallback Static Categories & Pillars (When No Database Records Exist) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6 sm:gap-8 max-w-5xl mx-auto">
                        <!-- Orange Card: Inclusive Education -->
                        <a
                            href="{{ route('programs.index') }}"
                            class="group relative bg-gradient-to-b from-orange-50/70 via-white to-white dark:from-orange-950/20 dark:via-slate-900 dark:to-slate-900 rounded-3xl border-2 border-orange-200/90 dark:border-orange-900/50 hover:border-[#EF7F2E] dark:hover:border-orange-500 shadow-sm hover:shadow-2xl hover:shadow-orange-500/15 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden flex flex-col justify-between !no-underline"
                        >
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#F59E0B] to-[#EF7F2E]"></div>
                            <div class="p-6 sm:p-8 space-y-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl bg-gradient-to-br from-[#EF7F2E] to-[#D96B1D] text-white shadow-lg shadow-orange-500/25 flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:rotate-1 transition-all duration-300">
                                        <x-category-icon icon="education" class="w-8 h-8 sm:w-9 sm:h-9" />
                                    </div>
                                </div>
                                <div class="space-y-1.5 pt-1">
                                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#EF7F2E]">
                                        Specialized Discipline
                                    </span>
                                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight group-hover:text-[#EF7F2E] transition-colors leading-tight">
                                        Inclusive Education
                                    </h3>
                                </div>
                                <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-300 leading-relaxed">
                                    Comprehensive inclusive schooling from early childhood through secondary levels, nurturing every learner to achieve their full potential.
                                </p>
                            </div>
                            <div class="px-6 sm:px-8 py-5 border-t border-slate-100 dark:border-slate-800/90 bg-white/70 dark:bg-slate-900/70 flex items-center justify-between gap-4">
                                <span class="text-xs font-bold text-[#EF7F2E] flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                    <span>Explore programs</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                                </span>
                                <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-white px-5 py-2.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] shadow-md shadow-orange-500/25 transition-all">
                                    <span>View Programs</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </span>
                            </div>
                        </a>

                        <!-- Green Card: Rehabilitation & Inclusive Care -->
                        <a
                            href="{{ route('programs.index') }}"
                            class="group relative bg-gradient-to-b from-emerald-50/70 via-white to-white dark:from-emerald-950/20 dark:via-slate-900 dark:to-slate-900 rounded-3xl border-2 border-emerald-200/90 dark:border-emerald-900/50 hover:border-[#2AAC59] dark:hover:border-emerald-500 shadow-sm hover:shadow-2xl hover:shadow-emerald-500/15 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden flex flex-col justify-between !no-underline"
                        >
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#2AAC59] via-[#34D399] to-[#2AAC59]"></div>
                            <div class="p-6 sm:p-8 space-y-5">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl bg-gradient-to-br from-[#2AAC59] to-[#1e8a46] text-white shadow-lg shadow-emerald-500/25 flex items-center justify-center shrink-0 group-hover:scale-105 group-hover:rotate-1 transition-all duration-300">
                                        <x-category-icon icon="rehabilitation" class="w-8 h-8 sm:w-9 sm:h-9" />
                                    </div>
                                </div>
                                <div class="space-y-1.5 pt-1">
                                    <span class="inline-block text-xs font-bold uppercase tracking-wider text-[#2AAC59]">
                                        Specialized Discipline
                                    </span>
                                    <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight group-hover:text-[#2AAC59] transition-colors leading-tight">
                                        Rehabilitation &amp; Care
                                    </h3>
                                </div>
                                <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-300 leading-relaxed">
                                    Specialized pediatric therapy, behavioral rehabilitation, and assistive support empowering children with special needs.
                                </p>
                            </div>
                            <div class="px-6 sm:px-8 py-5 border-t border-slate-100 dark:border-slate-800/90 bg-white/70 dark:bg-slate-900/70 flex items-center justify-between gap-4">
                                <span class="text-xs font-bold text-[#2AAC59] flex items-center gap-1 group-hover:translate-x-0.5 transition-transform">
                                    <span>Explore programs</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" /></svg>
                                </span>
                                <span class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-white px-5 py-2.5 rounded-xl bg-[#2AAC59] hover:bg-[#23924b] shadow-md shadow-emerald-500/25 transition-all">
                                    <span>View Programs</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Our Impact Section -->
        <section id="impact" class="py-10 sm:py-14 bg-slate-50 dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $siteSettings?->impact_title ?: 'Our Impact' }}
                    </h2>
                    @if ($siteSettings?->impact_subtitle)
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl mx-auto">
                            {{ $siteSettings->impact_subtitle }}
                        </p>
                    @endif
                </div>

                @php
                    $displayMetrics = ($impactMetrics ?? collect())->isNotEmpty()
                        ? $impactMetrics
                        : (!empty($siteSettings?->impact_metrics)
                            ? collect($siteSettings->impact_metrics)->filter(fn($m) => $m['is_active'] ?? true)
                            : collect([
                                ['title' => 'Students Served', 'value' => '500+', 'description' => 'Children receiving quality education', 'icon' => 'users', 'color' => 'orange'],
                                ['title' => 'Graduates', 'value' => '250+', 'description' => 'Successfully completed Programs', 'icon' => 'certificate', 'color' => 'green'],
                                ['title' => 'Special Needs', 'value' => '50+', 'description' => 'Inclusive education support', 'icon' => 'heart', 'color' => 'orange'],
                                ['title' => 'Years of Excellence', 'value' => '15+', 'description' => 'Serving the community since 2008', 'icon' => 'award', 'color' => 'green'],
                                ['title' => 'Success Rate', 'value' => '95%', 'description' => 'Students showing improvement', 'icon' => 'trending-up', 'color' => 'orange'],
                                ['title' => 'Locations', 'value' => '3', 'description' => 'Across Gilgit-Baltistan', 'icon' => 'map-pin', 'color' => 'green'],
                            ]));
                @endphp

                <!-- 6 Impact Metric Cards (MFF Theme Colors: Orange #EF7F2E & Green #2AAC59) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                    @foreach ($displayMetrics as $metric)
                        @php
                            $metricTitle = is_array($metric) ? ($metric['title'] ?? '') : $metric->title;
                            $metricValue = is_array($metric) ? ($metric['value'] ?? '') : $metric->value;
                            $metricDescription = is_array($metric) ? ($metric['description'] ?? '') : $metric->description;
                            $metricColor = is_array($metric) ? ($metric['color'] ?? 'orange') : $metric->color;
                            $metricIcon = is_array($metric) ? ($metric['icon'] ?? 'users') : $metric->icon;

                            $isGreen = $metricColor === 'green';
                            $colorHex = $isGreen ? '#2AAC59' : '#EF7F2E';
                            $hoverBorderClass = $isGreen ? 'hover:border-[#2AAC59]/40' : 'hover:border-[#EF7F2E]/40';
                            $icon = strtolower($metricIcon ?? 'users');
                        @endphp
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-6 sm:p-7 shadow-xs border border-slate-200/80 dark:border-slate-800 {{ $hoverBorderClass }} transition-all duration-200 hover:-translate-y-0.5">
                            <div class="grid grid-cols-[4.5rem_1fr] items-center gap-x-3 gap-y-3.5">
                                <div class="flex items-center" style="color: {{ $colorHex }};">
                                    @if ($icon === 'users')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    @elseif ($icon === 'certificate')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="14" x="3" y="4" rx="2" />
                                            <circle cx="15" cy="11" r="2.5" />
                                            <path d="m13.5 13.5-1.5 4.5 3-1.5 3 1.5-1.5-4.5" />
                                            <path d="M7 8h4" />
                                            <path d="M7 12h4" />
                                        </svg>
                                    @elseif ($icon === 'heart')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    @elseif ($icon === 'award')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" />
                                            <path d="m8.21 13.89-1.21 6.11 5-3 5 3-1.21-6.11" />
                                            <path d="m9.5 9 1.5 1.5 3.5-3.5" />
                                        </svg>
                                    @elseif ($icon === 'trending-up' || $icon === 'trend')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="18" height="18" x="3" y="3" rx="4" />
                                            <path d="m7 15 4-4 3 3 4-4" />
                                            <path d="M14 10h4v4" />
                                        </svg>
                                    @elseif ($icon === 'map-pin' || $icon === 'location')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                    @elseif ($icon === 'book-open')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                        </svg>
                                    @elseif ($icon === 'academic-cap')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                        </svg>
                                    @elseif ($icon === 'building')
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect width="16" height="20" x="4" y="2" rx="2" ry="2" />
                                            <path d="M9 22v-4h6v4" />
                                            <path d="M8 6h.01" />
                                            <path d="M16 6h.01" />
                                            <path d="M12 6h.01" />
                                            <path d="M12 10h.01" />
                                            <path d="M12 14h.01" />
                                            <path d="M16 10h.01" />
                                            <path d="M16 14h.01" />
                                            <path d="M8 10h.01" />
                                            <path d="M8 14h.01" />
                                        </svg>
                                    @else
                                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white leading-tight">
                                    {{ $metricTitle }}
                                </h3>
                                <div class="text-2xl sm:text-3xl font-extrabold leading-none" style="color: {{ $colorHex }};">
                                    {{ $metricValue }}
                                </div>
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-snug">
                                    {{ $metricDescription }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($siteSettings?->impact_footer_text)
                    <!-- Optional Closing Paragraph / Note -->
                    <div class="text-center max-w-3xl mx-auto mt-8 sm:mt-10">
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            {{ $siteSettings->impact_footer_text }}
                        </p>
                    </div>
                @endif
            </div>
        </section>

        <!-- Stories of Impact Carousel Section -->
        <section id="stories-of-impact" class="py-10 sm:py-14 bg-[#EF7F2E] relative overflow-hidden transition-colors">
            @php
                $displayStories = ($impactStories ?? collect())->isNotEmpty()
                    ? $impactStories
                    : collect([
                        (object) [
                            'id' => 1,
                            'title' => 'Transforming Lives Through Education',
                            'quote' => "Thanks to the Mehnaz Fatima Foundation, my daughter Ayesha, who has special needs, now reads, writes, and participates confidently in class activities. The foundation's inclusive approach has given her the tools to succeed and dream bigger.",
                            'author_name' => 'Amina Fatima',
                            'author_role' => 'Parent, Gilgit',
                            'avatar_url' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=160&h=160&q=80',
                            'stats' => [
                                ['value' => '100%', 'label' => 'Attendance Rate', 'color' => 'green'],
                                ['value' => '85%', 'label' => 'Skill improvement', 'color' => 'teal'],
                                ['value' => '85%', 'label' => 'Parent Satisfaction', 'color' => 'orange'],
                                ['value' => '75%', 'label' => 'Continue education', 'color' => 'amber'],
                            ],
                        ],
                        (object) [
                            'id' => 2,
                            'title' => 'Breaking Barriers from the Start',
                            'quote' => 'Seeing my son with developmental delays learn alongside his peers with warmth and specialized therapy changed our entire outlook. The early intervention center gave us hope and gave Ali a joyful childhood.',
                            'author_name' => 'Muhammad Raza',
                            'author_role' => 'Parent, Skardu',
                            'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=160&h=160&q=80',
                            'stats' => [
                                ['value' => '95%', 'label' => 'Speech Progress', 'color' => 'green'],
                                ['value' => '90%', 'label' => 'Social Inclusion', 'color' => 'teal'],
                                ['value' => '100%', 'label' => 'Regular Therapy', 'color' => 'orange'],
                                ['value' => '80%', 'label' => 'Early Literacy', 'color' => 'amber'],
                            ],
                        ],
                        (object) [
                            'id' => 3,
                            'title' => 'Empowering Independence and Dignity',
                            'quote' => 'The specialized vocational training and physical therapy provided by Mehnaz Fatima Foundation helped our students develop practical life skills, self-reliance, and confidence for a dignified future.',
                            'author_name' => 'Samina Baig',
                            'author_role' => 'Educator & Therapist, Hunza',
                            'avatar_url' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=160&h=160&q=80',
                            'stats' => [
                                ['value' => '92%', 'label' => 'Graduation Rate', 'color' => 'green'],
                                ['value' => '88%', 'label' => 'Confident Learning', 'color' => 'teal'],
                                ['value' => '500+', 'label' => 'Hours of Care', 'color' => 'orange'],
                                ['value' => '100%', 'label' => 'Inclusive Support', 'color' => 'amber'],
                            ],
                        ],
                    ]);
            @endphp
            <div
                x-data="{
                    current: 0,
                    total: {{ $displayStories->count() }},
                    modalOpen: false,
                    modalIndex: 0,
                    next() {
                        this.current = (this.current + 1) % this.total;
                    },
                    prev() {
                        this.current = (this.current - 1 + this.total) % this.total;
                    },
                    goTo(index) {
                        this.current = index;
                    },
                    openModal(index) {
                        this.modalIndex = index;
                        this.modalOpen = true;
                    },
                    closeModal() {
                        this.modalOpen = false;
                    }
                }"
                @keydown.escape.window="if (modalOpen) closeModal()"
                class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8"
            >
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white tracking-tight">
                        {{ $siteSettings?->stories_title ?: 'Stories of Impact' }}
                    </h2>
                    <p class="text-sm sm:text-base text-white font-medium leading-relaxed max-w-2xl mx-auto">
                        {{ $siteSettings?->stories_subtitle ?: 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.' }}
                    </p>
                </div>

                <!-- Story Cards Carousel -->
                <div class="relative">
                    @foreach ($displayStories as $index => $story)
                        @php
                            $storyQuote = trim((string) ($story->quote ?? ''));
                            $storyPlainText = trim(html_entity_decode(strip_tags($storyQuote), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                            $storyHasRichHtml = $storyQuote !== strip_tags($storyQuote);
                            $storyHasComplexBlocks = $storyHasRichHtml && (bool) preg_match('/<(ul|ol|table|img|h[1-6]|blockquote|hr|details)\b/i', $storyQuote);
                            $isLongImpactStory = mb_strlen($storyPlainText) > 220 || $storyHasComplexBlocks;
                        @endphp
                        <article
                            x-show="current === {{ $index }}"
                            @if ($index > 0) x-cloak @endif
                            x-transition:enter="transition ease-out duration-300 transform"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="group bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-white/25 dark:border-slate-800 overflow-hidden flex flex-col"
                        >
                            <!-- Top Brand Accent Bar -->
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#FFB82E] via-[#EF7F2E] to-[#2AAC59]"></div>

                            <!-- Card Main Body -->
                            <div class="p-6 sm:p-8 lg:p-10">
                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                                    <!-- Left: Testimonial-Style Quote Header & Narrative -->
                                    <div class="lg:col-span-7 flex flex-col">
                                        <!-- Quote Badge & Headline -->
                                        <div class="flex items-start gap-3.5 mb-5">
                                            <span
                                                class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] inline-flex items-center justify-center shrink-0 ring-1 ring-[#EF7F2E]/15 mt-0.5"
                                                aria-hidden="true"
                                            >
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                                    <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                                    <span>Community Voice</span>
                                                </span>
                                                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mt-0.5 mb-0">
                                                    {{ $story->title }}
                                                </h3>
                                            </div>
                                        </div>

                                        <!-- Story Quote / Rich Content -->
                                        <blockquote class="mb-0">
                                            @if ($storyHasRichHtml)
                                                <div class="page-rich-content !text-sm sm:!text-[15px] !leading-7 text-slate-700 dark:text-slate-200 font-normal [&>p]:mb-2 [&>p:last-child]:mb-0 {{ $isLongImpactStory ? 'line-clamp-4' : '' }}">
                                                    {!! $storyQuote !!}
                                                </div>
                                            @else
                                                <p class="text-sm sm:text-[15px] text-slate-700 dark:text-slate-200 leading-7 font-normal mb-0 {{ $isLongImpactStory ? 'line-clamp-4' : '' }}">
                                                    &ldquo;{{ $storyQuote }}&rdquo;
                                                </p>
                                            @endif
                                        </blockquote>

                                        @if ($isLongImpactStory)
                                            <div class="mt-4 pt-1">
                                                <button
                                                    type="button"
                                                    @click="openModal({{ $index }})"
                                                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors cursor-pointer focus:outline-hidden"
                                                >
                                                    <span>Read full story</span>
                                                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                                    </svg>
                                                </button>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Right: 2x2 Measurable Stat Cards -->
                                    <div class="lg:col-span-5 grid grid-cols-2 gap-3 sm:gap-4">
                                        @foreach (($story->stats ?? []) as $stat)
                                            @php
                                                $color = $stat['color'] ?? 'green';
                                                $colorClasses = match ($color) {
                                                    'orange' => [
                                                        'bg' => 'bg-orange-50/90 dark:bg-orange-950/40 border-orange-100/80 dark:border-orange-900/40',
                                                        'val' => 'text-[#EF7F2E]',
                                                    ],
                                                    'teal' => [
                                                        'bg' => 'bg-teal-50/90 dark:bg-teal-950/40 border-teal-100/80 dark:border-teal-900/40',
                                                        'val' => 'text-teal-600 dark:text-teal-400',
                                                    ],
                                                    'amber' => [
                                                        'bg' => 'bg-amber-50/90 dark:bg-amber-950/40 border-amber-100/80 dark:border-amber-900/40',
                                                        'val' => 'text-amber-600 dark:text-amber-400',
                                                    ],
                                                    default => [
                                                        'bg' => 'bg-emerald-50/90 dark:bg-emerald-950/40 border-emerald-100/80 dark:border-emerald-900/40',
                                                        'val' => 'text-[#2AAC59]',
                                                    ],
                                                };
                                            @endphp
                                            <div class="{{ $colorClasses['bg'] }} rounded-2xl p-4 sm:p-5 border flex flex-col justify-center">
                                                <span class="text-2xl sm:text-3xl font-extrabold {{ $colorClasses['val'] }} leading-none">
                                                    {{ $stat['value'] ?? '' }}
                                                </span>
                                                <span class="text-xs font-medium text-slate-700 dark:text-slate-300 mt-2 leading-snug">
                                                    {{ $stat['label'] ?? '' }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial-Style Author Footer Strip -->
                            <div class="mt-auto px-6 sm:px-8 lg:px-10 py-4 bg-[#FAF7F2]/85 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <img
                                        src="{{ $story->avatar_url }}"
                                        alt="{{ $story->author_name }}"
                                        class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ring-white dark:ring-slate-900 border border-[#EF7F2E]/25 bg-orange-50 dark:bg-slate-800 shadow-xs"
                                        loading="lazy"
                                    >
                                    <div class="min-w-0">
                                        <h4 class="text-sm sm:text-[15px] font-bold text-slate-900 dark:text-white leading-snug truncate mb-0">
                                            {{ $story->author_name }}
                                        </h4>
                                        @if ($story->author_role)
                                            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium leading-snug mt-0.5 mb-0 truncate">
                                                {{ $story->author_role }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if ($displayStories->count() > 1)
                                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold text-slate-500 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 shrink-0">
                                        {{ sprintf('%02d / %02d', $index + 1, $displayStories->count()) }}
                                    </span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Full Story Reader Modal -->
                <template x-teleport="body">
                    <div
                        x-show="modalOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-950/65 backdrop-blur-xs"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Full Story of Impact"
                        @click.self="closeModal()"
                    >
                        <div
                            x-show="modalOpen"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                            class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden max-h-[85vh] flex flex-col"
                        >
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] shrink-0"></div>

                            @foreach ($displayStories as $index => $story)
                                @php
                                    $storyQuote = trim((string) ($story->quote ?? ''));
                                    $storyHasRichHtml = $storyQuote !== strip_tags($storyQuote);
                                @endphp
                                <div x-show="modalIndex === {{ $index }}" class="flex flex-col min-h-0 flex-1">
                                    <!-- Modal Header -->
                                    <div class="px-6 sm:px-8 pt-6 pb-4 flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                                        <div class="flex items-start gap-3.5 min-w-0">
                                            <span class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                                    <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z" />
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <span class="block text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                                    Story of Impact
                                                </span>
                                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white leading-snug mt-0.5 mb-0">
                                                    {{ $story->title }}
                                                </h3>
                                            </div>
                                        </div>

                                        <button
                                            type="button"
                                            @click="closeModal()"
                                            class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer shrink-0 focus:outline-hidden"
                                            aria-label="Close story modal"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Modal Scrollable Body -->
                                    <div class="px-6 sm:px-8 py-6 overflow-y-auto space-y-6">
                                        @if ($storyHasRichHtml)
                                            <div class="page-rich-content text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal">
                                                {!! $storyQuote !!}
                                            </div>
                                        @else
                                            <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal whitespace-pre-line mb-0">
                                                &ldquo;{{ $storyQuote }}&rdquo;
                                            </p>
                                        @endif

                                        @if (!empty($story->stats))
                                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                                                @foreach ($story->stats as $stat)
                                                    @php
                                                        $color = $stat['color'] ?? 'green';
                                                        $colorClasses = match ($color) {
                                                            'orange' => [
                                                                'bg' => 'bg-orange-50 dark:bg-orange-950/40 border-orange-100/60 dark:border-orange-900/40',
                                                                'val' => 'text-[#EF7F2E]',
                                                            ],
                                                            'teal' => [
                                                                'bg' => 'bg-teal-50 dark:bg-teal-950/40 border-teal-100/60 dark:border-teal-900/40',
                                                                'val' => 'text-teal-600 dark:text-teal-400',
                                                            ],
                                                            'amber' => [
                                                                'bg' => 'bg-amber-50 dark:bg-amber-950/40 border-amber-100/60 dark:border-amber-900/40',
                                                                'val' => 'text-amber-600 dark:text-amber-400',
                                                            ],
                                                            default => [
                                                                'bg' => 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-100/60 dark:border-emerald-900/40',
                                                                'val' => 'text-[#2AAC59]',
                                                            ],
                                                        };
                                                    @endphp
                                                    <div class="{{ $colorClasses['bg'] }} rounded-2xl p-3.5 border flex flex-col justify-center">
                                                        <span class="text-xl font-extrabold {{ $colorClasses['val'] }} leading-none">
                                                            {{ $stat['value'] ?? '' }}
                                                        </span>
                                                        <span class="text-[11px] font-medium text-slate-700 dark:text-slate-300 mt-1.5 leading-snug">
                                                            {{ $stat['label'] ?? '' }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Modal Author Footer -->
                                    <div class="px-6 sm:px-8 py-4 bg-[#FAF7F2] dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center gap-3.5 shrink-0">
                                        <img
                                            src="{{ $story->avatar_url }}"
                                            alt="{{ $story->author_name }}"
                                            class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ring-white dark:ring-slate-900 border border-[#EF7F2E]/25 bg-orange-50 dark:bg-slate-800"
                                        >
                                        <div class="min-w-0">
                                            <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-snug mb-0">
                                                {{ $story->author_name }}
                                            </h4>
                                            @if ($story->author_role)
                                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium leading-snug mt-0.5 mb-0">
                                                    {{ $story->author_role }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </template>

                @if ($displayStories->count() > 1)
                    <!-- Carousel Pagination Dots & Next Button -->
                    <div class="flex items-center justify-center gap-2.5 pt-6 sm:pt-8">
                        <template x-for="i in total" :key="i">
                            <button
                                type="button"
                                @click="goTo(i - 1)"
                                :class="current === (i - 1) ? 'w-7 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/75'"
                                class="h-2.5 rounded-full transition-all duration-300 focus:outline-none"
                                :aria-label="'Go to story ' + i"
                            ></button>
                        </template>

                        <button
                            type="button"
                            @click="next()"
                            class="w-8 h-8 rounded-full flex items-center justify-center text-white hover:text-slate-950 transition-colors ml-1 focus:outline-none"
                            aria-label="Next story"
                        >
                            <svg class="w-5 h-5 stroke-[2.5]" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>
        </section>

        <!-- Get Involved Section -->
        <section id="involved" class="py-10 sm:py-14 bg-white dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $siteSettings?->involved_title ?: 'Get Involved' }}
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                        {{ $siteSettings?->involved_subtitle ?: 'There are many ways to support our mission and make a meaningful impact in the lives of children in Gilgit-Baltistan. Join us in creating change.' }}
                    </p>
                </div>

                @php
                    $displayInvolvement = ($involvementOpportunities ?? collect())->isNotEmpty()
                        ? $involvementOpportunities
                        : collect([
                            (object) [
                                'title' => 'Donate',
                                'description' => 'Support our mission with one-time or recurring donations. Every contribution makes a difference.',
                                'icon' => 'heart',
                                'theme_style' => 'orange_solid',
                                'bullet_points' => ['One-time Donation', 'Monthly Giving', 'Sponsor a Child'],
                                'button_label' => 'Learn more',
                                'button_url' => '#contact',
                            ],
                            (object) [
                                'title' => 'Volunteer',
                                'description' => "Share your skills and time to directly impact children's lives in our programs.",
                                'icon' => 'users',
                                'theme_style' => 'orange_soft',
                                'bullet_points' => ['Teaching Support', 'Administrative Help', 'Event Organization'],
                                'button_label' => 'Learn more',
                                'button_url' => '#contact',
                            ],
                            (object) [
                                'title' => 'Career Opportunities',
                                'description' => 'Join our team of dedicated professionals working to transform education.',
                                'icon' => 'briefcase',
                                'theme_style' => 'green_soft',
                                'bullet_points' => ['Teaching Positions', 'Administrative Roles', 'Internship Programs'],
                                'button_label' => 'Learn more',
                                'button_url' => url('/careers'),
                            ],
                            (object) [
                                'title' => 'Corporate Partnership',
                                'description' => 'Partner with us to create sustainable impact through corporate social responsibility.',
                                'icon' => 'handshake',
                                'theme_style' => 'amber_soft',
                                'bullet_points' => ['One-time Donation', 'Monthly Giving', 'Sponsor a Child'],
                                'button_label' => 'Learn more',
                                'button_url' => '#contact',
                            ],
                        ]);
                @endphp

                <!-- 4 Action Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($displayInvolvement as $item)
                        @php
                            $style = $item->theme_style ?? 'orange_solid';
                            $icon = $item->icon ?? 'heart';
                            $isSolidOrange = ($style === 'orange_solid');
                            $isGreenSoft = ($style === 'green_soft');
                            $isAmberSoft = ($style === 'amber_soft');
                            $isOrangeSoft = ($style === 'orange_soft' || (!$isSolidOrange && !$isGreenSoft && !$isAmberSoft));

                            if ($isSolidOrange) {
                                $cardClasses = 'bg-[#EF7F2E] text-white shadow-lg shadow-orange-500/15';
                                $iconContainerClasses = 'bg-white/20 border border-white/30 text-white';
                                $titleClasses = 'text-white';
                                $descClasses = 'text-white/90';
                                $bulletDotClasses = 'bg-white';
                                $bulletTextClasses = 'text-white/95';
                                $btnClasses = 'bg-white text-[#2AAC59] hover:bg-slate-50';
                            } elseif ($isGreenSoft) {
                                $cardClasses = 'bg-[#E7ECE8]/50 dark:bg-emerald-950/20 border border-emerald-200/60 dark:border-emerald-900/40 text-slate-900 dark:text-white';
                                $iconContainerClasses = 'bg-emerald-500/15 dark:bg-emerald-500/25 text-[#2AAC59]';
                                $titleClasses = 'text-slate-900 dark:text-white';
                                $descClasses = 'text-slate-600 dark:text-slate-400';
                                $bulletDotClasses = 'bg-[#2AAC59]';
                                $bulletTextClasses = 'text-slate-700 dark:text-slate-300';
                                $btnClasses = 'bg-[#2AAC59] hover:bg-[#23924a] text-white';
                            } elseif ($isAmberSoft) {
                                $cardClasses = 'bg-amber-50/70 dark:bg-amber-950/20 border border-amber-200/60 dark:border-amber-900/40 text-slate-900 dark:text-white';
                                $iconContainerClasses = 'bg-amber-500/15 dark:bg-amber-500/25 text-amber-600 dark:text-amber-400';
                                $titleClasses = 'text-slate-900 dark:text-white';
                                $descClasses = 'text-slate-600 dark:text-slate-400';
                                $bulletDotClasses = 'bg-amber-500';
                                $bulletTextClasses = 'text-slate-700 dark:text-slate-300';
                                $btnClasses = 'bg-amber-500 hover:bg-amber-600 text-white';
                            } else {
                                $cardClasses = 'bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 text-slate-900 dark:text-white';
                                $iconContainerClasses = 'bg-orange-500/10 dark:bg-orange-500/20 text-[#EF7F2E]';
                                $titleClasses = 'text-slate-900 dark:text-white';
                                $descClasses = 'text-slate-600 dark:text-slate-400';
                                $bulletDotClasses = 'bg-[#EF7F2E]';
                                $bulletTextClasses = 'text-slate-700 dark:text-slate-300';
                                $btnClasses = 'bg-[#EF7F2E] hover:bg-[#d96b1d] text-white';
                            }
                        @endphp
                        <div class="{{ $cardClasses }} rounded-2xl p-6 sm:p-7 flex flex-col justify-between transition-all duration-200 hover:-translate-y-1 hover:shadow-xl">
                            <div>
                                <div class="w-12 h-12 rounded-xl {{ $iconContainerClasses }} flex items-center justify-center mb-5">
                                    @if ($icon === 'heart')
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                        </svg>
                                    @elseif ($icon === 'users')
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    @elseif ($icon === 'briefcase')
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                                            <rect width="20" height="14" x="2" y="6" rx="2" />
                                        </svg>
                                    @elseif ($icon === 'handshake')
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m11 17 2 2a1 1 0 0 0 1.4 0l4.3-4.3a1 1 0 0 0 0-1.4l-2-2" />
                                            <path d="m18 10 1.5-1.5a2.1 2.1 0 0 0 0-3v0a2.1 2.1 0 0 0-3 0L15 7" />
                                            <path d="m3 11 4.5-4.5a2.1 2.1 0 0 1 3 0l1 1" />
                                            <path d="m7 15-4.5 4.5a1 1 0 0 0 0 1.4l.6.6a1 1 0 0 0 1.4 0L9 17" />
                                            <path d="m9 11 3 3" />
                                        </svg>
                                    @elseif ($icon === 'book-open')
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                        </svg>
                                    @elseif ($icon === 'academic-cap')
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="text-lg font-bold {{ $titleClasses }} mb-2.5">{{ $item->title }}</h3>
                                <p class="text-xs sm:text-sm {{ $descClasses }} leading-relaxed mb-5">
                                    {{ $item->description }}
                                </p>
                                @if (!empty($item->bullet_points))
                                    <ul class="space-y-2 text-xs sm:text-sm {{ $bulletTextClasses }} font-medium mb-6">
                                        @foreach ($item->bullet_points as $bullet)
                                            <li class="flex items-center gap-2">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $bulletDotClasses }} shrink-0"></span>
                                                <span>{{ $bullet }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                            <a href="{{ $item->button_url ?? '#contact' }}" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold text-center inline-flex items-center justify-center gap-2 {{ $btnClasses }} transition shadow-xs group !no-underline hover:!no-underline">
                                <span class="!no-underline hover:!no-underline">{{ $item->button_label ?: 'Learn more' }}</span>
                                <span class="transition-transform group-hover:translate-x-0.5 !no-underline">&rarr;</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Latest Insights Section (Patron Message & Video Gallery) -->
        <section id="insights" class="py-10 sm:py-14 bg-slate-50 dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 transition-colors" x-data="{ readMoreModal: false, activeVideoModal: null }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $siteSettings?->insights_title ?: 'Latest Insights' }}
                    </h2>
                    @if ($siteSettings?->insights_subtitle)
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                            {{ $siteSettings->insights_subtitle }}
                        </p>
                    @endif
                </div>

                @php
                    $patronTitle = $siteSettings?->insights_patron_title ?: 'Message from the Patron';
                    $patronChannel = $siteSettings?->insights_patron_channel_name ?: 'Mehnaz Fatima Educational Welfare Organization';
                    $patronBody = $siteSettings?->insights_patron_body ?: '<p>As a young boy growing up in a small village in Pakistan, there were few schools to meet my educational needs so my mother started a Montessori School. My mother was also passionate about providing good learning opportunities for students with special needs because her younger sister has Down Syndrome so she started two more schools to meet this need. To accomplish her goals, she needed to spread awareness about the need for adequate education for young children and for children with disabilities. As a result of her efforts, I became interested in how an individual can successfully spread awareness about a cause he or she is passionate about.</p>';
                    $patronFullText = $siteSettings?->insights_patron_full_text ?: "<p>As a young boy growing up in a small village in Pakistan, there were few schools to meet my educational needs so my mother started a Montessori School. My mother was also passionate about providing good learning opportunities for students with special needs because her younger sister has Down Syndrome so she started two more schools to meet this need.</p><p>To accomplish her goals, she needed to spread awareness about the need for adequate education for young children and for children with disabilities. As a result of her efforts, I became interested in how an individual can successfully spread awareness about a cause he or she is passionate about.</p><p>Today, Mehnaz Fatima Foundation continues that legacy across Gilgit-Baltistan—delivering inclusive education, specialized therapies, early childhood care, and vocational training so that every child, regardless of ability, has the foundation to thrive with confidence and dignity.</p>";
                    $patronPosterUrl = $siteSettings?->patron_video_poster_url ?: 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1280&q=80';
                    $patronEmbedUrl = $siteSettings?->patron_embed_url ?: 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1';

                    if (! str_contains($patronBody, '<')) {
                        $patronBody = '<p>' . nl2br(e($patronBody)) . '</p>';
                    }
                    if (! str_contains($patronFullText, '<')) {
                        $patronFullText = '<p>' . nl2br(e($patronFullText)) . '</p>';
                    }

                    $displayInsights = ($latestInsights ?? collect())->isNotEmpty()
                        ? $latestInsights
                        : collect([
                            (object) [
                                'title' => 'Awareness Campaign on Digital Citizenship.',
                                'duration' => '3:05',
                                'thumbnail_url' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=640&q=80',
                                'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                            ],
                            (object) [
                                'title' => 'Sports week day 3, Game on Hai!',
                                'duration' => '4:23',
                                'thumbnail_url' => 'https://images.unsplash.com/photo-1526676037777-05a232554f77?auto=format&fit=crop&w=640&q=80',
                                'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                            ],
                            (object) [
                                'title' => 'Annual Sports Week - 2024',
                                'duration' => '3:38',
                                'thumbnail_url' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=640&q=80',
                                'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                            ],
                            (object) [
                                'title' => 'Eid Milad Un Nabi Celebration at MFF',
                                'duration' => '6:58',
                                'thumbnail_url' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=640&q=80',
                                'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                            ],
                            (object) [
                                'title' => 'Defence Day Celebrations at MFF.',
                                'duration' => '5:14',
                                'thumbnail_url' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=640&q=80',
                                'embed_url' => 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1',
                            ],
                        ]);
                @endphp

                <!-- Featured Patron Message Row -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center mb-10 sm:mb-12">
                    <!-- Video Embed / Player Box -->
                    <div class="lg:col-span-6" x-data="{ isPlaying: false }">
                        <div class="relative aspect-video rounded-2xl overflow-hidden bg-slate-950 shadow-xl border border-slate-200/80 dark:border-slate-800 group">
                            <template x-if="!isPlaying">
                                <div class="relative w-full h-full cursor-pointer" @click="isPlaying = true">
                                    <!-- Video Poster Image -->
                                    <img
                                        src="{{ $patronPosterUrl }}"
                                        alt="{{ $patronTitle }} - {{ $patronChannel }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 brightness-95"
                                    >

                                    <!-- YouTube Top Header Overlay -->
                                    <div class="absolute top-0 inset-x-0 p-3.5 bg-gradient-to-b from-black/80 via-black/40 to-transparent flex items-center justify-between text-white text-xs z-10">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-7 h-7 rounded-full bg-white/20 border border-white/30 flex items-center justify-center font-bold text-[10px] text-white shrink-0">
                                                MFF
                                            </div>
                                            <span class="font-medium truncate drop-shadow-xs">{{ $patronChannel }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 shrink-0 text-white/90 text-[11px]">
                                            <span class="hidden sm:inline-flex items-center gap-1 hover:text-white">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                Watch later
                                            </span>
                                            <span class="inline-flex items-center gap-1 hover:text-white">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                                Share
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Center Red Play Button -->
                                    <div class="absolute inset-0 flex items-center justify-center z-10">
                                        <div class="w-16 h-11 sm:w-18 sm:h-12 bg-[#FF0000] rounded-2xl flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform">
                                            <svg class="w-6 h-6 fill-white ml-0.5" viewBox="0 0 24 24">
                                                <polygon points="5 3 19 12 5 21 5 3" />
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Bottom Left "Watch on YouTube" Ribbon -->
                                    <div class="absolute bottom-3 left-3 px-3 py-1 rounded-md bg-black/80 hover:bg-black text-white text-[11px] font-medium flex items-center gap-1.5 shadow-md z-10">
                                        <span>Watch on</span>
                                        <span class="font-bold text-red-500">YouTube</span>
                                    </div>
                                </div>
                            </template>

                            <template x-if="isPlaying">
                                <iframe
                                    src="{{ $patronEmbedUrl }}"
                                    title="{{ $patronTitle }} - {{ $patronChannel }}"
                                    class="w-full h-full"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            </template>
                        </div>
                    </div>

                    <!-- Patron Message Text -->
                    <div class="lg:col-span-6 space-y-4">
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                            {{ $patronTitle }}
                        </h3>
                        <div class="patron-rich-content text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed font-normal">
                            {!! $patronBody !!}
                        </div>
                        <div class="pt-1">
                            <button
                                type="button"
                                @click="readMoreModal = true"
                                class="text-xs sm:text-sm font-semibold text-[#EF7F2E] hover:text-[#d96b1d] transition-colors inline-flex items-center gap-1 focus:outline-none !no-underline"
                            >
                                <span>Read more</span>
                                <span>&rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Video Gallery Cards Row -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-5 mb-8 sm:mb-10">
                    @foreach ($displayInsights as $item)
                        <div
                            class="group cursor-pointer"
                            @click="activeVideoModal = { title: {{ json_encode($item->title) }}, duration: {{ json_encode($item->duration ?? '') }}, embed_url: {{ json_encode($item->embed_url ?? '') }} }"
                        >
                            <div class="relative aspect-video rounded-xl overflow-hidden bg-slate-900 shadow-xs border border-slate-200/80 dark:border-slate-800 mb-2.5">
                                <img
                                    src="{{ $item->thumbnail_url }}"
                                    alt="{{ $item->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy"
                                >
                                @if (!empty($item->duration))
                                    <span class="absolute bottom-2 right-2 px-1.5 py-0.5 text-[10px] font-bold rounded bg-black/85 text-white tracking-wide">
                                        {{ $item->duration }}
                                    </span>
                                @endif
                                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/35 transition-colors flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-white/95 text-[#EF7F2E] flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                                        <svg class="w-4 h-4 fill-current ml-0.5" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3" /></svg>
                                    </div>
                                </div>
                            </div>
                            <h4 class="text-xs font-semibold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors line-clamp-2 leading-snug">
                                {{ $item->title }}
                            </h4>
                        </div>
                    @endforeach
                </div>

                <!-- Centered "View Gallery" Button (MFF Theme Colors - No Blue) -->
                @php
                    $galleryBtnUrl = filled($siteSettings?->insights_gallery_button_url) && $siteSettings->insights_gallery_button_url !== 'https://www.youtube.com'
                        ? $siteSettings->insights_gallery_button_url
                        : route('videos.index');
                    $isExternalGalleryUrl = (str_starts_with($galleryBtnUrl, 'http://') || str_starts_with($galleryBtnUrl, 'https://')) && ! str_contains($galleryBtnUrl, request()->getHost());
                @endphp
                <div class="text-center">
                    <a
                        href="{{ $galleryBtnUrl }}"
                        @if ($isExternalGalleryUrl) target="_blank" rel="noopener noreferrer" @endif
                        class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-md shadow-orange-500/20 transition-all !no-underline hover:!no-underline"
                    >
                        <span>{{ $siteSettings?->insights_gallery_button_label ?: 'View Gallery' }}</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <!-- Read More Modal for Patron Message (Large Modal with Full Rich Content) -->
                <div
                    x-show="readMoreModal"
                    x-cloak
                    class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-6 lg:p-8 bg-slate-950/75 backdrop-blur-xs"
                    @keydown.escape.window="readMoreModal = false"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                >
                    <div
                        class="bg-white dark:bg-slate-900 rounded-3xl max-w-4xl lg:max-w-5xl w-full max-h-[92vh] flex flex-col shadow-2xl border border-slate-200/90 dark:border-slate-800 overflow-hidden transform transition-all"
                        @click.outside="readMoreModal = false"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-3"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-3"
                    >
                        <!-- Modal Sticky Header -->
                        <div class="flex items-center justify-between px-6 sm:px-8 py-5 border-b border-slate-100 dark:border-slate-800/80 bg-slate-50/70 dark:bg-slate-900/90 backdrop-blur-xs shrink-0">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-2xl bg-[#EF7F2E]/10 dark:bg-[#EF7F2E]/20 text-[#EF7F2E] flex items-center justify-center font-extrabold text-sm shrink-0 border border-[#EF7F2E]/20">
                                    MFF
                                </div>
                                <div>
                                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug">
                                        {{ $patronTitle }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-[#EF7F2E] font-semibold mt-0.5">
                                        {{ $patronChannel }}
                                    </p>
                                </div>
                            </div>
                            <button
                                type="button"
                                @click="readMoreModal = false"
                                class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-900 dark:hover:text-white flex items-center justify-center text-lg font-bold transition-colors focus:outline-none"
                                aria-label="Close modal"
                            >
                                &times;
                            </button>
                        </div>

                        <!-- Modal Scrollable Body with Rich Styles -->
                        <div class="p-6 sm:p-8 lg:p-10 overflow-y-auto grow">
                            <div class="patron-rich-content text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed max-w-none">
                                {!! $patronFullText !!}
                            </div>
                        </div>

                        <!-- Modal Sticky Footer -->
                        <div class="px-6 sm:px-8 py-4 border-t border-slate-100 dark:border-slate-800/80 bg-slate-50/70 dark:bg-slate-900/90 flex items-center justify-between shrink-0">
                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $patronChannel }}
                            </span>
                            <button
                                type="button"
                                @click="readMoreModal = false"
                                class="px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-md shadow-orange-500/20 transition-colors focus:outline-none !no-underline hover:!no-underline"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Video Modal -->
                <div
                    x-show="activeVideoModal !== null"
                    x-cloak
                    class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs"
                    @keydown.escape.window="activeVideoModal = null"
                >
                    <div
                        class="bg-white dark:bg-slate-900 rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4"
                        @click.outside="activeVideoModal = null"
                    >
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100 dark:border-slate-800">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="activeVideoModal?.title"></h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Duration: <span x-text="activeVideoModal?.duration"></span></p>
                            </div>
                            <button
                                type="button"
                                @click="activeVideoModal = null"
                                class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 hover:text-slate-900 dark:hover:text-white flex items-center justify-center text-sm font-bold"
                            >
                                &times;
                            </button>
                        </div>
                        <div class="aspect-video rounded-2xl overflow-hidden bg-slate-950 relative flex items-center justify-center text-white">
                            <template x-if="activeVideoModal">
                                <iframe
                                    :src="activeVideoModal.embed_url"
                                    :title="activeVideoModal.title"
                                    class="w-full h-full"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen
                                ></iframe>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest Updates & Events Section -->
        <section id="updates" class="py-12 sm:py-16 bg-white dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800 transition-colors" x-data="{ activeCategory: 'all' }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $siteSettings?->updates_title ?: 'Latest Updates & Events' }}
                    </h2>
                    @if ($siteSettings?->updates_subtitle)
                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                            {{ $siteSettings->updates_subtitle }}
                        </p>
                    @endif
                </div>

                @php
                    $displayUpdates = ($latestUpdates ?? collect())->isNotEmpty()
                        ? $latestUpdates->take(6)
                        : collect([
                            (object) [
                                'title' => 'Product Achievement Alert',
                                'slug' => 'product-achievement-alert',
                                'category' => 'Achievement',
                                'event_date' => \Carbon\Carbon::parse('2024-10-15'),
                                'formatted_date' => 'Oct 15, 2024',
                                'location' => 'Gilgit, Pakistan',
                                'image_url' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=800&q=80',
                                'excerpt' => 'We are delighted to share that Ayima Ikram (daughter of Ikram Dad), a student of Mehnaz Fatima Foundation, has secured a provisional group-wise position (SSC Science-Computer Science)...',
                                'button_label' => 'Read more',
                            ],
                            (object) [
                                'title' => 'At Mehnaz Fatima Foundation, a Special Session',
                                'slug' => 'at-mehnaz-fatima-foundation-a-special-session',
                                'category' => 'Student Care',
                                'event_date' => \Carbon\Carbon::parse('2024-10-18'),
                                'formatted_date' => 'Oct 18, 2024',
                                'location' => 'Senior Campus, Gilgit',
                                'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80',
                                'excerpt' => 'At Mehnaz Fatima Foundation, a special session was held for senior students, focusing on self-care, body care, emotional well-being, and behavioral changes.',
                                'button_label' => 'Read more',
                            ],
                            (object) [
                                'title' => 'Ms. Jennifer Shield, an Inclusive Education expert',
                                'slug' => 'ms-jennifer-shield-an-inclusive-education-expert',
                                'category' => 'Capacity Building',
                                'event_date' => \Carbon\Carbon::parse('2024-10-22'),
                                'formatted_date' => 'Oct 22, 2024',
                                'location' => 'MFF Training Hall, Gilgit',
                                'image_url' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
                                'excerpt' => "Ms. Jennifer Shield, an Inclusive Education expert from Canada, conducted a three-day session for MFF School's academic and rehabilitation staff.",
                                'button_label' => 'Read more',
                            ],
                        ]);

                    $categories = $displayUpdates->pluck('category')->filter()->unique()->values();
                @endphp

                <!-- Interactive Category Filter Pills (Shown when more than 1 category exists) -->
                @if ($categories->count() > 1)
                    <div class="flex flex-wrap items-center justify-center gap-2 mb-8 sm:mb-10">
                        <button
                            type="button"
                            @click="activeCategory = 'all'"
                            :class="activeCategory === 'all'
                                ? 'bg-[#EF7F2E] text-white shadow-sm font-bold ring-2 ring-[#EF7F2E]/30'
                                : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 font-medium'"
                            class="px-4 py-1.5 rounded-full text-xs transition-all duration-200 focus:outline-none !no-underline cursor-pointer"
                        >
                            All Updates
                        </button>
                        @foreach ($categories as $cat)
                            <button
                                type="button"
                                @click="activeCategory = @js($cat)"
                                :class="activeCategory === @js($cat)
                                    ? 'bg-[#EF7F2E] text-white shadow-sm font-bold ring-2 ring-[#EF7F2E]/30'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 font-medium'"
                                class="px-4 py-1.5 rounded-full text-xs transition-all duration-200 focus:outline-none !no-underline cursor-pointer"
                            >
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- 3-Column Card Grid (Matching Uploaded Design) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach ($displayUpdates as $item)
                        @php
                            $updateUrl = route('updates.show', $item->slug ?? \Illuminate\Support\Str::slug($item->title));
                        @endphp
                        <article
                            x-show="activeCategory === 'all' || activeCategory === @js($item->category)"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            class="bg-white dark:bg-slate-900 rounded-3xl p-5 sm:p-6 shadow-sm hover:shadow-xl border border-slate-200/80 dark:border-slate-800 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group"
                        >
                            <div>
                                <!-- Card Image -->
                                <a href="{{ $updateUrl }}" class="block relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-800 mb-5 !no-underline">
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy"
                                    >
                                    @if (!empty($item->category))
                                        <div class="absolute top-3 left-3 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-black/70 backdrop-blur-xs text-white uppercase tracking-wider shadow-xs">
                                            {{ $item->category }}
                                        </div>
                                    @endif
                                </a>

                                <!-- Card Headline -->
                                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-2 mb-3">
                                    <a href="{{ $updateUrl }}" class="!no-underline hover:!no-underline text-inherit">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                <!-- Card Excerpt -->
                                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3 mb-5">
                                    {{ $item->excerpt }}
                                </p>
                            </div>

                            <!-- Read More Link (Direct Detail Page Navigation, No Modal) -->
                            <div class="pt-2">
                                <a
                                    href="{{ $updateUrl }}"
                                    class="text-xs sm:text-sm font-semibold text-[#EF7F2E] hover:text-[#d96b1d] transition-colors inline-flex items-center gap-1.5 !no-underline hover:!no-underline group/btn"
                                >
                                    <span class="!no-underline">{{ $item->button_label ?: 'Read more' }}</span>
                                    <span class="transition-transform group-hover/btn:translate-x-1 !no-underline">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Centered "View All" Button -->
                <div class="mt-10 sm:mt-12 text-center">
                    <a
                        href="{{ (!empty($siteSettings?->updates_view_all_url) && $siteSettings->updates_view_all_url !== '#') ? (str_starts_with($siteSettings->updates_view_all_url, 'http') ? $siteSettings->updates_view_all_url : url($siteSettings->updates_view_all_url)) : route('updates.index') }}"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-lg hover:shadow-orange-500/30 hover:-translate-y-0.5 transition-all !no-underline group cursor-pointer"
                    >
                        <span>{{ $siteSettings?->updates_view_all_label ?: 'View All News & Events' }}</span>
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Partners & Supporters Slider Section -->
        <section
            id="partners"
            class="py-12 sm:py-16 bg-slate-50 dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 transition-colors overflow-hidden"
            x-data="{
                scrollContainer: null,
                timer: null,
                isPaused: false,
                init() {
                    this.scrollContainer = this.$refs.slider;
                    this.startAutoplay();
                },
                getStep() {
                    if (!this.scrollContainer) return 280;
                    const firstCard = this.scrollContainer.querySelector('.snap-start');
                    if (!firstCard) return 280;
                    const style = window.getComputedStyle(this.scrollContainer);
                    const gap = parseFloat(style.columnGap || style.gap) || 24;
                    return firstCard.offsetWidth + gap;
                },
                startAutoplay() {
                    this.stopAutoplay();
                    this.timer = setInterval(() => {
                        if (!this.isPaused && this.scrollContainer) {
                            this.scrollNext();
                        }
                    }, 3500);
                },
                stopAutoplay() {
                    if (this.timer) {
                        clearInterval(this.timer);
                        this.timer = null;
                    }
                },
                scrollNext() {
                    if (this.scrollContainer) {
                        const step = this.getStep();
                        const maxScroll = this.scrollContainer.scrollWidth - this.scrollContainer.clientWidth;
                        if (this.scrollContainer.scrollLeft >= maxScroll - 10) {
                            this.scrollContainer.scrollTo({ left: 0, behavior: 'smooth' });
                        } else {
                            this.scrollContainer.scrollBy({ left: step, behavior: 'smooth' });
                        }
                    }
                },
                scrollPrev() {
                    if (this.scrollContainer) {
                        const step = this.getStep();
                        if (this.scrollContainer.scrollLeft <= 10) {
                            this.scrollContainer.scrollTo({ left: this.scrollContainer.scrollWidth, behavior: 'smooth' });
                        } else {
                            this.scrollContainer.scrollBy({ left: -step, behavior: 'smooth' });
                        }
                    }
                }
            }"
            @mouseenter="isPaused = true"
            @mouseleave="isPaused = false"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header with Title & Subtitle Matching Uploaded Screenshot -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2.5">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $siteSettings?->partners_title ?: 'Partners & Supporters' }}
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                        {{ $siteSettings?->partners_subtitle ?: "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities." }}
                    </p>
                </div>

                @php
                    $displayPartners = ($partners ?? collect())->isNotEmpty()
                        ? $partners
                        : collect([
                            (object) [
                                'name' => 'HABA',
                                'logo_url' => asset('images/partners/haba.svg'),
                                'website_url' => 'https://www.haba.de',
                            ],
                            (object) [
                                'name' => 'GROUPE all',
                                'logo_url' => asset('images/partners/groupe-all.svg'),
                                'website_url' => 'https://www.groupeall.fr',
                            ],
                            (object) [
                                'name' => 'EVO',
                                'logo_url' => asset('images/partners/evo.svg'),
                                'website_url' => 'https://evo.com',
                            ],
                            (object) [
                                'name' => 'Canéva',
                                'logo_url' => asset('images/partners/caneva.svg'),
                                'website_url' => 'https://caneva.org',
                            ],
                            (object) [
                                'name' => 'IDruide',
                                'logo_url' => asset('images/partners/idruide.svg'),
                                'website_url' => 'https://idruide.com',
                            ],
                        ]);
                @endphp

                <!-- Slider Container with 4 Cards Per View and Generous Arrow Clearance -->
                <div class="relative px-12 sm:px-16 lg:px-20">
                    <!-- Previous Arrow Button -->
                    <button
                        type="button"
                        @click="scrollPrev()"
                        class="flex absolute left-0 sm:left-2 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/90 dark:border-slate-700 shadow-md hover:bg-[#EF7F2E] hover:text-white hover:border-[#EF7F2E] items-center justify-center transition-all duration-200 cursor-pointer focus:outline-none !no-underline"
                        aria-label="Previous Partner"
                    >
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Scrollable Track: Displays 4 cards at a time on desktop (lg) -->
                    <div
                        x-ref="slider"
                        class="flex items-center gap-4 sm:gap-6 overflow-x-auto scroll-smooth py-3 px-0.5 no-scrollbar snap-x snap-mandatory"
                        style="scrollbar-width: none; -ms-overflow-style: none;"
                    >
                        @foreach ($displayPartners as $partner)
                            @php
                                $cardClasses = "snap-start shrink-0 w-[calc((100%-1rem)/2)] min-w-[calc((100%-1rem)/2)] sm:w-[calc((100%-1.5rem)/2)] sm:min-w-[calc((100%-1.5rem)/2)] md:w-[calc((100%-3rem)/3)] md:min-w-[calc((100%-3rem)/3)] lg:w-[calc((100%-4.5rem)/4)] lg:min-w-[calc((100%-4.5rem)/4)] h-28 sm:h-32 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-lg hover:-translate-y-1 hover:border-[#EF7F2E]/40 p-5 sm:p-6 flex items-center justify-center transition-all duration-300 group/card";
                            @endphp

                            @if (!empty($partner->website_url))
                                <a
                                    href="{{ $partner->website_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="{{ $partner->name }}"
                                    class="{{ $cardClasses }} !no-underline"
                                >
                                    <img
                                        src="{{ $partner->logo_url }}"
                                        alt="{{ $partner->name }}"
                                        class="max-h-12 sm:max-h-14 max-w-[82%] object-contain group-hover/card:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                    >
                                </a>
                            @else
                                <div
                                    title="{{ $partner->name }}"
                                    class="{{ $cardClasses }}"
                                >
                                    <img
                                        src="{{ $partner->logo_url }}"
                                        alt="{{ $partner->name }}"
                                        class="max-h-12 sm:max-h-14 max-w-[82%] object-contain group-hover/card:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                    >
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Next Arrow Button -->
                    <button
                        type="button"
                        @click="scrollNext()"
                        class="flex absolute right-0 sm:right-2 top-1/2 -translate-y-1/2 z-20 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/90 dark:border-slate-700 shadow-md hover:bg-[#EF7F2E] hover:text-white hover:border-[#EF7F2E] items-center justify-center transition-all duration-200 cursor-pointer focus:outline-none !no-underline"
                        aria-label="Next Partner"
                    >
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        <!-- Stay Updated on Our Impact (Newsletter Section - Last Section of Homepage) -->
        <section id="newsletter" class="py-16 sm:py-20 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <!-- Section Header Matching Uploaded Design -->
                <div class="space-y-3 mb-8">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $siteSettings?->newsletter_title ?: 'Stay Updated on Our Impact' }}
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto">
                        {{ $siteSettings?->newsletter_subtitle ?: 'Get the latest news about our programs, success stories, and upcoming events. Join our community of supporters making a difference.' }}
                    </p>
                </div>

                <!-- Flash Success Notification -->
                @if (session('newsletter_success'))
                    <div class="max-w-md mx-auto mb-6 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 text-xs sm:text-sm font-semibold flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('newsletter_success') }}</span>
                    </div>
                @endif

                <!-- Subscription Form -->
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="max-w-md mx-auto space-y-4">
                    @csrf
                    <div class="flex flex-col sm:flex-row items-center gap-2.5">
                        <div class="relative w-full">
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Enter your email"
                                required
                                class="w-full px-4 py-3 rounded-xl text-sm bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 border @error('email') border-rose-500 @else border-slate-200 dark:border-slate-700 @enderror focus:outline-none focus:ring-2 focus:ring-[#EF7F2E] focus:border-transparent transition shadow-xs"
                            >
                        </div>
                        <button
                            type="submit"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#d96b1d] shadow-sm shadow-orange-500/20 transition-colors shrink-0 cursor-pointer focus:outline-none !no-underline hover:!no-underline"
                        >
                            {{ $siteSettings?->newsletter_button_label ?: 'Subscribe' }}
                        </button>
                    </div>

                    @error('email')
                        <p class="text-xs text-rose-500 font-medium text-left sm:text-center">{{ $message }}</p>
                    @enderror

                    <!-- Cloudflare Turnstile Integration (if enabled) -->
                    @if ($siteSettings?->turnstile_enabled && filled($siteSettings?->turnstile_site_key))
                        <div class="pt-2 flex flex-col items-center justify-center">
                            <div class="cf-turnstile" data-sitekey="{{ $siteSettings->turnstile_site_key }}" data-theme="auto"></div>
                            @error('cf-turnstile-response')
                                <p class="text-xs text-rose-500 font-medium mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </form>
            </div>
        </section>
    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
