@php
    $statsSectionActive = $siteSettings?->stats_section_is_active ?? true;
    $rawStats = $siteSettings?->stats ?? [];

    if (empty($rawStats) || !is_array($rawStats) || count($rawStats) === 0) {
        $rawStats = [
            [
                'label' => 'Classrooms',
                'value' => '30 +',
                'icon' => 'building',
                'icon_color' => '#EF7F2E',
                'card_theme_color' => '#EF7F2E',
                'card_bg_color' => '#ffffff',
                'is_active' => true,
            ],
            [
                'label' => 'Alumni',
                'value' => '900 +',
                'icon' => 'graduation-cap',
                'icon_color' => '#2AAC59',
                'card_theme_color' => '#2AAC59',
                'card_bg_color' => '#ffffff',
                'is_active' => true,
            ],
            [
                'label' => 'Teachers',
                'value' => '40+',
                'icon' => 'teachers',
                'icon_color' => '#EF7F2E',
                'card_theme_color' => '#EF7F2E',
                'card_bg_color' => '#ffffff',
                'is_active' => true,
            ],
            [
                'label' => 'Students',
                'value' => '700+',
                'icon' => 'students',
                'icon_color' => '#2AAC59',
                'card_theme_color' => '#2AAC59',
                'card_bg_color' => '#ffffff',
                'is_active' => true,
            ],
        ];
    }

    $activeStats = collect($rawStats)
        ->filter(fn ($item) => (bool) ($item['is_active'] ?? true))
        ->values();

    $statCount = $activeStats->count();
    $statsKicker = $siteSettings?->stats_section_kicker ?: 'Statistics';
    $statsTitle = $siteSettings?->stats_section_title ?: 'Some Statistics About MFF';

    // Smart card width for perfectly balanced centered rows (e.g. 4+3 for 7, 3+3 for 6, 4 for 4)
    $cardWidthClasses = match (true) {
        $statCount === 1 => 'w-full sm:w-80',
        $statCount === 2 => 'w-full sm:w-[calc(50%-0.625rem)] lg:w-80',
        $statCount === 3, $statCount === 6 => 'w-full sm:w-[calc(50%-0.625rem)] lg:w-[calc(33.333%-0.834rem)]',
        default => 'w-[calc(50%-0.5rem)] sm:w-[calc(50%-0.625rem)] lg:w-[calc(25%-0.938rem)]',
    };

    $parseValue = function (string $raw): array {
        $raw = trim($raw);
        if (preg_match('/^(.*?)([\d,]+(?:\.\d+)?)(.*)$/', $raw, $matches)) {
            $prefix = $matches[1];
            $numericStr = str_replace(',', '', $matches[2]);
            $number = is_numeric($numericStr) ? (float) $numericStr : 0;
            $suffix = $matches[3];
            $hasComma = str_contains($matches[2], ',');

            return [
                'prefix' => $prefix,
                'target' => $number,
                'suffix' => $suffix,
                'has_comma' => $hasComma,
                'initial' => $prefix . '0' . $suffix,
                'raw' => $raw,
            ];
        }

        return [
            'prefix' => '',
            'target' => 0,
            'suffix' => $raw,
            'has_comma' => false,
            'initial' => $raw,
            'raw' => $raw,
        ];
    };

    $hexToRgba = function (?string $hex, float $alpha = 0.12): string {
        $clean = ltrim($hex ?: '#EF7F2E', '#');
        if (strlen($clean) === 3) {
            $clean = $clean[0].$clean[0].$clean[1].$clean[1].$clean[2].$clean[2];
        }
        if (strlen($clean) === 6) {
            $r = hexdec(substr($clean, 0, 2));
            $g = hexdec(substr($clean, 2, 2));
            $b = hexdec(substr($clean, 4, 2));

            return "rgba({$r}, {$g}, {$b}, {$alpha})";
        }

        return "rgba(239, 127, 46, {$alpha})";
    };
@endphp

