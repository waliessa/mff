@props([
    'member',
    'currentCategory' => null,
])

@php
    $displayRole = $member->getRoleForCategory($currentCategory);
    $memberPayload = [
        'id' => $member->id,
        'name' => $member->name,
        'slug' => $member->slug,
        'designation' => $displayRole,
        'category_name' => $member->category_name,
        'department' => $member->department,
        'photo_url' => $member->photo_url,
        'summary' => $member->summary,
        'bio' => $member->bio,
        'qualifications' => $member->qualifications,
        'email' => $member->email,
        'phone' => $member->phone,
        'linkedin_url' => $member->linkedin_url,
        'twitter_url' => $member->twitter_url,
        'website_url' => $member->website_url,
        'expertise_areas' => $member->expertise_areas ?? [],
        'achievements' => $member->achievements ?? [],
    ];
@endphp

<article
    class="group flex flex-col justify-between bg-white dark:bg-slate-900 rounded-xl border border-slate-200/90 dark:border-slate-800 shadow-2xs hover:shadow-lg hover:border-orange-300 dark:hover:border-slate-700 transition-all duration-300 overflow-hidden cursor-pointer h-full max-w-[300px] w-full mx-auto"
    @click="openProfile({{ json_encode($memberPayload) }})"
>
    <div>
        <!-- Full-Width Portrait Photo (Compact Aspect Ratio, Flush with Top & Edges) -->
        <div class="w-full aspect-[4/3] overflow-hidden bg-slate-100 dark:bg-slate-800 relative">
            <img
                src="{{ $member->photo_url }}"
                alt="{{ $member->name }}"
                class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500 ease-out"
                loading="lazy"
            >

            <!-- Subtle hover badge indicator -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-2.5">
                <span class="inline-flex items-center gap-1 text-xs font-bold text-white bg-[#EF7F2E] px-2.5 py-0.5 rounded-full shadow-md">
                    <span>View Profile</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Details Container (under photo) -->
        <div class="p-3.5 sm:p-4 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-[#EF7F2E] dark:text-orange-400">
                {{ $displayRole }}
            </div>

            <h3 class="text-sm font-bold text-slate-900 dark:text-white tracking-tight group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-1">
                {{ $member->name }}
            </h3>

            @if ($member->summary)
                <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed pt-0.5">
                    {{ $member->summary }}
                </p>
            @endif
        </div>
    </div>

    <!-- Card Action Footer -->
    <div class="px-3.5 pb-3.5 sm:px-4 sm:pb-4 pt-0 flex items-center justify-between text-xs font-semibold text-[#EF7F2E]">
        <button
            type="button"
            class="inline-flex items-center gap-1 group-hover:gap-1.5 transition-all text-[#EF7F2E] hover:text-[#d96b1d] cursor-pointer text-xs"
        >
            <span>View Details</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        @if ($member->department)
            <span class="text-xs font-normal text-slate-400 dark:text-slate-500 truncate max-w-[120px]">
                {{ $member->department }}
            </span>
        @endif
    </div>
</article>
