@props([
    'partners' => null,
    'title' => null,
    'subtitle' => null,
    'sectionId' => 'partners',
    'variant' => 'homepage',
])

@php
    $sectionTitle = $title ?: 'Partners & Supporters';
    $sectionSubtitle = $subtitle ?: "For over 15 years, we've been transforming lives through education. Here's the measurable impact we've made in our communities.";

    $rawPartners = ($partners ?? collect())->isNotEmpty()
        ? $partners
        : collect([
            (object) [
                'name' => 'HABA',
                'logo_url' => asset('images/partners/haba.svg'),
                'website_url' => 'https://www.haba.de',
                'description' => 'German educational toys, games, and school furniture specialist supporting hands-on early childhood learning environments.',
            ],
            (object) [
                'name' => 'GROUPE all',
                'logo_url' => asset('images/partners/groupe-all.svg'),
                'website_url' => 'https://www.groupeall.fr',
                'description' => 'Healthcare and community optical care network supporting inclusive vision screening and student wellbeing.',
            ],
            (object) [
                'name' => 'EVO',
                'logo_url' => asset('images/partners/evo.svg'),
                'website_url' => 'https://evo.com',
                'description' => 'Global community and youth development partner advancing equitable opportunities for young learners.',
            ],
            (object) [
                'name' => 'Canéva',
                'logo_url' => asset('images/partners/caneva.svg'),
                'website_url' => 'https://caneva.org',
                'description' => 'Sensory integration and rehabilitation learning equipment partner empowering children with diverse abilities.',
            ],
            (object) [
                'name' => 'IDruide',
                'logo_url' => asset('images/partners/idruide.svg'),
                'website_url' => 'https://idruide.com',
                'description' => 'Digital education platform and classroom technology solutions provider strengthening modern inclusive classrooms.',
            ],
        ]);

    $displayPartners = collect($rawPartners)->values()->map(function ($partner): object {
        $name = trim((string) (is_array($partner) ? ($partner['name'] ?? '') : ($partner->name ?? '')));
        $logoUrl = is_array($partner)
            ? ($partner['logo_url'] ?? asset('images/partners/placeholder.svg'))
            : ($partner->logo_url ?? asset('images/partners/placeholder.svg'));
        $websiteUrl = trim((string) (is_array($partner) ? ($partner['website_url'] ?? '') : ($partner->website_url ?? '')));
        $description = trim((string) (is_array($partner) ? ($partner['description'] ?? '') : ($partner->description ?? '')));

        $plainDescription = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($description), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        $hasRichHtml = $description !== strip_tags($description);

        $websiteHost = null;
        if ($websiteUrl !== '') {
            $parsedHost = parse_url($websiteUrl, PHP_URL_HOST);
            if (is_string($parsedHost) && $parsedHost !== '') {
                $websiteHost = preg_replace('/^www\./i', '', $parsedHost);
            }
        }

        return (object) [
            'name' => $name,
            'logo_url' => $logoUrl,
            'website_url' => $websiteUrl !== '' ? $websiteUrl : null,
            'website_host' => $websiteHost,
            'description' => $description,
            'plain_description' => $plainDescription,
            'has_rich_html' => $hasRichHtml,
            'has_description' => $plainDescription !== '',
        ];
    });

    $sectionClasses = $variant === 'embedded'
        ? 'py-12 sm:py-16 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors overflow-hidden'
        : 'py-14 sm:py-18 bg-slate-50 dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-800 transition-colors overflow-hidden';

    $cardSurfaceClasses = $variant === 'embedded'
        ? 'bg-slate-50/70 dark:bg-slate-900'
        : 'bg-white dark:bg-slate-800/95';
@endphp

