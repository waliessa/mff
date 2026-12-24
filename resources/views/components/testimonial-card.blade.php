@props(['testimonial'])

@php
    $name = is_array($testimonial) ? ($testimonial['name'] ?? '') : ($testimonial->name ?? '');
    $role = is_array($testimonial) ? ($testimonial['role'] ?? '') : ($testimonial->role ?? '');
    $content = trim((string) (is_array($testimonial) ? ($testimonial['content'] ?? '') : ($testimonial->content ?? '')));
    $rating = (int) (is_array($testimonial) ? ($testimonial['rating'] ?? 5) : ($testimonial->rating ?? 5));
    $rating = max(1, min(5, $rating));
    $isFeatured = (bool) (is_array($testimonial) ? ($testimonial['is_featured'] ?? false) : ($testimonial->is_featured ?? false));
    $avatarUrl = is_array($testimonial)
        ? ($testimonial['avatar_url'] ?? 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=EF7F2E&color=ffffff&bold=true')
        : ($testimonial->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=EF7F2E&color=ffffff&bold=true');

    $plainText = trim(html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $hasRichHtml = $content !== strip_tags($content);
    $hasComplexBlocks = $hasRichHtml && (bool) preg_match('/<(ul|ol|table|img|h[1-6]|blockquote|hr|details)\b/i', $content);
    $isLongQuote = mb_strlen($plainText) > 260 || $hasComplexBlocks;
@endphp

<article
    x-data="{ modalOpen: false }"
    @keydown.escape.window="if (modalOpen) { modalOpen = false; $dispatch('testimonial-modal-closed'); }"
    {{ $attributes->merge(['class' => 'group relative bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-xl hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/50 hover:-translate-y-1 transition-all duration-300 flex flex-col overflow-hidden']) }}
>
    <!-- Top Brand Accent Bar -->
    <div class="h-1 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] {{ $isFeatured ? 'opacity-100' : 'opacity-65 group-hover:opacity-100' }} transition-opacity duration-300"></div>

    <!-- Card Body -->
    <div class="p-6 sm:p-7 flex-1 flex flex-col">
        <!-- Card Header: Quote Mark & Rating -->
        <div class="flex items-center justify-between gap-3 mb-5">
            <span
                class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] inline-flex items-center justify-center shrink-0 ring-1 ring-[#EF7F2E]/15"
                aria-hidden="true"
            >
                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z" />
                </svg>
            </span>

            <div class="flex items-center gap-2">
                @if ($isFeatured)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 dark:bg-emerald-950/60 text-[#187A3C] dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                        Featured
                    </span>
                @endif

                <div class="flex items-center gap-0.5" aria-label="Rated {{ $rating }} out of 5 stars">
                    @for ($star = 1; $star <= 5; $star++)
                        <svg
                            class="w-4 h-4 {{ $star <= $rating ? 'text-[#FFB82E]' : 'text-slate-200 dark:text-slate-700' }}"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                            aria-hidden="true"
                        >
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Quote Narrative -->
        <blockquote class="flex-1 mb-0">
            @if ($hasRichHtml)
                <div class="page-rich-content !text-sm sm:!text-[15px] !leading-7 text-slate-700 dark:text-slate-200 font-normal [&>p]:mb-2 [&>p:last-child]:mb-0 {{ $isLongQuote ? 'line-clamp-6' : '' }}">
                    {!! $content !!}
                </div>
            @else
                <p class="text-sm sm:text-[15px] text-slate-700 dark:text-slate-200 leading-7 font-normal mb-0 {{ $isLongQuote ? 'line-clamp-6' : '' }}">
                    &ldquo;{{ $content }}&rdquo;
                </p>
            @endif
        </blockquote>

        @if ($isLongQuote)
            <div class="mt-3 pt-1">
                <button
                    type="button"
                    @click="modalOpen = true; $dispatch('testimonial-modal-opened')"
                    class="inline-flex items-center gap-1 text-xs font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors cursor-pointer focus:outline-hidden"
                >
                    <span>Read full testimonial</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </button>
            </div>
        @endif
    </div>

    <!-- Author & Relationship Footer -->
    <div class="mt-auto px-6 py-4 bg-[#FAF7F2]/80 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex items-center gap-3.5">
        <img
            src="{{ $avatarUrl }}"
            alt="{{ $name }}"
            class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ring-white dark:ring-slate-900 border border-[#EF7F2E]/25 bg-orange-50 dark:bg-slate-800 shadow-xs"
            loading="lazy"
        >
        <div class="min-w-0 flex-1">
            <h4 class="text-sm sm:text-[15px] font-bold text-slate-900 dark:text-white leading-snug truncate mb-0">
                {{ $name }}
            </h4>
            @if (filled($role))
                <p
                    class="text-xs text-slate-500 dark:text-slate-400 font-medium leading-snug mt-0.5 mb-0 line-clamp-2"
                    title="{{ $role }}"
                >
                    {{ $role }}
                </p>
            @endif
        </div>
    </div>

    <!-- Full Testimonial Modal (for long testimonials) -->
    @if ($isLongQuote)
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
                aria-label="Testimonial by {{ $name }}"
                @click.self="modalOpen = false; $dispatch('testimonial-modal-closed')"
            >
                <div
                    x-show="modalOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                    class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden max-h-[85vh] flex flex-col"
                >
                    <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] shrink-0"></div>

                    <!-- Modal Header -->
                    <div class="px-6 sm:px-8 pt-6 pb-4 flex items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] inline-flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z" />
                                </svg>
                            </span>
                            <div class="flex items-center gap-0.5" aria-label="Rated {{ $rating }} out of 5 stars">
                                @for ($star = 1; $star <= 5; $star++)
                                    <svg
                                        class="w-4 h-4 {{ $star <= $rating ? 'text-[#FFB82E]' : 'text-slate-200 dark:text-slate-700' }}"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                        aria-hidden="true"
                                    >
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                @endfor
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="modalOpen = false; $dispatch('testimonial-modal-closed')"
                            class="w-9 h-9 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer focus:outline-hidden"
                            aria-label="Close testimonial"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Quote Body -->
                    <div class="px-6 sm:px-8 py-6 overflow-y-auto">
                        @if ($hasRichHtml)
                            <div class="page-rich-content text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal">
                                {!! $content !!}
                            </div>
                        @else
                            <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 font-normal whitespace-pre-line mb-0">
                                &ldquo;{{ $content }}&rdquo;
                            </p>
                        @endif
                    </div>

                    <!-- Modal Author Footer -->
                    <div class="px-6 sm:px-8 py-4 bg-[#FAF7F2] dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex items-center gap-4 shrink-0">
                        <img
                            src="{{ $avatarUrl }}"
                            alt="{{ $name }}"
                            class="w-12 h-12 rounded-full object-cover object-top shrink-0 ring-2 ring-white dark:ring-slate-900 border border-[#EF7F2E]/25 bg-orange-50 dark:bg-slate-800"
                        >
                        <div class="min-w-0">
                            <h4 class="text-base font-bold text-slate-900 dark:text-white leading-snug mb-0">
                                {{ $name }}
                            </h4>
                            @if (filled($role))
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 font-medium leading-snug mt-0.5 mb-0">
                                    {{ $role }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </template>
    @endif
</article>
