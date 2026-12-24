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
        goTo(index) { this.current = index; },
        openModal(index) { this.modalIndex = index; this.modalOpen = true; },
        closeModal() { this.modalOpen = false; }
    }"
    @keydown.escape.window="if (modalOpen) closeModal()"
>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2.5">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                {{ $siteSettings?->stories_title ?: 'Stories of Impact' }}
            </h2>
            <p class="text-sm sm:text-[15px] text-white/95 font-medium leading-relaxed max-w-2xl mx-auto">
                {{ $siteSettings?->stories_subtitle ?: 'Real narratives of determination, therapeutic breakthroughs, and inclusive growth from our students and families.' }}
            </p>
        </div>

        <div class="relative max-w-4xl mx-auto">
            @foreach ($displayStories as $index => $story)
                @php
                    $storyQuote = trim((string) ($story->quote ?? $story->description ?? ''));
                    $storyPlainText = trim(html_entity_decode(strip_tags($storyQuote), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                    $storyHasRichHtml = $storyQuote !== strip_tags($storyQuote);
                    $storyHasComplexBlocks = $storyHasRichHtml && (bool) preg_match('/<(ul|ol|table|img|h[1-6]|blockquote|hr|details)\b/i', $storyQuote);
                    $storyImage = $story->image_url ?? $story->avatar_url ?? null;
                    $isLongStory = mb_strlen($storyPlainText) > 220 || $storyHasComplexBlocks;
                @endphp
                <article
                    x-show="current === {{ $index }}"
                    @if ($index > 0) x-cloak @endif
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="group bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 rounded-3xl shadow-2xl border border-white/25 dark:border-slate-800 overflow-hidden flex flex-col"
                >
                    <!-- Top Brand Accent Bar -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-[#FFB82E] via-[#EF7F2E] to-[#2AAC59]"></div>

                    <div class="p-6 sm:p-8 flex-1 flex flex-col">
                        <!-- Quote Badge & Title -->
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
                                @if (!empty($story->title))
                                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mt-0.5 mb-0">
                                        {{ $story->title }}
                                    </h3>
                                @endif
                            </div>
                        </div>

                        <!-- Quote Content -->
                        <blockquote class="flex-1 mb-0">
                            @if ($storyHasRichHtml)
                                <div class="page-rich-content !text-sm sm:!text-[15px] !leading-7 text-slate-700 dark:text-slate-200 font-normal [&>p]:mb-2 [&>p:last-child]:mb-0 {{ $isLongStory ? 'line-clamp-4' : '' }}">
                                    {!! $storyQuote !!}
                                </div>
                            @else
                                <p class="text-sm sm:text-[15px] text-slate-700 dark:text-slate-200 leading-7 font-normal mb-0 {{ $isLongStory ? 'line-clamp-4' : '' }}">
                                    &ldquo;{{ $storyQuote }}&rdquo;
                                </p>
                            @endif
                        </blockquote>

                        @if ($isLongStory)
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

                    <!-- Testimonial-Style Author Footer -->
                    <div class="mt-auto px-6 sm:px-8 py-4 bg-[#FAF7F2]/85 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            @if (!empty($storyImage))
                                <img
                                    src="{{ $storyImage }}"
                                    alt="{{ $story->author_name ?? 'Impact Story' }}"
                                    class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ring-white dark:ring-slate-900 border border-[#EF7F2E]/25 bg-orange-50 dark:bg-slate-800 shadow-xs"
                                    loading="lazy"
                                >
                            @endif
                            <div class="min-w-0">
                                <h4 class="text-sm sm:text-[15px] font-bold text-slate-900 dark:text-white leading-snug truncate mb-0">
                                    {{ $story->author_name ?? $story->title ?? 'MFF Student' }}
                                </h4>
                                @if (!empty($story->author_role))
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

            <!-- Prev / Next Controls -->
            @if ($displayStories->count() > 1)
                <div class="flex items-center justify-center gap-3 mt-6">
                    <button type="button" @click="prev()" class="w-9 h-9 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#EF7F2E] flex items-center justify-center transition cursor-pointer" aria-label="Previous story">
                        &larr;
                    </button>
                    <div class="flex items-center gap-2">
                        @foreach ($displayStories as $index => $story)
                            <button
                                type="button"
                                @click="goTo({{ $index }})"
                                :class="current === {{ $index }} ? 'w-7 bg-white' : 'w-2.5 bg-white/50 hover:bg-white/75'"
                                class="h-2.5 rounded-full transition-all duration-300 cursor-pointer focus:outline-hidden"
                                aria-label="Go to story {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                    <button type="button" @click="next()" class="w-9 h-9 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#EF7F2E] flex items-center justify-center transition cursor-pointer" aria-label="Next story">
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
                        $storyHasRichHtml = $storyQuote !== strip_tags($storyQuote);
                        $storyImage = $story->image_url ?? $story->avatar_url ?? null;
                    @endphp
                    <div x-show="modalIndex === {{ $index }}" class="flex flex-col min-h-0 flex-1">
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
                                        {{ $story->title ?? $story->author_name ?? 'Story of Impact' }}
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

                        <div class="px-6 sm:px-8 py-6 overflow-y-auto">
                            @if ($storyHasRichHtml)
                                <div class="page-rich-content text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal">
                                    {!! $storyQuote !!}
                                </div>
                            @else
                                <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal whitespace-pre-line mb-0">
                                    &ldquo;{{ $storyQuote }}&rdquo;
                                </p>
                            @endif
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
