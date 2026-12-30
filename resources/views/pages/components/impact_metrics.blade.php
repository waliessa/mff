<!-- Appended Component: Impact Metrics -->
<section class="py-12 sm:py-16 bg-slate-50 dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                {{ $siteSettings?->impact_metrics_title ?: 'Our Collective Impact' }}
            </h2>
            <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-400 font-normal leading-relaxed max-w-2xl mx-auto">
                {{ $siteSettings?->impact_metrics_subtitle ?: 'Measuring transformation, inclusive learning outcomes, and lasting change across communities in Gilgit-Baltistan.' }}
            </p>
        </div>

        @php
            $displayMetrics = ($impactMetrics ?? collect())->isNotEmpty()
                ? $impactMetrics
                : (!empty($siteSettings?->impact_metrics)
                    ? collect($siteSettings->impact_metrics)->filter(fn($m) => $m['is_active'] ?? true)
                    : collect([
                        ['title' => 'Students Served', 'value' => '750+', 'description' => 'Children receiving quality education', 'icon' => 'users', 'color' => 'orange'],
                        ['title' => 'Graduates', 'value' => '250+', 'description' => 'Successfully completed programs', 'icon' => 'certificate', 'color' => 'green'],
                        ['title' => 'Special Needs Support', 'value' => '120+', 'description' => 'Therapy & specialized pedagogy', 'icon' => 'heart', 'color' => 'orange'],
                        ['title' => 'Years of Excellence', 'value' => '15+', 'description' => 'Serving the community since 2008', 'icon' => 'award', 'color' => 'green'],
                    ]));
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach ($displayMetrics as $metric)
                @php
                    $mTitle = is_array($metric) ? ($metric['title'] ?? '') : $metric->title;
                    $mValue = is_array($metric) ? ($metric['value'] ?? '') : $metric->value;
                    $mDesc = is_array($metric) ? ($metric['description'] ?? '') : $metric->description;
                    $mColor = is_array($metric) ? ($metric['color'] ?? 'orange') : $metric->color;
                    $isGreen = $mColor === 'green';
                    $textColorClass = $isGreen ? 'text-[#2AAC59]' : 'text-[#EF7F2E]';
                    $accentBarClass = $isGreen ? 'bg-[#2AAC59]' : 'bg-[#EF7F2E]';
                    $hoverBorderClass = $isGreen
                        ? 'hover:border-[#2AAC59]/45 dark:hover:border-[#2AAC59]/50'
                        : 'hover:border-[#EF7F2E]/45 dark:hover:border-[#EF7F2E]/50';
                @endphp
                <article class="group bg-white dark:bg-slate-800/80 rounded-2xl shadow-xs hover:shadow-lg border border-slate-200/85 dark:border-slate-700/80 {{ $hoverBorderClass }} hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden">
                    <div class="h-1 w-full {{ $accentBarClass }} opacity-70 group-hover:opacity-100 transition-opacity duration-300 shrink-0"></div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-none tabular-nums break-words mb-3 {{ $textColorClass }}">
                            {{ $mValue }}
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white mb-1.5 leading-snug">
                            {{ $mTitle }}
                        </h3>
                        @if (filled($mDesc))
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-0">
                                {{ $mDesc }}
                            </p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
