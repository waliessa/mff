@props([
    'items' => null,
    'showViewAll' => true,
    'viewAllUrl' => null,
])

@php
    $items = $items ?? rescue(fn () => \App\Models\AchievementAward::query()->active()->ordered()->take(6)->get(), collect(), false);
@endphp

@if ($items && $items->isNotEmpty())
    <section {{ $attributes->merge(['class' => 'py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950']) }}>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14">
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                    Achievements &amp; Awards
                </h2>
            </div>

            <!-- Dynamic Masonry / Columns Grid -->
            <div class="columns-1 sm:columns-2 lg:columns-3 gap-4 sm:gap-5 [column-fill:_balance] space-y-4 sm:space-y-5">
                @foreach ($items as $item)
                    <div class="break-inside-avoid rounded-xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 group relative bg-slate-100 dark:bg-slate-900 border border-slate-200/70 dark:border-slate-800">
                        <!-- Photograph -->
                        <img
                            src="{{ $item->image_url }}"
                            alt="{{ $item->title }}"
                            class="w-full h-auto object-cover object-center group-hover:scale-105 transition-transform duration-500 ease-out"
                            loading="lazy"
                        >

                        <!-- Optional Gradient Overlay with Title & Description on Hover/Tap -->
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/55 to-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-5 flex flex-col justify-end text-white overflow-y-auto">
                            @if ($item->category)
                                <span class="inline-block self-start text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-sm bg-[#EF7F2E] text-white mb-1.5 shrink-0">
                                    {{ $item->category }}
                                </span>
                            @endif

                            <h4 class="text-base sm:text-lg font-bold leading-tight text-white drop-shadow-xs">
                                {{ $item->title }}
                            </h4>

                            @if ($item->description)
                                <div class="text-xs sm:text-sm text-slate-200 mt-1 leading-relaxed drop-shadow-2xs [&_p]:mb-1.5 [&_p:last-child]:mb-0 [&_a]:text-[#FFB82E]">
                                    {!! $item->description !!}
                                </div>
                            @endif

                            @if ($item->date)
                                <span class="text-[11px] text-slate-300/80 mt-2 font-medium">
                                    {{ $item->formatted_date }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($showViewAll)
                <div class="mt-10 sm:mt-12 text-center">
                    <a
                        href="{{ $viewAllUrl ?? route('achievements.index') }}"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-bold text-sm shadow-md shadow-orange-500/20 hover:shadow-lg hover:shadow-orange-500/30 hover:-translate-y-0.5 transition-all !no-underline group cursor-pointer"
                    >
                        <span>View All Achievements &amp; Awards</span>
                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </section>
@endif
