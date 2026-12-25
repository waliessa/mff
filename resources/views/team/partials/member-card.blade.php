@props([
    'member',
    'showCategoryBadge' => false,
])

@php
    $displayRole = $member->designation ?: 'Team Member';
    $profileUrl = route('team.show', $member->slug);
@endphp

<article class="group flex flex-col bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-lg hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/50 hover:-translate-y-1 transition-all duration-300 overflow-hidden h-full">
    <a
        href="{{ $profileUrl }}"
        class="flex flex-col flex-1 h-full text-inherit !no-underline focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#EF7F2E]"
    >
        <!-- Top Brand Hover Accent -->
        <div class="h-1 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        <!-- Portrait Media -->
        <div class="relative w-full aspect-[4/3.8] overflow-hidden bg-slate-100 dark:bg-slate-800">
            <img
                src="{{ $member->photo_url }}"
                alt="{{ $member->name }}"
                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500 ease-out"
                loading="lazy"
            >

            <!-- Subtle Bottom Hover Scrim -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-950/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

            @if ($member->is_featured)
                <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/95 dark:bg-slate-950/85 text-[#187A3C] dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70 backdrop-blur-xs shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                    Featured
                </span>
            @endif

            @if ($showCategoryBadge && $member->teamCategories->isNotEmpty())
                <span class="absolute bottom-2.5 left-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-white/90 dark:bg-slate-950/85 text-slate-700 dark:text-slate-200 border border-white/50 dark:border-slate-700 backdrop-blur-xs shadow-xs max-w-[85%] truncate">
                    {{ $member->teamCategories->first()->name }}
                </span>
            @endif
        </div>

        <!-- Compact Card Body -->
        <div class="p-4 flex-1 flex flex-col">
            <div
                class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#EF7F2E] dark:text-orange-400 leading-tight"
                title="{{ $displayRole }}"
            >
                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E] shrink-0"></span>
                <span class="truncate">{{ $displayRole }}</span>
            </div>

            <h3 class="mt-1.5 mb-0 text-[15px] font-extrabold text-slate-900 dark:text-white tracking-tight group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-1" title="{{ $member->name }}">
                {{ $member->name }}
            </h3>

            @if ($member->qualifications)
                <p class="mt-1 mb-0 text-xs font-medium text-slate-500 dark:text-slate-400 leading-snug line-clamp-1" title="{{ $member->qualifications }}">
                    {{ $member->qualifications }}
                </p>
            @endif

            @if ($member->summary)
                <p class="mt-2 mb-0 text-xs text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-2">
                    {{ $member->summary }}
                </p>
            @endif
        </div>

        <!-- Sleek Tinted Card Footer -->
        <div class="mt-auto px-4 py-2.5 bg-[#FAF7F2]/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between gap-2">
            <span class="text-xs font-bold text-slate-700 dark:text-slate-200 group-hover:text-[#EF7F2E] transition-colors">
                View Profile
            </span>

            <span class="w-6 h-6 rounded-full bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] group-hover:bg-[#EF7F2E] group-hover:text-white inline-flex items-center justify-center transition-all duration-200 shrink-0" aria-hidden="true">
                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </span>
        </div>
    </a>
</article>
