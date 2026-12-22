@props([
    'member',
])

@php
    $displayRole = $member->designation ?: 'Team Member';
    $profileUrl = route('team.show', $member->slug);
@endphp

<article class="group flex flex-col bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-xl hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/50 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden h-full">
    <a
        href="{{ $profileUrl }}"
        class="flex flex-col flex-1 h-full text-inherit !no-underline focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#EF7F2E]"
    >
        <!-- Top Subtle Hover Accent -->
        <div class="h-1 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        <!-- Portrait Media -->
        <div class="relative w-full aspect-[4/3.6] overflow-hidden bg-slate-100 dark:bg-slate-800">
            <img
                src="{{ $member->photo_url }}"
                alt="{{ $member->name }}"
                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500 ease-out"
                loading="lazy"
            >

            <!-- Subtle Gradient Overlay on Hover -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-slate-950/15 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-between p-4">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-white bg-[#EF7F2E] px-3 py-1.5 rounded-full shadow-md">
                    <span>View Profile</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </span>
            </div>

            @if ($member->is_featured)
                <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/90 dark:bg-slate-950/85 text-[#187A3C] dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70 backdrop-blur-xs shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                    Featured
                </span>
            @endif
        </div>

        <!-- Card Body -->
        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E] dark:text-orange-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E] shrink-0"></span>
                    <span class="truncate">{{ $displayRole }}</span>
                </div>

                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-tight group-hover:text-[#EF7F2E] transition-colors leading-snug">
                    {{ $member->name }}
                </h3>

                @if ($member->qualifications)
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 line-clamp-1">
                        {{ $member->qualifications }}
                    </p>
                @endif

                @if ($member->summary)
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed pt-0.5">
                        {{ $member->summary }}
                    </p>
                @endif
            </div>

            <!-- Card Footer -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-3">
                <span class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] group-hover:text-[#d96b1d] transition-colors">
                    <span>View Profile</span>
                    <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </span>

                @if ($member->teamCategories->isNotEmpty())
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 truncate max-w-[140px]">
                        {{ $member->teamCategories->first()->name }}
                    </span>
                @endif
            </div>
        </div>
    </a>
</article>
