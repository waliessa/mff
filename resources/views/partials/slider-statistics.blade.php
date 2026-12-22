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
                'icon_color' => '#EF7F2E',
                'card_theme_color' => '#EF7F2E',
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
                'icon_color' => '#EF7F2E',
                'card_theme_color' => '#EF7F2E',
                'card_bg_color' => '#ffffff',
                'is_active' => true,
            ],
        ];
    }

    $activeStats = collect($rawStats)
        ->filter(fn ($item) => (bool) ($item['is_active'] ?? true))
        ->values();

    $statsKicker = $siteSettings?->stats_section_kicker ?: 'Statistics';
    $statsTitle = $siteSettings?->stats_section_title ?: 'Some Statistics About MFF';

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
    <section id="homepage-statistics" class="py-10 sm:py-14 bg-white dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header (Aligned & Equal to Sibling Sections: Center, 2xl sm:3xl lg:4xl font-extrabold) -->
            <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
                @if (filled($statsKicker))
                    <div>
                        <span class="text-xs sm:text-sm font-bold tracking-wider text-[#EF7F2E] uppercase inline-block">
                            {{ $statsKicker }}
                        </span>
                    </div>
                @endif
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                    {{ $statsTitle }}
                </h2>
                @if (filled($siteSettings?->stats_section_description))
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl mx-auto">
                        {{ $siteSettings->stats_section_description }}
                    </p>
                @endif
            </div>

            <!-- Statistics Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
                @foreach ($activeStats as $stat)
                    @php
                        $statValueRaw = (string) ($stat['value'] ?? '0');
                        $statLabel = (string) ($stat['label'] ?? '');
                        $statIcon = strtolower((string) ($stat['icon'] ?? 'building'));
                        $themeColor = !empty($stat['card_theme_color']) ? $stat['card_theme_color'] : '#EF7F2E';
                        $iconColor = !empty($stat['icon_color']) ? $stat['icon_color'] : $themeColor;
                        $cardBg = !empty($stat['card_bg_color']) ? $stat['card_bg_color'] : '#ffffff';
                        $parsed = $parseValue($statValueRaw);
                        $badgeBg = $hexToRgba($themeColor, 0.12);
                    @endphp

                    <div
                        class="group relative overflow-hidden rounded-2xl p-7 sm:p-8 border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center text-center"
                        style="background-color: {{ $cardBg }};"
                        onmouseenter="this.style.borderColor = '{{ $themeColor }}66'"
                        onmouseleave="this.style.borderColor = ''"
                    >
                        <!-- Faint Architectural City Skyline Watermark -->
                        <div
                            class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none opacity-[0.08] dark:opacity-[0.04] overflow-hidden flex items-end justify-center transition-opacity duration-300 group-hover:opacity-[0.14]"
                            style="color: {{ $themeColor }};"
                            aria-hidden="true"
                        >
                            <svg viewBox="0 0 400 80" class="w-full h-full" fill="currentColor" preserveAspectRatio="none">
                                <path d="M0,80 L0,55 L15,55 L15,40 L30,40 L30,55 L45,55 L45,25 L65,25 L65,55 L80,55 L80,45 L95,45 L95,55 L115,55 L115,18 L140,18 L140,55 L155,55 L155,32 L175,32 L175,55 L195,55 L195,28 L210,28 L210,12 L230,12 L230,28 L245,28 L245,55 L265,55 L265,38 L280,38 L280,55 L300,55 L300,22 L325,22 L325,55 L345,55 L345,34 L365,34 L365,55 L400,55 L400,80 Z" />
                            </svg>
                        </div>

                        <!-- Icon Circular Badge Container -->
                        <div
                            class="w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center mx-auto mb-5 transition-transform duration-300 group-hover:scale-110 shrink-0 relative z-10"
                            style="background-color: {{ $badgeBg }}; color: {{ $iconColor }};"
                        >
                            @if ($statIcon === 'building' || $statIcon === 'classrooms' || $statIcon === 'school')
                                <!-- Solid Classroom/Building Silhouette Icon -->
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M4 3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v18h2a1 1 0 1 1 0 2H2a1 1 0 1 1 0-2h2V3zm4 3a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H8zm6 0a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1h-2zm-6 6a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H8zm6 0a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1h-2zM9 19v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3H9z"/>
                                </svg>
                            @elseif ($statIcon === 'graduation-cap' || $statIcon === 'alumni' || $statIcon === 'graduates')
                                <!-- Solid Student Graduate with Mortarboard Silhouette Icon -->
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2 1 7l11 5 9-4.09V15h2V7L12 2z"/>
                                    <path d="M12 14.5c2.2 0 4-1.8 4-4a4 4 0 0 0-8 0c0 2.2 1.8 4 4 4z"/>
                                    <path d="M5 21c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5v1H5v-1z"/>
                                </svg>
                            @elseif ($statIcon === 'teachers' || $statIcon === 'teacher' || $statIcon === 'faculty')
                                <!-- Solid Teachers & Faculty Group Silhouette Icon -->
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="12" cy="7" r="3.2"/>
                                    <path d="M7 19.5c0-2.8 2.2-4.5 5-4.5s5 1.7 5 4.5V21H7v-1.5z"/>
                                    <circle cx="5.5" cy="8.5" r="2.5"/>
                                    <path d="M1 19.5c0-2.2 1.8-3.5 4-3.5.7 0 1.4.2 2 .5-.6.9-1 2-1 3.2V21H1v-1.5z"/>
                                    <circle cx="18.5" cy="8.5" r="2.5"/>
                                    <path d="M18 16.5c.6-.3 1.3-.5 2-.5 2.2 0 4 1.3 4 3.5V21h-5v-1.3c0-1.2-.4-2.3-1-3.2z"/>
                                </svg>
                            @elseif ($statIcon === 'students' || $statIcon === 'children' || $statIcon === 'youth')
                                <!-- Solid Two Students Silhouette Icon -->
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <circle cx="7.5" cy="7" r="3.2"/>
                                    <path d="M2 19c0-3 2.5-5 5.5-5s5.5 2 5.5 5v2H2v-2z"/>
                                    <circle cx="16.5" cy="7" r="3.2"/>
                                    <path d="M11 19c0-3 2.5-5 5.5-5s5.5 2 5.5 5v2h-11v-2z"/>
                                </svg>
                            @elseif ($statIcon === 'book-open' || $statIcon === 'books')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19 2H6c-1.2 0-2.2.9-2.4 2.1C3.2 4.6 3 5.3 3 6v13c0 1.7 1.3 3 3 3h13c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 20c-.6 0-1-.4-1-1s.4-1 1-1h13v2H6zm13-4H6c-1.1 0-2 .4-2.6 1-.3-.3-.4-.6-.4-1V6c0-.6.4-1 1-1h14v11z"/>
                                </svg>
                            @elseif ($statIcon === 'award' || $statIcon === 'medal')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C9.24 2 7 4.24 7 7c0 2.45 1.76 4.49 4.08 4.92L8.5 17.5l2.5-1.5 2.5 1.5-1.08-3.08A4.992 4.992 0 0 0 17 7c0-2.76-2.24-5-5-5zm0 8c-1.65 0-3-1.35-3-3s1.35-3 3-3 3 1.35 3 3-1.35 3-3 3z"/>
                                    <path d="M12 17.5 15.5 22l-3.5-1.5-3.5 1.5 3.5-4.5z"/>
                                </svg>
                            @elseif ($statIcon === 'heart' || $statIcon === 'care')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                </svg>
                            @elseif ($statIcon === 'users' || $statIcon === 'community')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                                </svg>
                            @elseif ($statIcon === 'globe')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/>
                                </svg>
                            @elseif ($statIcon === 'trophy')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94A5.01 5.01 0 0 0 11 15.9V19H8v2h8v-2h-3v-3.1a5.01 5.01 0 0 0 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/>
                                </svg>
                            @elseif ($statIcon === 'smile')
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                                </svg>
                            @else
                                <!-- Default Academic Cap -->
                                <svg class="w-10 h-10 sm:w-11 sm:h-11" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
                                    <path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                                </svg>
                            @endif
                        </div>

                        <!-- Counter Number (Starts at 0 on website load and animates up to target) -->
                        <div
                            class="text-2xl sm:text-3xl lg:text-[2.25rem] font-extrabold text-slate-900 dark:text-white tracking-tight mb-1.5 relative z-10"
                            x-data="{
                                target: {{ (float) $parsed['target'] }},
                                prefix: '{{ addslashes($parsed['prefix']) }}',
                                suffix: '{{ addslashes($parsed['suffix']) }}',
                                hasComma: {{ $parsed['has_comma'] ? 'true' : 'false' }},
                                display: '{{ addslashes($parsed['initial']) }}',
                                init() {
                                    const startVal = 0;
                                    const endVal = this.target;
                                    const duration = 2000;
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
                                }
                            }"
                        >
                            <span x-text="display">{{ $parsed['initial'] }}</span>
                        </div>

                        <!-- Card Label -->
                        <div class="text-sm sm:text-base font-semibold text-slate-800 dark:text-slate-200 relative z-10 leading-snug">
                            {{ $statLabel }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
