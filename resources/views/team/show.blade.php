@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->team_hero_bg_image_url ?? $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $displayRole = $teamMember->designation ?: 'Team Member';
    $primaryCategory = $teamMember->teamCategories->first();
    $metaDescription = $teamMember->summary ?: strip_tags((string) $teamMember->bio) ?: "{$teamMember->name} — {$displayRole} at Mehnaz Fatima Foundation.";
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $teamMember->name }} — Our Team — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($metaDescription, 160) }}">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $teamMember->name }} — Mehnaz Fatima Foundation"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation & Category Badge -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex flex-wrap items-center gap-1.5 text-[11px] text-white/90 px-2.5 py-0.5 rounded-full bg-black/25 backdrop-blur-sm border border-white/20 font-medium" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-white">Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ route('team') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>Our Team</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $teamMember->name }}</span>
                        </nav>

                        @if ($primaryCategory)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                {{ $primaryCategory->name }}
                            </span>
                        @endif
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $teamMember->name }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: TEAM MEMBER PROFILE SHOWCASE ================= -->
        <section class="py-10 sm:py-14 lg:py-16 bg-[#F8F5F1] dark:bg-slate-900/50 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <!-- Left Column: Portrait & Quick Profile Card (Sticky on Desktop) -->
                    <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                        <!-- Portrait with Signature MFF Offset Gold Frame -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform duration-300 group-hover:translate-x-4 group-hover:translate-y-4"></div>
                            <div class="relative z-10 aspect-[4/5] rounded-3xl overflow-hidden shadow-xl border border-black/5 dark:border-white/10 bg-slate-100 dark:bg-slate-800">
                                <img
                                    src="{{ $teamMember->photo_url }}"
                                    alt="{{ $teamMember->name }}"
                                    class="w-full h-full object-cover object-top"
                                >
                            </div>
                        </div>

                        <!-- Quick Profile Details & Contact Card -->
                        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-5">
                            <div class="space-y-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/90 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    {{ $displayRole }}
                                </span>

                                <h2 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug">
                                    {{ $teamMember->name }}
                                </h2>

                                @if ($teamMember->qualifications)
                                    <p class="text-xs sm:text-sm font-medium text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $teamMember->qualifications }}
                                    </p>
                                @endif
                            </div>

                            @if ($teamMember->teamCategories->isNotEmpty())
                                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 space-y-2">
                                    <span class="block text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                                        Categories
                                    </span>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($teamMember->teamCategories as $category)
                                            <a
                                                href="{{ route('team.category', $category->slug) }}"
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-orange-100 text-slate-700 hover:text-[#EF7F2E] dark:bg-slate-800 dark:hover:bg-orange-950/60 dark:text-slate-200 dark:hover:text-orange-300 transition-colors !no-underline"
                                            >
                                                {{ $category->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($teamMember->email || $teamMember->phone || $teamMember->linkedin_url || $teamMember->twitter_url || $teamMember->website_url)
                                <div class="pt-4 border-t border-slate-100 dark:border-slate-800 space-y-3 text-xs sm:text-sm">
                                    <span class="block text-[11px] font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500">
                                        Contact &amp; Links
                                    </span>

                                    @if ($teamMember->email)
                                        <a
                                            href="mailto:{{ $teamMember->email }}"
                                            class="flex items-center gap-2.5 text-slate-700 dark:text-slate-300 hover:text-[#EF7F2E] transition-colors !no-underline"
                                        >
                                            <span class="w-8 h-8 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                            </span>
                                            <span class="truncate">{{ $teamMember->email }}</span>
                                        </a>
                                    @endif

                                    @if ($teamMember->phone)
                                        <a
                                            href="tel:{{ preg_replace('/[^+\d]/', '', $teamMember->phone) }}"
                                            class="flex items-center gap-2.5 text-slate-700 dark:text-slate-300 hover:text-[#EF7F2E] transition-colors !no-underline"
                                        >
                                            <span class="w-8 h-8 rounded-xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                            </span>
                                            <span>{{ $teamMember->phone }}</span>
                                        </a>
                                    @endif

                                    @if ($teamMember->linkedin_url || $teamMember->twitter_url || $teamMember->website_url)
                                        <div class="flex items-center gap-2 pt-1">
                                            @if ($teamMember->linkedin_url)
                                                <a
                                                    href="{{ $teamMember->linkedin_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-[#0077b5] text-slate-600 hover:text-white dark:bg-slate-800 dark:hover:bg-[#0077b5] flex items-center justify-center transition-colors"
                                                    title="LinkedIn Profile"
                                                    aria-label="LinkedIn Profile"
                                                >
                                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                                </a>
                                            @endif

                                            @if ($teamMember->twitter_url)
                                                <a
                                                    href="{{ $teamMember->twitter_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-900 text-slate-600 hover:text-white dark:bg-slate-800 dark:hover:bg-slate-700 flex items-center justify-center transition-colors"
                                                    title="Twitter / X Profile"
                                                    aria-label="Twitter / X Profile"
                                                >
                                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                                </a>
                                            @endif

                                            @if ($teamMember->website_url)
                                                <a
                                                    href="{{ $teamMember->website_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-[#EF7F2E] text-slate-600 hover:text-white dark:bg-slate-800 dark:hover:bg-[#EF7F2E] flex items-center justify-center transition-colors"
                                                    title="Personal Website"
                                                    aria-label="Personal Website"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </aside>

                    <!-- Right Column: Editorial Biography, Expertise & Achievements -->
                    <div class="lg:col-span-8 space-y-6">
                        <article class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm">
                            <!-- Top Brand Accent Bar -->
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59]"></div>

                            <div class="p-6 sm:p-8 lg:p-10 space-y-7">
                                <!-- Profile Header -->
                                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-5">
                                    <div class="space-y-1.5">
                                        <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                            <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                            <span>Full Profile &amp; Biography</span>
                                        </div>
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                            {{ $teamMember->name }}
                                        </h2>
                                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">
                                            {{ $displayRole }}
                                        </p>
                                    </div>

                                    @if ($teamMember->is_featured)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                                            Featured Leader
                                        </span>
                                    @endif
                                </div>

                                <!-- Lead Summary Callout -->
                                @if (filled($teamMember->summary))
                                    <div class="rounded-2xl bg-[#F8F5F1] dark:bg-slate-800/60 border-l-4 border-[#EF7F2E] px-5 py-4">
                                        <p class="text-sm sm:text-base font-medium text-slate-700 dark:text-slate-200 leading-relaxed">
                                            {{ $teamMember->summary }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Rich Biography Content -->
                                <div class="page-rich-content prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-200 leading-relaxed">
                                    @if (filled($teamMember->bio))
                                        {!! $teamMember->bio !!}
                                    @else
                                        <p>{{ $teamMember->summary ?: 'Profile narrative coming soon.' }}</p>
                                    @endif
                                </div>

                                <!-- Areas of Expertise -->
                                @if (! empty($teamMember->expertise_areas))
                                    <div class="pt-6 border-t border-slate-100 dark:border-slate-800 space-y-3">
                                        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-900 dark:text-white">
                                            Areas of Expertise &amp; Specialization
                                        </h3>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($teamMember->expertise_areas as $tag)
                                                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-900/60">
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Key Highlights & Contributions -->
                                @if (! empty($teamMember->achievements))
                                    <div class="pt-6 border-t border-slate-100 dark:border-slate-800 space-y-3.5">
                                        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-900 dark:text-white">
                                            Key Highlights &amp; Contributions
                                        </h3>
                                        <ul class="space-y-2.5">
                                            @foreach ($teamMember->achievements as $achievement)
                                                <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50/90 dark:bg-slate-800/50 border border-slate-200/60 dark:border-slate-800 text-xs sm:text-sm text-slate-700 dark:text-slate-200 leading-relaxed">
                                                    <span class="w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-950/70 text-[#2AAC59] flex items-center justify-center shrink-0 mt-0.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    </span>
                                                    <span>{{ $achievement }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Back Navigation -->
                                <div class="pt-6 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
                                    <a
                                        href="{{ route('team') }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#EF7F2E] text-slate-700 hover:text-white dark:bg-slate-800 dark:hover:bg-[#EF7F2E] dark:text-slate-200 text-xs sm:text-sm font-bold transition-colors !no-underline"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        <span>Back to Our Team</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: RELATED TEAM MEMBERS ================= -->
        @if ($relatedMembers->isNotEmpty())
            <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-wrap items-end justify-between gap-4 mb-8 sm:mb-10">
                        <div class="space-y-1.5">
                            <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>Our People</span>
                            </div>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                                Meet More of Our Team
                            </h2>
                        </div>

                        <a
                            href="{{ route('team') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#d96b1d] transition-colors !no-underline"
                        >
                            <span>View All Team Members</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6">
                        @foreach ($relatedMembers as $relatedMember)
                            @include('team.partials.member-card', ['member' => $relatedMember, 'showCategoryBadge' => true])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
