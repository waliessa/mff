@props(['story'])

@php
    $name = is_array($story) ? ($story['name'] ?? '') : ($story->name ?? '');
    $title = is_array($story) ? ($story['title'] ?? 'Success Stories') : ($story->title ?? 'Success Stories');
    $description = trim((string) (is_array($story) ? ($story['description'] ?? '') : ($story->description ?? '')));
    $achievement = is_array($story) ? ($story['achievement'] ?? null) : ($story->achievement ?? null);
    $accentColor = is_array($story) ? ($story['accent_color'] ?? '#F59E0B') : ($story->accent_color ?? '#F59E0B');
    $imageUrl = is_array($story)
        ? ($story['image_url'] ?? 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80')
        : ($story->image_url ?? 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80');

    $plainText = trim(html_entity_decode(strip_tags($description), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $hasRichHtml = $description !== strip_tags($description);
    $paragraphCount = $hasRichHtml ? substr_count(strtolower($description), '<p') : substr_count($plainText, "\n") + 1;
    $hasTallBlocks = $hasRichHtml && (bool) preg_match('/<(ul|ol|table|img|h[1-6]|blockquote|details)\b/i', $description);
    $isLongStory = mb_strlen($plainText) > 450 || $paragraphCount > 2 || $hasTallBlocks;
@endphp

<div
    x-data="{ expanded: false }"
    @success-story-slide-changed.window="expanded = false"
    {{ $attributes->merge(['class' => 'max-w-6xl mx-auto py-4 sm:py-6']) }}
>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
        <!-- Left: Sticky Portrait Photo with Offset Decorative Backdrop -->
        <aside class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col items-center">
            <div class="relative w-60 sm:w-68 lg:w-full max-w-[300px]">
                <!-- Decorative Offset Backdrop Card -->
                <div
                    class="absolute -top-3.5 -left-3.5 sm:-top-4 sm:-left-4 w-full h-full rounded-3xl pointer-events-none transition-colors opacity-90"
                    style="background-color: {{ $accentColor }};"
                    aria-hidden="true"
                ></div>

                <!-- Student / Achiever Photograph -->
                <div class="relative z-10 aspect-[4/4.2] w-full rounded-3xl overflow-hidden shadow-lg border border-black/5 dark:border-white/10 bg-slate-100 dark:bg-slate-800">
                    <img
                        src="{{ $imageUrl }}"
                        alt="{{ $name }}"
                        class="w-full h-full object-cover object-top"
                        loading="lazy"
                    >
                </div>
            </div>

            <!-- Name & Milestone Below Photo -->
            <div class="mt-5 text-center max-w-[300px]">
                <h4 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mb-0">
                    {{ $name }}
                </h4>
                @if (filled($achievement))
                    <span class="mt-2 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/80 dark:border-slate-700 shadow-xs">
                        <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $accentColor }};"></span>
                        <span>{{ $achievement }}</span>
                    </span>
                @endif
            </div>
        </aside>

        <!-- Right: Editorial Story Card Built for Long & Rich Narratives -->
        <div class="lg:col-span-8">
            <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                <!-- Top Accent Bar -->
                <div class="h-1.5 w-full" style="background-color: {{ $accentColor }};"></div>

                <div class="p-6 sm:p-8 lg:p-9">
                    <!-- Story Header -->
                    <div class="pb-4 mb-5 border-b border-slate-100 dark:border-slate-800">
                        <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E] mb-2">
                            <span class="w-4 h-0.5 rounded-full" style="background-color: {{ $accentColor }};"></span>
                            <span>Inspiring Journey</span>
                        </div>
                        <h3 class="text-xl sm:text-2xl lg:text-[28px] font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mb-0">
                            {{ $title }}
                        </h3>
                    </div>

                    <!-- Story Body with Collapsible Preview for Long Text -->
                    <div class="relative">
                        <div
                            :class="expanded ? 'max-h-none' : '{{ $isLongStory ? 'max-h-[260px] overflow-hidden' : '' }}'"
                            class="transition-all duration-300"
                        >
                            @if ($hasRichHtml)
                                <div class="page-rich-content !text-sm sm:!text-[15px] !leading-7 text-slate-700 dark:text-slate-200 font-normal [&>p]:mb-3 [&>p:last-child]:mb-0 [&>h1]:!text-xl [&>h1]:!mt-4 [&>h2]:!text-lg [&>h2]:!mt-4 [&>h3]:!text-base [&>h3]:!mt-3 [&>h4]:!text-sm [&>ul]:!my-3 [&>ol]:!my-3">
                                    {!! $description !!}
                                </div>
                            @else
                                <p class="text-sm sm:text-[15px] text-slate-700 dark:text-slate-200 leading-7 font-normal whitespace-pre-line mb-0">
                                    {{ $description }}
                                </p>
                            @endif
                        </div>

                        @if ($isLongStory)
                            <!-- Soft Bottom Fade When Collapsed -->
                            <div
                                x-show="!expanded"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-white via-white/90 to-transparent dark:from-slate-900 dark:via-slate-900/90"
                                aria-hidden="true"
                            ></div>
                        @endif
                    </div>

                    @if ($isLongStory)
                        <!-- Read Full Story / Show Less Toggle -->
                        <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-4">
                            <button
                                type="button"
                                @click="expanded = !expanded"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-[#EF7F2E] bg-orange-50 dark:bg-orange-950/50 hover:bg-[#EF7F2E] hover:text-white border border-[#EF7F2E]/20 transition-all cursor-pointer focus:outline-hidden"
                            >
                                <span x-text="expanded ? 'Show less' : 'Read full story'">Read full story</span>
                                <svg
                                    class="w-4 h-4 transition-transform duration-200"
                                    :class="expanded ? 'rotate-180' : ''"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    aria-hidden="true"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            </article>
        </div>
    </div>
</div>
