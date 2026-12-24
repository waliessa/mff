<!-- Appended Component: Stories of Impact Carousel -->
@php
    $displayStories = ($impactStories ?? collect())->isNotEmpty()
        ? $impactStories
        : collect([
            (object) [
                'title' => 'Ayima\'s Journey: From Quiet Classroom to Board Merit',
                'quote' => 'With the tailored support and speech therapy at Mehnaz Fatima School, Ayima found her voice and excelled to the top of her SSC board examinations.',
                'author_name' => 'Ikram Dad (Parent)',
                'author_role' => 'Gilgit, Pakistan',
                'image_url' => 'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80',
            ],
            (object) [
                'title' => 'Breaking Barriers in Early Childhood Therapy',
                'quote' => 'Our sensory integration wing gave our son the confidence to interact with peers and thrive in mainstream early classrooms.',
                'author_name' => 'Fatima Begum',
                'author_role' => 'Caregiver & Advocate',
                'image_url' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=600&q=80',
            ],
        ]);
@endphp

<section
    class="py-12 sm:py-16 bg-[#EF7F2E] relative overflow-hidden text-white transition-colors"
    x-data="{
        current: 0,
        total: {{ $displayStories->count() }},
        modalOpen: false,
        modalIndex: 0,
        next() { this.current = (this.current + 1) % this.total; },
        prev() { this.current = (this.current - 1 + this.total) % this.total; },
        openModal(index) { this.modalIndex = index; this.modalOpen = true; },
        closeModal() { this.modalOpen = false; }
    }"
    @keydown.escape.window="if (modalOpen) closeModal()"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
            <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-snug">
                {{ $siteSettings?->stories_title ?: 'Stories of Impact' }}
            </h2>
            <p class="text-sm sm:text-[15px] text-white/90 font-normal leading-relaxed max-w-2xl mx-auto">
                {{ $siteSettings?->stories_subtitle ?: 'Real narratives of determination, therapeutic breakthroughs, and inclusive growth from our students and families.' }}
            </p>
        </div>

        <div class="relative max-w-4xl mx-auto bg-white/10 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-white/20">
            @foreach ($displayStories as $index => $story)
                @php
                    $storyQuote = trim((string) ($story->quote ?? $story->description ?? ''));
                    $storyImage = $story->image_url ?? $story->avatar_url ?? null;
                    $isLongStory = mb_strlen(strip_tags($storyQuote)) > 220;
                @endphp
                <div
                    x-show="current === {{ $index }}"
                    @if ($index > 0) x-cloak @endif
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="flex flex-col md:flex-row items-center gap-6 sm:gap-8"
                >
                    @if (!empty($storyImage))
                        <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl overflow-hidden shrink-0 border-2 border-white/40 shadow-md">
                            <img src="{{ $storyImage }}" alt="{{ $story->author_name ?? 'Impact Story' }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1 text-center md:text-left">
                        <blockquote class="text-base sm:text-lg font-medium leading-relaxed mb-3 text-white {{ $isLongStory ? 'line-clamp-4' : '' }}">
                            &ldquo;{{ $storyQuote }}&rdquo;
                        </blockquote>
                        @if ($isLongStory)
                            <div class="mb-4">
                                <button
                                    type="button"
                                    @click="openModal({{ $index }})"
                                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-white underline underline-offset-4 hover:text-white/85 transition-colors cursor-pointer focus:outline-hidden"
                                >
                                    <span>Read full story</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                        <h3 class="font-bold text-white text-sm sm:text-base leading-snug mb-0">
                            {{ $story->author_name ?? $story->title ?? 'MFF Student' }}
                        </h3>
                        @if (!empty($story->author_role))
                            <div class="text-xs text-white/80 mt-0.5">
                                {{ $story->author_role }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Prev / Next Controls -->
            @if ($displayStories->count() > 1)
                <div class="flex items-center justify-center gap-3 mt-6 pt-4 border-t border-white/20">
                    <button type="button" @click="prev()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#EF7F2E] flex items-center justify-center transition cursor-pointer" aria-label="Previous story">
                        &larr;
                    </button>
                    <button type="button" @click="next()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#EF7F2E] flex items-center justify-center transition cursor-pointer" aria-label="Next story">
                        &rarr;
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Full Story Modal -->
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
                class="relative w-full max-w-2xl bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden max-h-[85vh] flex flex-col"
            >
                <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] shrink-0"></div>

                @foreach ($displayStories as $index => $story)
                    @php
                        $storyQuote = trim((string) ($story->quote ?? $story->description ?? ''));
                        $storyImage = $story->image_url ?? $story->avatar_url ?? null;
                    @endphp
                    <div x-show="modalIndex === {{ $index }}" class="flex flex-col min-h-0 flex-1">
                        <div class="px-6 sm:px-8 pt-6 pb-4 flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                            <div class="min-w-0">
                                <span class="block text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                    Story of Impact
                                </span>
                                <h3 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white leading-snug mt-0.5 mb-0">
                                    {{ $story->title ?? $story->author_name ?? 'Story of Impact' }}
                                </h3>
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

                        <div class="px-6 sm:px-8 py-6 overflow-y-auto">
                            <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal whitespace-pre-line mb-0">
                                &ldquo;{{ $storyQuote }}&rdquo;
                            </p>
                        </div>

                        <div class="px-6 sm:px-8 py-4 bg-[#FAF7F2] dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center gap-3.5 shrink-0">
                            @if (!empty($storyImage))
                                <img
                                    src="{{ $storyImage }}"
                                    alt="{{ $story->author_name ?? 'Impact Story' }}"
                                    class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ring-white dark:ring-slate-900 border border-[#EF7F2E]/25 bg-orange-50 dark:bg-slate-800"
                                >
                            @endif
                            <div class="min-w-0">
                                <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-snug mb-0">
                                    {{ $story->author_name ?? $story->title ?? 'MFF Student' }}
                                </h4>
                                @if (!empty($story->author_role))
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
</section>