<!-- Partners & Supporters Slider Section -->
<section
    @if (filled($sectionId)) id="{{ $sectionId }}" @endif
    {{ $attributes->merge(['class' => $sectionClasses]) }}
    x-data="{
        scrollContainer: null,
        timer: null,
        isPaused: false,
        modalOpen: false,
        activePartnerIndex: 0,
        totalPartners: {{ $displayPartners->count() }},
        init() {
            this.scrollContainer = this.$refs.slider;
            this.startAutoplay();
        },
        getStep() {
            if (!this.scrollContainer) return 280;
            const firstCard = this.scrollContainer.querySelector('.snap-start');
            if (!firstCard) return 280;
            const style = window.getComputedStyle(this.scrollContainer);
            const gap = parseFloat(style.columnGap || style.gap) || 24;
            return firstCard.offsetWidth + gap;
        },
        startAutoplay() {
            this.stopAutoplay();
            this.timer = setInterval(() => {
                if (!this.isPaused && !this.modalOpen && this.scrollContainer) {
                    this.scrollNext();
                }
            }, 4000);
        },
        stopAutoplay() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },
        scrollNext() {
            if (this.scrollContainer) {
                const step = this.getStep();
                const maxScroll = this.scrollContainer.scrollWidth - this.scrollContainer.clientWidth;
                if (this.scrollContainer.scrollLeft >= maxScroll - 10) {
                    this.scrollContainer.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    this.scrollContainer.scrollBy({ left: step, behavior: 'smooth' });
                }
            }
        },
        scrollPrev() {
            if (this.scrollContainer) {
                const step = this.getStep();
                if (this.scrollContainer.scrollLeft <= 10) {
                    this.scrollContainer.scrollTo({ left: this.scrollContainer.scrollWidth, behavior: 'smooth' });
                } else {
                    this.scrollContainer.scrollBy({ left: -step, behavior: 'smooth' });
                }
            }
        },
        openModal(index) {
            this.activePartnerIndex = index;
            this.modalOpen = true;
            this.isPaused = true;
            document.body.classList.add('overflow-hidden');
        },
        closeModal() {
            this.modalOpen = false;
            this.isPaused = false;
            document.body.classList.remove('overflow-hidden');
        },
        nextPartnerModal() {
            if (this.totalPartners > 1) {
                this.activePartnerIndex = (this.activePartnerIndex + 1) % this.totalPartners;
            }
        },
        prevPartnerModal() {
            if (this.totalPartners > 1) {
                this.activePartnerIndex = (this.activePartnerIndex - 1 + this.totalPartners) % this.totalPartners;
            }
        }
    }"
    @mouseenter="isPaused = true"
    @mouseleave="if (!modalOpen) isPaused = false"
    @keydown.escape.window="if (modalOpen) closeModal()"
    @keydown.arrow-right.window="if (modalOpen && totalPartners > 1) nextPartnerModal()"
    @keydown.arrow-left.window="if (modalOpen && totalPartners > 1) prevPartnerModal()"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12 space-y-2.5">
            @if ($variant === 'embedded')
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-50 dark:bg-orange-950/50 border border-[#EF7F2E]/20 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E] mb-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                    <span>Collaborative Network</span>
                </div>
            @endif

            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-0">
                {{ $sectionTitle }}
            </h2>

            @if (filled($sectionSubtitle))
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 font-medium leading-relaxed max-w-2xl mx-auto mb-0">
                    {{ $sectionSubtitle }}
                </p>
            @endif
        </div>

        <!-- Slider Container with Generous Arrow Clearance -->
        <div class="relative px-11 sm:px-14 lg:px-16">
            <!-- Previous Arrow Button -->
            <button
                type="button"
                @click="scrollPrev()"
                class="flex absolute left-0 sm:left-1 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/90 dark:border-slate-700 shadow-md hover:bg-[#EF7F2E] hover:text-white hover:border-[#EF7F2E] items-center justify-center transition-all duration-200 cursor-pointer focus:outline-hidden !no-underline"
                aria-label="Previous Partner"
            >
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <!-- Scrollable Track: 1 card on xs, 2 on sm, 3 on md, 4 on lg -->
            <div
                x-ref="slider"
                class="flex items-stretch gap-4 sm:gap-6 overflow-x-auto scroll-smooth py-3 px-0.5 no-scrollbar snap-x snap-mandatory"
                style="scrollbar-width: none; -ms-overflow-style: none;"
            >
                @foreach ($displayPartners as $index => $partner)
                    <article
                        class="snap-start shrink-0 w-full min-w-full sm:w-[calc((100%-1.5rem)/2)] sm:min-w-[calc((100%-1.5rem)/2)] md:w-[calc((100%-3rem)/3)] md:min-w-[calc((100%-3rem)/3)] lg:w-[calc((100%-4.5rem)/4)] lg:min-w-[calc((100%-4.5rem)/4)] {{ $cardSurfaceClasses }} rounded-2xl border border-slate-200/85 dark:border-slate-700/80 shadow-xs hover:shadow-xl hover:shadow-slate-900/5 dark:hover:shadow-black/30 hover:-translate-y-1 hover:border-[#EF7F2E]/45 dark:hover:border-[#EF7F2E]/50 flex flex-col overflow-hidden transition-all duration-300 group/card"
                    >
                        <!-- Subtle Top Brand Gradient Accent -->
                        <div class="h-1 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] opacity-55 group-hover/card:opacity-100 transition-opacity duration-300 shrink-0"></div>

                        <!-- Clickable Showcase & Summary Area -->
                        <button
                            type="button"
                            @click="openModal({{ $index }})"
                            class="flex-1 flex flex-col text-left p-5 pb-4 cursor-pointer focus:outline-hidden"
                            aria-label="View details for {{ $partner->name }}"
                        >
                            <!-- Crisp White Logo Stage (Ensures Dark & Transparent Logos Always Pop) -->
                            <div class="w-full h-24 rounded-xl bg-white dark:bg-white/95 border border-slate-100 dark:border-slate-700/50 px-4 py-3 flex items-center justify-center shadow-2xs group-hover/card:border-[#EF7F2E]/25 transition-colors duration-300 mb-4">
                                <img
                                    src="{{ $partner->logo_url }}"
                                    alt="{{ $partner->name }}"
                                    class="max-h-14 max-w-[85%] object-contain group-hover/card:scale-105 transition-transform duration-300"
                                    loading="lazy"
                                >
                            </div>

                            <!-- Partner Name & Short Description Preview -->
                            <h3 class="text-[15px] font-bold text-slate-900 dark:text-white leading-snug tracking-tight truncate mb-1.5 group-hover/card:text-[#EF7F2E] transition-colors">
                                {{ $partner->name }}
                            </h3>

                            @if ($partner->has_description)
                                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-2 mb-0 min-h-[2.3rem]">
                                    {{ $partner->plain_description }}
                                </p>
                            @else
                                <p class="text-xs text-slate-400 dark:text-slate-500 leading-relaxed line-clamp-2 mb-0 min-h-[2.3rem]">
                                    Valued institutional partner supporting inclusive education &amp; community impact.
                                </p>
                            @endif
                        </button>

                        <!-- Card Action Footer -->
                        <div class="mt-auto px-5 py-3 bg-[#FAF7F2]/80 dark:bg-slate-900/60 border-t border-slate-100 dark:border-slate-700/70 flex items-center justify-between gap-2">
                            <button
                                type="button"
                                @click="openModal({{ $index }})"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors cursor-pointer focus:outline-hidden group/link"
                            >
                                <span>View Details</span>
                                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover/link:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.25" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>

                            @if ($partner->website_url)
                                <a
                                    href="{{ $partner->website_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="Visit {{ $partner->name }} website"
                                    aria-label="Visit {{ $partner->name }} website"
                                    class="w-7 h-7 rounded-lg bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:text-[#EF7F2E] hover:border-[#EF7F2E]/40 inline-flex items-center justify-center transition-all duration-200 shrink-0 !no-underline"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Next Arrow Button -->
            <button
                type="button"
                @click="scrollNext()"
                class="flex absolute right-0 sm:right-1 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200/90 dark:border-slate-700 shadow-md hover:bg-[#EF7F2E] hover:text-white hover:border-[#EF7F2E] items-center justify-center transition-all duration-200 cursor-pointer focus:outline-hidden !no-underline"
                aria-label="Next Partner"
            >
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Partner Detail Modal -->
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
            class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-950/70 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-label="Partner & Supporter Details"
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
                class="relative w-full max-w-2xl lg:max-w-3xl bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-2xl overflow-hidden max-h-[88vh] flex flex-col"
            >
                <!-- Signature MFF Brand Gradient Accent Bar -->
                <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] shrink-0"></div>

                @foreach ($displayPartners as $index => $partner)
                    <div
                        x-show="activePartnerIndex === {{ $index }}"
                        class="flex flex-col min-h-0 flex-1"
                    >
                        <!-- Modal Editorial Header -->
                        <div class="px-6 sm:px-8 pt-6 pb-5 bg-gradient-to-br from-[#FAF7F2] via-white to-orange-50/40 dark:from-slate-900 dark:via-slate-900 dark:to-slate-800/70 border-b border-slate-100 dark:border-slate-800 flex items-start justify-between gap-4 shrink-0">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4 min-w-0">
                                <!-- Elevated Logo Showcase Tile -->
                                <div class="w-24 h-16 sm:w-28 sm:h-20 rounded-2xl bg-white border border-slate-200/80 dark:border-slate-700 shadow-sm p-3 flex items-center justify-center shrink-0">
                                    <img
                                        src="{{ $partner->logo_url }}"
                                        alt="{{ $partner->name }}"
                                        class="max-h-full max-w-full object-contain"
                                    >
                                </div>

                                <div class="min-w-0">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-widest bg-orange-50 dark:bg-orange-950/60 text-[#EF7F2E] border border-[#EF7F2E]/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                        <span>Partner &amp; Supporter</span>
                                    </span>

                                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mt-1.5 mb-0 break-words">
                                        {{ $partner->name }}
                                    </h3>

                                    @if ($partner->website_url)
                                        <a
                                            href="{{ $partner->website_url }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 dark:text-slate-400 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors mt-1 !no-underline"
                                        >
                                            <svg class="w-3.5 h-3.5 text-[#2AAC59] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                            </svg>
                                            <span class="truncate">{{ $partner->website_host ?: $partner->website_url }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <button
                                type="button"
                                @click="closeModal()"
                                class="w-9 h-9 rounded-full bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 hover:text-slate-900 dark:hover:text-white inline-flex items-center justify-center transition-colors cursor-pointer shrink-0 shadow-2xs focus:outline-hidden"
                                aria-label="Close partner details modal"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Scrollable Rich Content Body -->
                        <div class="px-6 sm:px-8 py-6 sm:py-7 overflow-y-auto flex-1">
                            <div class="flex items-center gap-2 mb-3.5">
                                <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]" aria-hidden="true"></span>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                                    About This Partnership
                                </span>
                            </div>

                            @if ($partner->has_description)
                                @if ($partner->has_rich_html)
                                    <div class="page-rich-content text-sm sm:text-[15px] text-slate-700 dark:text-slate-200 leading-relaxed max-w-none">
                                        {!! $partner->description !!}
                                    </div>
                                @else
                                    <p class="text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-8 whitespace-pre-line mb-0">
                                        {{ $partner->description }}
                                    </p>
                                @endif
                            @else
                                <div class="rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70 p-5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                    <strong class="font-semibold text-slate-900 dark:text-white">{{ $partner->name }}</strong> is a valued partner supporting Mehnaz Fatima Foundation&rsquo;s mission of inclusive education, rehabilitation, and sustainable community empowerment.
                                </div>
                            @endif
                        </div>

                        <!-- Modal Sticky Footer -->
                        <div class="px-6 sm:px-8 py-4 bg-[#FAF7F2]/90 dark:bg-slate-800/60 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3 shrink-0">
                            @if ($displayPartners->count() > 1)
                                <div class="inline-flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="prevPartnerModal()"
                                        class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] hover:border-[#EF7F2E]/40 inline-flex items-center justify-center transition-colors cursor-pointer focus:outline-hidden"
                                        aria-label="Previous partner details"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>
                                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 tabular-nums px-1">
                                        {{ $index + 1 }} / {{ $displayPartners->count() }}
                                    </span>
                                    <button
                                        type="button"
                                        @click="nextPartnerModal()"
                                        class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] hover:border-[#EF7F2E]/40 inline-flex items-center justify-center transition-colors cursor-pointer focus:outline-hidden"
                                        aria-label="Next partner details"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            @else
                                <div></div>
                            @endif

                            <div class="flex items-center gap-2.5 ml-auto">
                                @if ($partner->website_url)
                                    <a
                                        href="{{ $partner->website_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-[#EF7F2E] hover:bg-[#D96B1D] shadow-md shadow-orange-500/20 inline-flex items-center gap-2 transition-all duration-200 !no-underline"
                                    >
                                        <span>Visit Website</span>
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </a>
                                @endif

                                <button
                                    type="button"
                                    @click="closeModal()"
                                    class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-colors cursor-pointer focus:outline-hidden"
                                >
                                    Close
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </template>
</section>
