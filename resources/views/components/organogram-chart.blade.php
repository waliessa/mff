@props([
    'title' => 'Organogram',
    'subtitle' => null,
    'nodes' => null,
])

@php
    $siteSettings = rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $logoUrl = $siteSettings?->logo_url ?? asset('images/logo.png');
    $logoAlt = $siteSettings?->logo_alt ?? ($siteSettings?->school_name ?? 'Mehnaz Fatima Foundation Logo');

    $allNodes = $nodes ?? rescue(
        fn () => \App\Models\OrganogramNode::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $patrons = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_PATRONS)->values();
    $bods = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_BOD)->values();
    $ceos = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_CEO)->values();
    $tier4 = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_DEPARTMENTS)->values();
    $tier5 = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_MANAGEMENT)->values();
    $tier6 = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_TEAMS)->values();

    $tier4Ids = $tier4->pluck('id')->filter()->all();
    $tier5ByParent = $tier5->filter(fn ($n) => filled($n->parent_id) && in_array($n->parent_id, $tier4Ids, true))->groupBy('parent_id');
    $unlinkedTier5 = $tier5->reject(fn ($n) => filled($n->parent_id) && in_array($n->parent_id, $tier4Ids, true))->values();

    $tier5Ids = $tier5->pluck('id')->filter()->all();
    $tier6ByParent = $tier6->filter(fn ($n) => filled($n->parent_id) && in_array($n->parent_id, $tier5Ids, true))->groupBy('parent_id');
    $unlinkedTier6 = $tier6->reject(fn ($n) => filled($n->parent_id) && in_array($n->parent_id, $tier5Ids, true))->values();

    $totalLeafColumns = $tier4->sum(function ($head) use ($tier5ByParent): int {
        $children = $tier5ByParent->get($head->id, collect());

        return max(1, $children->count());
    });

    $minChartWidthClass = $totalLeafColumns >= 6 ? 'min-w-[1160px]' : ($totalLeafColumns >= 4 ? 'min-w-[980px]' : 'min-w-[820px]');

    $hasBelowPatrons = $bods->isNotEmpty() || $ceos->isNotEmpty() || $tier4->isNotEmpty() || $unlinkedTier5->isNotEmpty() || $unlinkedTier6->isNotEmpty();
    $hasBelowBods = $ceos->isNotEmpty() || $tier4->isNotEmpty() || $unlinkedTier5->isNotEmpty() || $unlinkedTier6->isNotEmpty();
    $hasBelowCeo = $tier4->isNotEmpty() || $unlinkedTier5->isNotEmpty() || $unlinkedTier6->isNotEmpty();
@endphp

