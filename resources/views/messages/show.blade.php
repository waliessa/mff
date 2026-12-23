@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $message->breadcrumb_image_url ?? $siteSettings?->messages_hero_bg_image_url ?? asset('images/messages/message-breadcrumb.jpg');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $message->title }} — Messages — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $message->excerpt }}">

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
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $message->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation & Designation Badge -->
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
                            <a href="{{ route('messages.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>Messages</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $message->title }}</span>
                        </nav>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                            {{ $message->designation }}
                        </span>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        {{ $message->title }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: FULL MESSAGE SHOWCASE ================= -->
        <section class="py-10 sm:py-14 lg:py-16 bg-[#F8F5F1] dark:bg-slate-900/50 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <!-- Portrait & Designation Sidebar -->
                    <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                        <div class="relative group">
                            <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4"></div>
                            <div class="relative z-10 aspect-[4/5] rounded-3xl overflow-hidden shadow-xl border border-black/5 dark:border-white/10 bg-slate-100 dark:bg-slate-800">
                                <img
                                    src="{{ $message->image_url }}"
                                    alt="{{ $message->title }}"
                                    class="w-full h-full object-cover object-top"
                                >
                            </div>
                        </div>

                        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-orange-100/90 text-[#EF7F2E] dark:bg-orange-950/60 dark:text-orange-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                {{ $message->designation }}
                            </span>

                            <h2 class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug">
                                {{ $message->title }}
                            </h2>

                            @if ($message->is_featured)
                                <div class="pt-1">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                                        Featured Message
                                    </span>
                                </div>
                            @endif
                        </div>
                    </aside>

                    <!-- Editorial Full Message Content -->
                    <div class="lg:col-span-8">
                        <article class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm">
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59]"></div>

                            <div class="p-6 sm:p-8 lg:p-10 space-y-6">
                                <div class="flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-5">
                                    <div class="space-y-1.5">
                                        <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                            <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                            <span>Full Message</span>
                                        </div>
                                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug">
                                            {{ $message->title }}
                                        </h2>
                                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">
                                            {{ $message->designation }}
                                        </p>
                                    </div>
                                </div>

                                <div class="page-rich-content prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-200 leading-relaxed">
                                    {!! $message->message !!}
                                </div>

                                <div class="pt-6 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
                                    <a
                                        href="{{ route('messages.index') }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#EF7F2E] text-slate-700 hover:text-white dark:bg-slate-800 dark:hover:bg-[#EF7F2E] dark:text-slate-200 text-xs sm:text-sm font-bold transition-colors !no-underline"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        <span>Back to All Messages</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: OTHER MESSAGES ================= -->
        @if ($otherMessages->isNotEmpty())
            <section class="py-12 sm:py-16 bg-white dark:bg-slate-950 border-t border-slate-200/80 dark:border-slate-800 transition-colors">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-wrap items-end justify-between gap-4 mb-8 sm:mb-10">
                        <div class="space-y-1.5">
                            <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>More Perspectives</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                Other Leadership Messages
                            </h2>
                        </div>

                        <a
                            href="{{ route('messages.index') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#d96b1d] transition-colors !no-underline"
                        >
                            <span>View All Messages</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($otherMessages as $other)
                            <article class="group flex flex-col bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-xs hover:shadow-xl hover:border-[#EF7F2E]/40 hover:-translate-y-1.5 transition-all duration-300 overflow-hidden h-full">
                                <a
                                    href="{{ route('messages.show', $other->slug) }}"
                                    class="flex flex-col flex-1 h-full text-inherit !no-underline focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#EF7F2E]"
                                >
                                    <div class="h-1 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59] opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                    <div class="relative w-full aspect-[4/3.4] overflow-hidden bg-slate-100 dark:bg-slate-800">
                                        <img
                                            src="{{ $other->image_url }}"
                                            alt="{{ $other->title }}"
                                            class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500 ease-out"
                                            loading="lazy"
                                        >
                                    </div>

                                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between gap-4">
                                        <div class="space-y-2">
                                            <div class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E] dark:text-orange-400">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E] shrink-0"></span>
                                                <span class="truncate">{{ $other->designation }}</span>
                                            </div>
                                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-tight group-hover:text-[#EF7F2E] transition-colors leading-snug">
                                                {{ $other->title }}
                                            </h3>
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-3 leading-relaxed">
                                                {{ $other->excerpt }}
                                            </p>
                                        </div>

                                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center text-xs sm:text-sm font-bold text-[#EF7F2E] group-hover:text-[#d96b1d] transition-colors">
                                            <span>Read Full Message</span>
                                            <svg class="w-4 h-4 ml-1.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            </article>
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
