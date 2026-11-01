<!-- Appended Component: Latest News & Events -->
@if (($latestUpdates ?? collect())->isNotEmpty())
    <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-8 sm:mb-10">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                        {{ $siteSettings?->updates_title ?: 'Latest News & Events' }}
                    </h2>
                    <p class="text-sm sm:text-[15px] text-slate-500 dark:text-slate-400 font-normal leading-relaxed mt-1">
                        {{ $siteSettings?->updates_subtitle ?: 'Recent announcements and stories from our classrooms and therapy hubs.' }}
                    </p>
                </div>
                <a href="{{ route('updates.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#D96B1D] !no-underline shrink-0">
                    <span>View All Updates &rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($latestUpdates as $item)
                    <article class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-5 shadow-xs border border-slate-200/80 dark:border-slate-800 hover:-translate-y-1 transition-all flex flex-col justify-between group">
                        <div>
                            @if (!empty($item->image_url))
                                <a href="{{ route('updates.show', $item->slug) }}" class="block aspect-[16/10] rounded-xl overflow-hidden mb-4 !no-underline">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </a>
                            @endif
                            <div class="text-[11px] font-semibold text-[#EF7F2E] mb-1">
                                {{ $item->formatted_date }}
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-2 mb-2">
                                <a href="{{ route('updates.show', $item->slug) }}" class="!no-underline hover:!no-underline text-inherit">
                                    {{ $item->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2">
                                {{ $item->excerpt }}
                            </p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-200/60 dark:border-slate-800/80">
                            <a href="{{ route('updates.show', $item->slug) }}" class="text-xs font-semibold text-[#EF7F2E] hover:text-[#D96B1D] inline-flex items-center gap-1 !no-underline">
                                <span>Read more</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