<section {{ $attributes->merge(['class' => 'py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 transition-colors']) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-2">
            <img
                src="{{ $logoUrl }}"
                alt="{{ $logoAlt }}"
                class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-contain mx-auto drop-shadow-xs"
            >
            @if ($subtitle)
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl mx-auto">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        <!-- Hint for Mobile Screens -->
        <div class="block xl:hidden text-center text-xs text-slate-500 dark:text-slate-400 mb-4 font-medium">
            <span>&larr; Scroll horizontally to view the full organogram &rarr;</span>
        </div>

        <!-- Tree Canvas -->
        <div class="overflow-x-auto pb-8 pt-2 -mx-4 px-4 sm:mx-0 sm:px-0">
            <div class="{{ $minChartWidthClass }} flex flex-col items-center">

                <!-- ================= LEVEL 1: PATRONS (ON TOP) ================= -->
                @if ($patrons->isNotEmpty())
                    <div data-organogram-tier="1" class="flex items-stretch justify-center gap-6 sm:gap-8 w-full max-w-4xl">
                        @foreach ($patrons as $patron)
                            <div class="w-60 bg-white dark:bg-slate-900 rounded-xl px-4 py-3.5 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow relative flex items-center justify-center text-center">
                                <div class="text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                    {{ $patron->role }}
                                </div>

                                @if ($hasBelowPatrons && $patrons->count() > 1)
                                    <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-0 h-6 border-l-2 border-dotted border-[#2AAC59]"></div>
                                    <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-2 h-2 rounded-full bg-[#2AAC59]"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($hasBelowPatrons)
                        @if ($patrons->count() > 1)
                            <div class="w-full max-w-4xl h-8 relative mt-6 flex justify-center">
                                <div class="w-2/3 h-0 border-t-2 border-dotted border-[#2AAC59] absolute top-0"></div>
                                <div class="w-0 h-8 border-l-2 border-dotted border-[#2AAC59] absolute top-0"></div>
                                <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-8 -translate-x-1/2 left-1/2"></div>
                            </div>
                        @else
                            <div class="h-9 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                                <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                                <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                            </div>
                        @endif
                    @endif
                @endif

                <!-- ================= LEVEL 2: BOARD OF DIRECTORS ================= -->
                @if ($bods->isNotEmpty())
                    @if ($patrons->isNotEmpty() && $bods->count() > 1)
                        <div class="w-full max-w-4xl h-6 relative flex justify-center">
                            <div class="w-2/3 h-0 border-t-2 border-dotted border-[#2AAC59] absolute top-0"></div>
                            <div class="w-2/3 flex justify-between absolute top-0">
                                @foreach ($bods as $bodStem)
                                    <div class="w-0 h-6 border-l-2 border-dotted border-[#2AAC59] relative">
                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div data-organogram-tier="2" class="flex items-stretch justify-center gap-6 sm:gap-8 w-full max-w-4xl">
                        @foreach ($bods as $bod)
                            <div class="w-60 bg-white dark:bg-slate-900 rounded-xl px-4 py-3.5 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow flex items-center justify-center text-center">
                                <div class="text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                    {{ $bod->role }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($hasBelowBods)
                        <div class="h-9 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                            <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                            <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                        </div>
                    @endif
                @endif

                <!-- ================= LEVEL 3: CEO ================= -->
                @if ($ceos->isNotEmpty())
                    <div data-organogram-tier="3" class="flex items-center justify-center gap-6 w-full">
                        @foreach ($ceos as $ceo)
                            <div class="w-60 bg-white dark:bg-slate-900 rounded-xl px-4 py-3.5 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow flex items-center justify-center text-center">
                                <div class="text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                    {{ $ceo->role }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($hasBelowCeo)
                        <div class="h-8 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                            <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                            <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                        </div>
                    @endif
                @endif

                <!-- ================= LEVEL 4 BRANCH HEADS & LINKED LEVEL 5 / 6 DEPARTMENTS ================= -->
                @if ($tier4->isNotEmpty())
                    <div data-organogram-tier="4" class="flex items-start justify-center w-full">
                        @foreach ($tier4 as $head)
                            @php
                                $branchChildren = $tier5ByParent->get($head->id, collect())->values();
                                $branchWeight = max(1, $branchChildren->count());
                            @endphp

                            <div
                                class="relative flex flex-col items-center px-1.5"
                                style="flex: {{ $branchWeight }} 1 0%;"
                            >
                                <!-- Top Green Dotted Horizontal Connector Bar across Tier 4 Branches -->
                                @if ($tier4->count() > 1)
                                    @if ($loop->first)
                                        <div class="absolute top-0 left-1/2 right-0 border-t-2 border-dotted border-[#2AAC59]"></div>
                                    @elseif ($loop->last)
                                        <div class="absolute top-0 left-0 right-1/2 border-t-2 border-dotted border-[#2AAC59]"></div>
                                    @else
                                        <div class="absolute top-0 left-0 right-0 border-t-2 border-dotted border-[#2AAC59]"></div>
                                    @endif
                                @endif

                                <!-- Drop Stem into Tier 4 Card -->
                                @if ($ceos->isNotEmpty() || $bods->isNotEmpty() || $patrons->isNotEmpty())
                                    <div class="h-7 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                    </div>
                                @endif

                                <!-- Tier 4 Card (Heading Only) -->
                                <div class="{{ $branchChildren->isNotEmpty() ? 'w-60' : 'w-full max-w-[220px]' }} bg-white dark:bg-slate-900 rounded-xl px-4 py-3.5 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow min-h-[60px] flex items-center justify-center text-center">
                                    <div class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                        {{ $head->role }}
                                    </div>
                                </div>

                                <!-- Linked Tier 5 Children Directly Under This Branch Head -->
                                @if ($branchChildren->isNotEmpty())
                                    <div class="h-7 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                    </div>

                                    <div data-organogram-tier="5" class="flex items-start justify-center w-full">
                                        @foreach ($branchChildren as $dept)
                                            @php
                                                $tier6Children = $tier6ByParent->get($dept->id, collect())->values();
                                            @endphp

                                            <div class="relative flex-1 min-w-0 flex flex-col items-center px-1.5">
                                                <!-- Green Dotted Sub-Branch Horizontal Connector Bar -->
                                                @if ($branchChildren->count() > 1)
                                                    @if ($loop->first)
                                                        <div class="absolute top-0 left-1/2 right-0 border-t-2 border-dotted border-[#2AAC59]"></div>
                                                    @elseif ($loop->last)
                                                        <div class="absolute top-0 left-0 right-1/2 border-t-2 border-dotted border-[#2AAC59]"></div>
                                                    @else
                                                        <div class="absolute top-0 left-0 right-0 border-t-2 border-dotted border-[#2AAC59]"></div>
                                                    @endif
                                                @endif

                                                <!-- Vertical Green Dotted Drop Stem -->
                                                <div class="h-7 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                                                    <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                                </div>

                                                <!-- Tier 5 Card (Heading Only) -->
                                                <div class="w-full bg-white dark:bg-slate-900 rounded-xl px-3 py-3.5 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow min-h-[60px] flex items-center justify-center text-center">
                                                    <div class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                                        {{ $dept->role }}
                                                    </div>
                                                </div>

                                                <!-- Linked Tier 6 Sub-Units Directly Under This Tier 5 Box -->
                                                @if ($tier6Children->isNotEmpty())
                                                    <div class="h-7 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                                    </div>

                                                    <div data-organogram-tier="6" class="w-full space-y-3">
                                                        @foreach ($tier6Children as $unit)
                                                            <div class="w-full bg-white dark:bg-slate-900 rounded-xl px-3 py-3 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow flex items-center justify-center text-center">
                                                                <div class="text-xs font-bold text-slate-900 dark:text-white leading-snug">
                                                                    {{ $unit->role }}
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- ================= UNLINKED OPTIONAL TIER 5 & TIER 6 ROWS (If added without a parent_id) ================= -->
                @foreach ([5 => $unlinkedTier5, 6 => $unlinkedTier6] as $extraTierNumber => $extraTierNodes)
                    @if ($extraTierNodes->isNotEmpty())
                        <div class="h-8 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                            <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                            <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                        </div>

                        <div data-organogram-tier="{{ $extraTierNumber }}" class="flex items-start justify-center w-full max-w-6xl">
                            @foreach ($extraTierNodes as $extraNode)
                                <div class="relative flex-1 min-w-0 max-w-xs flex flex-col items-center px-2">
                                    @if ($extraTierNodes->count() > 1)
                                        @if ($loop->first)
                                            <div class="absolute top-0 left-1/2 right-0 border-t-2 border-dotted border-[#2AAC59]"></div>
                                        @elseif ($loop->last)
                                            <div class="absolute top-0 left-0 right-1/2 border-t-2 border-dotted border-[#2AAC59]"></div>
                                        @else
                                            <div class="absolute top-0 left-0 right-0 border-t-2 border-dotted border-[#2AAC59]"></div>
                                        @endif
                                    @endif

                                    <div class="h-7 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                    </div>

                                    <div class="w-full bg-white dark:bg-slate-900 rounded-xl px-4 py-3.5 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow min-h-[60px] flex items-center justify-center text-center">
                                        <div class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                            {{ $extraNode->role }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach

            </div>
        </div>
    </div>
</section>
