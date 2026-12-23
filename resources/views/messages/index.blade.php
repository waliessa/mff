@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->messages_hero_bg_image_url ?? asset('images/messages/message-breadcrumb.jpg');
    $pageTitle = 'Messages';
    $pageSubtitle = 'Words of vision, gratitude, and purpose from the leadership guiding Mehnaz Fatima Foundation.';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $pageSubtitle }}">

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
    <main class="flex-1" x-data="{ selectedMessage: 'all' }">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $pageTitle }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation & Badge -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex items-center gap-1.5 text-xs text-slate-200 px-2.5 py-1 rounded-md bg-gradient-to-r from-black/80 via-slate-900/60 to-black/30 border border-white/15 font-medium drop-shadow-xs" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-white">Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <a href="{{ url('/about') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>About Us</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">{{ $pageTitle }}</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            Leadership Perspectives
                        </span>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $pageTitle }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                        {{ $pageSubtitle }}
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: INTRO & MESSAGE SWITCHER ================= -->
        <section class="relative overflow-hidden py-12 sm:py-16 bg-white dark:bg-slate-950 transition-colors">
            <div class="pointer-events-none absolute -top-24 left-1/2 -translate-x-1/2 w-[36rem] h-[16rem] rounded-full bg-gradient-to-r from-[#EF7F2E]/10 via-[#FFB82E]/10 to-[#2AAC59]/10 blur-3xl"></div>

            <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-orange-50 text-[#EF7F2E] border border-orange-200/70 dark:bg-orange-950/50 dark:text-orange-400 dark:border-orange-900/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                    <span>Leadership Messages</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                    Words of Vision &amp; Purpose
                </h2>

                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-2xl mx-auto">
                    Read reflections, priorities, and commitments from the patrons, educators, and leaders shaping inclusive education and rehabilitation at Mehnaz Fatima Foundation.
                </p>

                @if ($messages->count() > 1)
                    <div class="pt-3 flex justify-center">
                        <div
                            class="inline-flex flex-wrap items-center justify-center gap-1.5 p-1.5 rounded-2xl bg-slate-100/90 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs"
                            role="tablist"
                            aria-label="Filter messages"
                        >
                            <button
                                type="button"
                                @click="selectedMessage = 'all'"
                                :class="selectedMessage === 'all'
                                    ? 'bg-[#EF7F2E] text-white shadow-sm'
                                    : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/80 dark:hover:bg-slate-800/80'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
                            >
                                All Messages
                            </button>

                            @foreach ($messages as $filterMessage)
                                <button
                                    type="button"
                                    @click="selectedMessage = '{{ $filterMessage->slug }}'"
                                    :class="selectedMessage === '{{ $filterMessage->slug }}'
                                        ? 'bg-[#EF7F2E] text-white shadow-sm'
                                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-white/80 dark:hover:bg-slate-800/80'"
                                    class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all duration-200 cursor-pointer"
                                >
                                    {{ $filterMessage->title }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- ================= SECTION 3: FULL MESSAGE SECTIONS ================= -->
        @forelse ($messages as $item)
            <section
                id="{{ $item->slug }}"
                x-show="selectedMessage === 'all' || selectedMessage === '{{ $item->slug }}'"
                x-transition:enter="transition ease-out duration-250"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="py-12 sm:py-16 lg:py-20 {{ $loop->even ? 'bg-white dark:bg-slate-950' : 'bg-[#F8F5F1] dark:bg-slate-900/40' }} border-t border-slate-200/70 dark:border-slate-800/80 transition-colors"
            >
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                        <!-- Portrait & Designation Column (Sticky on Desktop) -->
                        <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                            <div class="relative group">
                                <!-- Signature MFF Offset Gold Frame -->
                                <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform duration-300 group-hover:translate-x-4 group-hover:translate-y-4"></div>
                                <div class="relative z-10 aspect-[4/5] rounded-3xl overflow-hidden shadow-xl border border-black/5 dark:border-white/10 bg-slate-100 dark:bg-slate-800">
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->title }}"
                                        class="w-full h-full object-cover object-top"
                                        loading="lazy"
                                    >
                                </div>
                            </div>

                            <!-- Author / Title Plaque -->
                            <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/90 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    {{ $item->designation }}
                                </span>

                                <h3 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug">
                                    {{ $item->title }}
                                </h3>

                                @if ($item->is_featured)
                                    <div class="pt-1">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                                            Featured Message
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </aside>

                        <!-- Full Message Editorial Card -->
                        <div class="lg:col-span-8">
                            <article class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm">
                                <!-- Top Brand Accent Bar -->
                                <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59]"></div>

                                <div class="p-6 sm:p-8 lg:p-10 space-y-6">
                                    <!-- Message Header -->
                                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-5">
                                        <div class="space-y-1.5">
                                            <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                                <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                                <span>{{ $item->designation }}</span>
                                            </div>
                                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug">
                                                {{ $item->title }}
                                            </h2>
                                        </div>

                                        <span class="hidden sm:inline-flex w-11 h-11 rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] items-center justify-center shrink-0" aria-hidden="true">
                                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                                <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z" />
                                            </svg>
                                        </span>
                                    </div>

                                    <!-- Full Rich Message Content -->
                                    <div class="page-rich-content prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-200 leading-relaxed">
                                        {!! $item->message !!}
                                    </div>

                                    <!-- Card Footer -->
                                    <div class="pt-5 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
                                        <div class="text-xs sm:text-sm font-semibold text-slate-500 dark:text-slate-400">
                                            — <span class="text-slate-900 dark:text-white font-bold">{{ $item->title }}</span>, {{ $item->designation }}
                                        </div>

                                        <a
                                            href="{{ route('messages.show', $item->slug) }}"
                                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#d96b1d] transition-colors !no-underline"
                                        >
                                            <span>Open Dedicated View</span>
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
        @empty
            <section class="py-16 sm:py-20 bg-[#F8F5F1] dark:bg-slate-900/40 border-t border-slate-200/70 dark:border-slate-800">
                <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl p-8 sm:p-10 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Messages Coming Soon</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-400">
                            Leadership and institutional messages will appear here once published.
                        </p>
                    </div>
                </div>
            </section>
        @endforelse
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
