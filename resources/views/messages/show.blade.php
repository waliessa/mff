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
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $message->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation -->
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
                            <a href="{{ route('messages.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>Messages</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $message->title }}</span>
                        </nav>
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $message->title }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: FULL MESSAGE SHOWCASE ================= -->
        <section class="py-10 sm:py-14 lg:py-16 bg-[#F8F5F1] dark:bg-slate-900/50 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <!-- Portrait Sidebar -->
                    <aside class="lg:col-span-4 lg:sticky lg:top-28">
                        <div class="relative group">
                            <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4"></div>
                            <div class="relative z-10 aspect-[4/5] rounded-3xl overflow-hidden shadow-xl border border-black/5 dark:border-white/10 bg-slate-100 dark:bg-slate-800">
                                <img
                                    src="{{ $message->image_url }}"
                                    alt="{{ $message->head_name ?: $message->title }}"
                                    class="w-full h-full object-cover object-top"
                                >
                                @if ($message->is_featured)
                                    <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/90 dark:bg-slate-950/85 text-[#187A3C] dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70 backdrop-blur-xs shadow-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                                        Featured
                                    </span>
                                @endif
                            </div>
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
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                            {{ $message->title }}
                                        </h2>
                                    </div>

                                    <span class="hidden sm:inline-flex w-11 h-11 rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-[#EF7F2E] items-center justify-center shrink-0" aria-hidden="true">
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24">
                                            <path d="M4.583 17.321C3.553 16.227 3 15 3 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179zm10 0C13.553 16.227 13 15 13 13.011c0-3.5 2.457-6.637 6.03-8.188l.893 1.378c-3.335 1.804-3.987 4.145-4.247 5.621.537-.278 1.24-.375 1.929-.311 1.804.167 3.226 1.648 3.226 3.489a3.5 3.5 0 01-3.5 3.5c-1.073 0-2.099-.49-2.748-1.179z" />
                                        </svg>
                                    </span>
                                </div>

                                <div class="page-rich-content prose prose-slate dark:prose-invert max-w-none text-slate-700 dark:text-slate-200 leading-relaxed">
                                    {!! $message->message !!}
                                </div>

                                <!-- Signature: Head Name & Designation at the End -->
                                <div class="pt-6 border-t border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                                    <div class="space-y-1 border-l-4 border-[#EF7F2E] pl-4">
                                        @if (filled($message->head_name))
                                            <p class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug !mb-0">
                                                {{ $message->head_name }}
                                            </p>
                                        @endif
                                        <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-[#EF7F2E] dark:text-orange-400 !mb-0">
                                            {{ $message->designation }}
                                        </p>
                                    </div>

                                    <a
                                        href="{{ route('messages.index') }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-[#EF7F2E] text-slate-700 hover:text-white dark:bg-slate-800 dark:hover:bg-[#EF7F2E] dark:text-slate-200 text-xs sm:text-sm font-bold transition-colors !no-underline shrink-0"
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
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">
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
                                            <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-tight group-hover:text-[#EF7F2E] transition-colors leading-snug">
                                                {{ $other->title }}
                                            </h3>
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 line-clamp-3 leading-relaxed">
                                                {{ $other->excerpt }}
                                            </p>
                                        </div>

                                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 space-y-2">
                                            <div class="space-y-0.5">
                                                @if (filled($other->head_name))
                                                    <p class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white !mb-0">
                                                        {{ $other->head_name }}
                                                    </p>
                                                @endif
                                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#EF7F2E] dark:text-orange-400 !mb-0">
                                                    {{ $other->designation }}
                                                </p>
                                            </div>

                                            <div class="flex items-center text-xs font-bold text-slate-600 dark:text-slate-300 group-hover:text-[#EF7F2E] transition-colors pt-1">
                                                <span>Read Full Message</span>
                                                <svg class="w-4 h-4 ml-1.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </div>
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
