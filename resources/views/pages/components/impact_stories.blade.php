<!-- Appended Component: Stories of Impact Carousel -->
<section class="py-12 sm:py-16 bg-[#EF7F2E] relative overflow-hidden text-white transition-colors"
    x-data="{
        current: 0,
        total: {{ ($impactStories ?? collect())->count() ?: 3 }},
        next() { this.current = (this.current + 1) % this.total; },
        prev() { this.current = (this.current - 1 + this.total) % this.total; }
    }"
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

        <div class="relative max-w-4xl mx-auto bg-white/10 backdrop-blur-md rounded-3xl p-6 sm:p-10 border border-white/20">
            @foreach ($displayStories as $index => $story)
                <div x-show="current === {{ $index }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="flex flex-col md:flex-row items-center gap-6 sm:gap-8">
                    @if (!empty($story->image_url))
                        <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl overflow-hidden shrink-0 border-2 border-white/40 shadow-md">
                            <img src="{{ $story->image_url }}" alt="{{ $story->author_name ?? 'Impact Story' }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1 text-center md:text-left">
                        <blockquote class="text-base sm:text-lg font-medium leading-relaxed mb-4 text-white">
                            &ldquo;{{ $story->quote ?? $story->description ?? '' }}&rdquo;
                        </blockquote>
                        <h3 class="font-bold text-white text-sm sm:text-base leading-snug">
                            {{ $story->author_name ?? $story->title ?? 'MFF Student' }}
                        </h3>
                        @if (!empty($story->author_role))
                            <div class="text-xs text-white/80">
                                {{ $story->author_role }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <!-- Prev / Next Controls -->
            <div class="flex items-center justify-center gap-3 mt-6 pt-4 border-t border-white/20">
                <button type="button" @click="prev()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#EF7F2E] flex items-center justify-center transition cursor-pointer" aria-label="Previous story">
                    &larr;
                </button>
                <button type="button" @click="next()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#EF7F2E] flex items-center justify-center transition cursor-pointer" aria-label="Next story">
                    &rarr;
                </button>
            </div>
        </div>
    </div>
</section>
