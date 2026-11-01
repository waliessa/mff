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
                    $colorHex = $isGreen ? '#2AAC59' : '#EF7F2E';
                @endphp
                <div class="bg-white dark:bg-slate-800/80 rounded-2xl p-6 shadow-xs border border-slate-200/80 dark:border-slate-700/80 hover:-translate-y-1 transition-all">
                    <div class="text-3xl sm:text-4xl font-black mb-1.5" style="color: {{ $colorHex }};">
                        {{ $mValue }}
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white mb-1 leading-snug">
                        {{ $mTitle }}
                    </h3>
                    @if ($mDesc)
                        <div class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                            {{ $mDesc }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
