<!-- Appended Component: Educational Programs Grid -->
@if (($programs ?? collect())->isNotEmpty())
    <section class="py-12 sm:py-16 bg-slate-50 dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                    Our Educational &amp; Inclusive Programs
                </h2>
                <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-400 font-normal leading-relaxed max-w-2xl mx-auto">
                    Comprehensive interventions tailored for every child's academic, sensory, and vocational development.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($programs as $prog)
                    <a href="{{ route('programs.show', $prog->slug) }}" class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-slate-200/80 dark:border-slate-700/80 hover:border-[#EF7F2E] hover:-translate-y-1 transition-all shadow-xs flex flex-col justify-between !no-underline group">
                        <div>
                            @if (!empty($prog->image_url))
                                <div class="aspect-[16/10] rounded-xl overflow-hidden mb-4 bg-slate-100 dark:bg-slate-700">
                                    <img src="{{ $prog->image_url }}" alt="{{ $prog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                            @endif
                            <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug mb-2">
                                {{ $prog->title }}
                            </h3>
                            <p class="text-xs text-slate-600 dark:text-slate-400 line-clamp-3">
                                {{ $prog->excerpt ?? Str::limit(strip_tags($prog->description ?? ''), 90) }}
                            </p>
                        </div>
                        <div class="pt-4 mt-3 border-t border-slate-100 dark:border-slate-700/60 text-xs font-bold text-[#EF7F2E]">
                            Explore Program &rarr;
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
