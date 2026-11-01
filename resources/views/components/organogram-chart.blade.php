@props([
    'title' => 'Organogram',
    'subtitle' => 'Our organizational structure ensures transparent leadership, effective management, and seamless coordination across all programs.',
    'nodes' => null,
])

@php
    $allNodes = $nodes ?? rescue(
        fn () => \App\Models\OrganogramNode::query()->active()->ordered()->get(),
        collect(),
        false
    );

    $patrons = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_PATRONS)->values();
    $bods = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_BOD)->values();
    $ceos = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_CEO)->values();
    $departments = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_DEPARTMENTS)->values();
    $subUnits = $allNodes->where('tier', \App\Models\OrganogramNode::TIER_MANAGEMENT)->values();
@endphp

<section {{ $attributes->merge(['class' => 'py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950 transition-colors']) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-14 space-y-1.5">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                {{ $title }}
            </h2>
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

        <!-- Tree Canvas (Horizontally scrollable on small screens, neatly centered on desktop) -->
        <div class="overflow-x-auto pb-8 pt-2 -mx-4 px-4 sm:mx-0 sm:px-0">
            <div class="min-w-[980px] flex flex-col items-center">

                <!-- ================= LEVEL 1: PATRONS ================= -->
                @if ($patrons->isNotEmpty())
                    <div class="flex items-center justify-center gap-6 sm:gap-8 w-full max-w-4xl">
                        @foreach ($patrons as $patron)
                            <div class="w-64 bg-white dark:bg-slate-900 rounded-xl p-3.5 sm:p-4 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow relative">
                                <div class="flex items-center gap-3">
                                    @if ($patron->avatar_url)
                                        <img
                                            src="{{ $patron->avatar_url }}"
                                            alt="{{ $patron->name }}"
                                            class="w-12 h-12 rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 shadow-2xs"
                                            loading="lazy"
                                        >
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs italic text-slate-600 dark:text-slate-400 font-medium">
                                            {{ $patron->role }}
                                        </div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white truncate" title="{{ $patron->name }}">
                                            {{ $patron->name }}
                                        </div>
                                    </div>
                                </div>
                                <!-- Stems to connector -->
                                <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-0 h-6 border-l-2 border-dotted border-[#2AAC59]"></div>
                                <div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-2 h-2 rounded-full bg-[#2AAC59]"></div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Connector bar from Tier 1 Patrons to Tier 2 BoD -->
                    <div class="w-full max-w-4xl h-8 relative mt-6 flex justify-center">
                        <!-- Horizontal Green Dotted Line -->
                        <div class="w-2/3 h-0 border-t-2 border-dotted border-[#2AAC59] absolute top-0"></div>
                        <!-- Central Stem down to BoD -->
                        <div class="w-0 h-8 border-l-2 border-dotted border-[#2AAC59] absolute top-0"></div>
                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-8 -translate-x-1/2 left-1/2"></div>
                    </div>
                @endif

                <!-- ================= LEVEL 2: BOARD OF DIRECTORS (BoDs) ================= -->
                @if ($bods->isNotEmpty())
                    <!-- Horizontal Green Dotted Line linking BoDs -->
                    <div class="w-full max-w-4xl h-6 relative flex justify-center">
                        <div class="w-2/3 h-0 border-t-2 border-dotted border-[#2AAC59] absolute top-0"></div>
                        <!-- Stems dropping into each BoD card -->
                        <div class="w-2/3 flex justify-between absolute top-0">
                            <div class="w-0 h-6 border-l-2 border-dotted border-[#2AAC59] relative">
                                <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                            </div>
                            <div class="w-0 h-6 border-l-2 border-dotted border-[#2AAC59] relative">
                                <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                            </div>
                            <div class="w-0 h-6 border-l-2 border-dotted border-[#2AAC59] relative">
                                <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-center gap-6 sm:gap-8 w-full max-w-4xl">
                        @foreach ($bods as $bod)
                            <div class="w-64 bg-white dark:bg-slate-900 rounded-xl p-3.5 sm:p-4 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow relative">
                                <div class="flex items-center gap-3">
                                    @if ($bod->avatar_url)
                                        <img
                                            src="{{ $bod->avatar_url }}"
                                            alt="{{ $bod->name }}"
                                            class="w-12 h-12 rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 shadow-2xs"
                                            loading="lazy"
                                        >
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs italic text-slate-600 dark:text-slate-400 font-medium">
                                            {{ $bod->role }}
                                        </div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white truncate" title="{{ $bod->name }}">
                                            {{ $bod->name }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Stem from BoD down to CEO -->
                    <div class="h-10 w-0 border-l-2 border-dotted border-[#2AAC59] relative flex items-center justify-center">
                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                    </div>
                @endif

                <!-- ================= LEVEL 3: CEO ================= -->
                @if ($ceos->isNotEmpty())
                    <div class="flex items-center justify-center w-full">
                        @foreach ($ceos as $ceo)
                            <div class="w-72 bg-white dark:bg-slate-900 rounded-xl p-3.5 sm:p-4 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow relative">
                                <div class="flex items-center gap-3">
                                    @if ($ceo->avatar_url)
                                        <img
                                            src="{{ $ceo->avatar_url }}"
                                            alt="{{ $ceo->name }}"
                                            class="w-12 h-12 rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 shadow-2xs"
                                            loading="lazy"
                                        >
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <div class="text-xs italic text-slate-600 dark:text-slate-400 font-medium">
                                            {{ $ceo->role }}
                                        </div>
                                        <div class="text-sm font-bold text-slate-900 dark:text-white truncate" title="{{ $ceo->name }}">
                                            {{ $ceo->name }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Stem directly from CEO down to the 6 Departments -->
                    <div class="h-8 w-0 border-l-2 border-dotted border-[#2AAC59] relative">
                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute top-0 -left-1"></div>
                        <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                    </div>
                @endif

                <!-- ================= LEVEL 4: THE 6 DEPARTMENTS DIRECTLY UNDER CEO ================= -->
                <!-- Academics | CICD | HR | Admin | Finance | IT -->
                @if ($departments->isNotEmpty())
                    <!-- Wide Horizontal Line branching directly from CEO across all 6 Departments -->
                    <div class="w-full max-w-6xl h-8 relative flex justify-center">
                        <div class="w-[92%] h-0 border-t-2 border-dotted border-[#2AAC59] absolute top-0"></div>

                        <!-- 6 Stems dropping into the 6 Department Cards -->
                        <div class="w-[92%] flex justify-between absolute top-0">
                            @foreach ($departments as $dept)
                                <div class="w-0 h-8 border-l-2 border-dotted border-[#2AAC59] relative">
                                    <div class="w-2 h-2 rounded-full bg-[#2AAC59] absolute bottom-0 -left-1"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-stretch justify-center gap-3 sm:gap-4 w-full max-w-6xl">
                        @foreach ($departments as $dept)
                            <div class="flex-1 bg-white dark:bg-slate-900 rounded-xl p-3.5 sm:p-4 shadow-xs border border-slate-200/90 dark:border-slate-800 hover:shadow-md transition-shadow min-h-[82px] flex flex-col justify-center">
                                @if ($dept->name)
                                    <div class="text-xs italic text-slate-600 dark:text-slate-400 font-medium">
                                        {{ $dept->role }}
                                    </div>
                                    <div class="text-sm sm:text-base font-bold text-slate-900 dark:text-white mt-0.5 leading-snug">
                                        {{ $dept->name }}
                                    </div>
                                @else
                                    <div class="text-sm sm:text-base font-bold text-slate-900 dark:text-white text-center py-1">
                                        {{ $dept->role }}
                                    </div>
                                @endif

                                @if ($dept->subtitle)
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">
                                        {{ $dept->subtitle }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- ================= OPTIONAL SUB-UNITS (If configured by admin) ================= -->
                @if ($subUnits->isNotEmpty())
                    <div class="mt-8 flex items-center justify-center gap-4 w-full max-w-4xl">
                        @foreach ($subUnits as $sub)
                            <div class="bg-white dark:bg-slate-900 rounded-xl p-3 shadow-xs border border-slate-200/90 dark:border-slate-800">
                                <div class="text-xs italic text-slate-500">{{ $sub->role }}</div>
                                <div class="text-sm font-bold text-slate-900 dark:text-white">{{ $sub->name }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</section>
