@props(['metric'])

@php
    $metricTitle = is_array($metric) ? ($metric['title'] ?? '') : ($metric->title ?? '');
    $metricValue = is_array($metric) ? ($metric['value'] ?? '') : ($metric->value ?? '');
    $metricDescription = is_array($metric) ? ($metric['description'] ?? '') : ($metric->description ?? '');
    $metricColor = is_array($metric) ? ($metric['color'] ?? 'orange') : ($metric->color ?? 'orange');
    $metricIcon = is_array($metric) ? ($metric['icon'] ?? 'users') : ($metric->icon ?? 'users');

    $isGreen = $metricColor === 'green';
    $textColorClass = $isGreen ? 'text-[#2AAC59]' : 'text-[#EF7F2E]';
    $accentBarClass = $isGreen ? 'bg-[#2AAC59]' : 'bg-[#EF7F2E]';
    $iconBoxClass = $isGreen
        ? 'bg-emerald-50 dark:bg-emerald-950/50 ring-1 ring-[#2AAC59]/15'
        : 'bg-orange-50 dark:bg-orange-950/50 ring-1 ring-[#EF7F2E]/15';
    $hoverBorderClass = $isGreen
        ? 'hover:border-[#2AAC59]/45 dark:hover:border-[#2AAC59]/50'
        : 'hover:border-[#EF7F2E]/45 dark:hover:border-[#EF7F2E]/50';
    $icon = strtolower((string) ($metricIcon ?: 'users'));
@endphp

<article {{ $attributes->merge(['class' => "group relative bg-white dark:bg-slate-900 rounded-2xl shadow-xs hover:shadow-lg hover:shadow-slate-900/5 dark:hover:shadow-black/30 border border-slate-200/85 dark:border-slate-800 {$hoverBorderClass} transition-all duration-300 hover:-translate-y-1 flex flex-col overflow-hidden"]) }}>
    <!-- Top Brand Accent Bar -->
    <div class="h-1 w-full {{ $accentBarClass }} opacity-70 group-hover:opacity-100 transition-opacity duration-300 shrink-0"></div>

    <div class="p-6 sm:p-7 flex flex-col flex-1">
        <!-- Top Row: Prominent Metric Figure & Tinted Icon Badge -->
        <div class="flex items-center justify-between gap-4 mb-4">
            <div class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-none tabular-nums break-words {{ $textColorClass }}">
                {{ $metricValue }}
            </div>

            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105 {{ $iconBoxClass }} {{ $textColorClass }}" aria-hidden="true">
                @if ($icon === 'users' || $icon === 'user-group' || $icon === 'user')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                @elseif ($icon === 'certificate')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="14" x="3" y="4" rx="2" />
                        <circle cx="15" cy="11" r="2.5" />
                        <path d="m13.5 13.5-1.5 4.5 3-1.5 3 1.5-1.5-4.5" />
                        <path d="M7 8h4" />
                        <path d="M7 12h4" />
                    </svg>
                @elseif ($icon === 'heart')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                    </svg>
                @elseif ($icon === 'award' || $icon === 'check-badge')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 15a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" />
                        <path d="m8.21 13.89-1.21 6.11 5-3 5 3-1.21-6.11" />
                        <path d="m9.5 9 1.5 1.5 3.5-3.5" />
                    </svg>
                @elseif ($icon === 'trending-up' || $icon === 'trend')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="3" rx="4" />
                        <path d="m7 15 4-4 3 3 4-4" />
                        <path d="M14 10h4v4" />
                    </svg>
                @elseif ($icon === 'map-pin' || $icon === 'location')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                        <circle cx="12" cy="10" r="3" />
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
                @elseif ($icon === 'building')
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z" />
                    </svg>
                @endif
            </div>
        </div>

        <!-- Metric Title & Description (Full Card Width, Zero Overlap) -->
        <h3 class="text-base sm:text-[17px] font-bold text-slate-900 dark:text-white leading-snug tracking-tight mb-2">
            {{ $metricTitle }}
        </h3>

        @if (filled($metricDescription))
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed mb-0">
                {{ $metricDescription }}
            </p>
        @endif
    </div>
</article>