@if ($statsSectionActive && $activeStats->isNotEmpty())
    <section id="homepage-statistics" class="relative overflow-hidden py-12 sm:py-16 lg:py-20 bg-gradient-to-b from-[#FDF6EB]/80 via-[#FAF7F2]/50 to-white dark:from-slate-900/90 dark:via-slate-950 dark:to-slate-950 border-b border-slate-200/80 dark:border-slate-800">
        <!-- Subtle Ambient Brand Glows -->
        <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-[#EF7F2E]/[0.07] blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#2AAC59]/[0.07] blur-3xl" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-3">
                @if (filled($statsKicker))
                    <div>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] sm:text-xs font-bold tracking-[0.14em] uppercase bg-orange-100/80 dark:bg-orange-950/60 text-[#D96B1D] dark:text-orange-300 border border-orange-200/80 dark:border-orange-800/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            <span>{{ $statsKicker }}</span>
                        </span>
                    </div>
                @endif

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight font-['Outfit',var(--font-sans)]">
                    {{ $statsTitle }}
                </h2>

                <div class="flex items-center justify-center gap-1.5 pt-0.5" aria-hidden="true">
                    <span class="h-1 w-10 rounded-full bg-[#EF7F2E]"></span>
                    <span class="h-1 w-5 rounded-full bg-[#2AAC59]"></span>
                </div>

                @if (filled($siteSettings?->stats_section_description))
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl mx-auto pt-1 !mb-0">
                        {{ $siteSettings->stats_section_description }}
                    </p>
                @endif
            </div>

            <!-- Centered Symmetrical Metric Cards Grid -->
            <div class="flex flex-wrap justify-center gap-4 sm:gap-5">
                @foreach ($activeStats as $stat)
                    @php
                        $statValueRaw = (string) ($stat['value'] ?? '0');
                        $statLabel = (string) ($stat['label'] ?? '');
                        $statIcon = strtolower((string) ($stat['icon'] ?? 'building'));
                        $themeColor = !empty($stat['card_theme_color']) ? $stat['card_theme_color'] : '#EF7F2E';
                        $iconColor = !empty($stat['icon_color']) ? $stat['icon_color'] : $themeColor;
                        $rawCardBg = trim((string) ($stat['card_bg_color'] ?? ''));
                        $isDefaultWhiteBg = $rawCardBg === '' || in_array(strtolower($rawCardBg), ['#fff', '#ffffff'], true);
                        $parsed = $parseValue($statValueRaw);
                        $iconTintBg = $hexToRgba($iconColor, 0.11);
                        $iconRingColor = $hexToRgba($iconColor, 0.22);
                        $cornerGlow = $hexToRgba($themeColor, 0.12);
                    @endphp

                    <article
                        class="{{ $cardWidthClasses }} group relative overflow-hidden rounded-2xl p-5 sm:p-6 {{ $isDefaultWhiteBg ? 'bg-white dark:bg-slate-900' : '' }} border border-slate-200/85 dark:border-slate-800 shadow-[0_4px_20px_-6px_rgba(15,23,42,0.06)] hover:shadow-[0_18px_36px_-12px_rgba(15,23,42,0.13)] dark:hover:shadow-[0_18px_36px_-12px_rgba(0,0,0,0.45)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between text-left"
                        @if (! $isDefaultWhiteBg) style="background-color: {{ $rawCardBg }};" @endif
                        onmouseenter="this.style.borderColor = '{{ $themeColor }}66'"
                        onmouseleave="this.style.borderColor = ''"
                    >
                        <!-- Crisp Top Accent Bar -->
                        <div
                            class="absolute top-0 inset-x-0 h-[3px] opacity-85 group-hover:opacity-100 transition-opacity"
                            style="background: linear-gradient(90deg, {{ $iconColor }}, {{ $themeColor }});"
                            aria-hidden="true"
                        ></div>

                        <!-- Soft Corner Ambient Glow -->
                        <div
                            class="pointer-events-none absolute -top-10 -right-10 w-28 h-28 rounded-full blur-2xl opacity-60 group-hover:opacity-100 transition-opacity duration-300"
                            style="background: radial-gradient(circle, {{ $cornerGlow }} 0%, transparent 70%);"
                            aria-hidden="true"
                        ></div>

                        <!-- Top Row: Refined Icon Squircle + Subtle Accent Dot -->
                        <div class="relative z-10 flex items-start justify-between gap-3 mb-5">
                            <div
                                class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105"
                                style="background-color: {{ $iconTintBg }}; color: {{ $iconColor }}; box-shadow: inset 0 0 0 1px {{ $iconRingColor }};"
                            >
                                @if ($statIcon === 'building' || $statIcon === 'classrooms' || $statIcon === 'school')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                    </svg>
                                @elseif ($statIcon === 'graduation-cap' || $statIcon === 'alumni' || $statIcon === 'graduates')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                                    </svg>
                                @elseif ($statIcon === 'teachers' || $statIcon === 'teacher' || $statIcon === 'faculty')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                    </svg>
                                @elseif ($statIcon === 'students' || $statIcon === 'children' || $statIcon === 'youth')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                @elseif ($statIcon === 'book-open' || $statIcon === 'books')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                @elseif ($statIcon === 'award' || $statIcon === 'medal')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                    </svg>
                                @elseif ($statIcon === 'heart' || $statIcon === 'care')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                    </svg>
                                @elseif ($statIcon === 'users' || $statIcon === 'community')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                @elseif ($statIcon === 'globe')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253" />
                                    </svg>
                                @elseif ($statIcon === 'trophy')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                                    </svg>
                                @elseif ($statIcon === 'smile')
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                                    </svg>
                                @else
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814" />
                                    </svg>
                                @endif
                            </div>

                            <span
                                class="w-2.5 h-2.5 rounded-full mt-1 opacity-75 group-hover:opacity-100 group-hover:scale-125 transition-all"
                                style="background-color: {{ $themeColor }};"
                                aria-hidden="true"
                            ></span>
                        </div>

                        <!-- Metric Number & Label -->
                        <div class="relative z-10 space-y-2">
                            <div
                                class="font-['Outfit',var(--font-sans)] text-3xl sm:text-[2.2rem] font-extrabold text-slate-900 dark:text-white tracking-tight leading-none tabular-nums"
                                x-data="{
                                    target: {{ (float) $parsed['target'] }},
                                    prefix: '{{ addslashes($parsed['prefix']) }}',
                                    suffix: '{{ addslashes($parsed['suffix']) }}',
                                    hasComma: {{ $parsed['has_comma'] ? 'true' : 'false' }},
                                    display: '{{ addslashes($parsed['initial']) }}',
                                    started: false,
                                    animate() {
                                        if (this.started) return;
                                        this.started = true;
                                        const startVal = 0;
                                        const endVal = this.target;
                                        const duration = 1800;
                                        const startTime = performance.now();
                                        const step = (now) => {
                                            const elapsed = now - startTime;
                                            const progress = Math.min(elapsed / duration, 1);
                                            const easeOut = 1 - Math.pow(1 - progress, 3);
                                            const val = Math.floor(startVal + (endVal - startVal) * easeOut);
                                            const formatted = this.hasComma ? val.toLocaleString() : val;
                                            this.display = this.prefix + formatted + this.suffix;
                                            if (progress < 1) {
                                                requestAnimationFrame(step);
                                            } else {
                                                const finalVal = this.hasComma ? endVal.toLocaleString() : endVal;
                                                this.display = this.prefix + finalVal + this.suffix;
                                            }
                                        };
                                        requestAnimationFrame(step);
                                    },
                                    init() {
                                        if ('IntersectionObserver' in window) {
                                            const io = new IntersectionObserver((entries) => {
                                                if (entries.some((e) => e.isIntersecting)) {
                                                    this.animate();
                                                    io.disconnect();
                                                }
                                            }, { threshold: 0.2 });
                                            io.observe(this.$el);
                                        } else {
                                            this.animate();
                                        }
                                    }
                                }"
                            >
                                <span x-text="display">{{ $parsed['initial'] }}</span>
                            </div>

                            <!-- Expanding Brand Accent Micro-Rule -->
                            <div
                                class="h-0.5 w-7 group-hover:w-12 rounded-full transition-all duration-300"
                                style="background-color: {{ $themeColor }};"
                                aria-hidden="true"
                            ></div>

                            <!-- Card Label -->
                            <p class="text-xs sm:text-[13.5px] font-semibold text-slate-600 dark:text-slate-300 leading-snug !mb-0 capitalize">
                                {{ $statLabel }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
