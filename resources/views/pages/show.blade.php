@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $pageTitle = $page->meta_title ?: $page->title;
    $pageDesc = $page->meta_description ?: ($page->subtitle ?: Str::limit(strip_tags($page->content ?? ''), 160));
    $template = in_array($page->template, ['full-page', 'left-sidebar', 'right-sidebar']) ? $page->template : 'full-page';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $pageDesc }}">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if ($siteSettings?->shouldRenderTurnstileWidget() && ! empty(array_intersect(['contact_form', 'newsletter'], $page->appended_components ?? [])))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white">
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            @if ($page->breadcrumb_image_url)
                <img
                    src="{{ $page->breadcrumb_image_url }}"
                    alt="{{ $page->title }}"
                    class="absolute inset-0 w-full h-full object-cover object-center"
                >
            @endif
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation -->
                    <div class="flex flex-wrap items-center gap-2">
                        <nav class="inline-flex flex-wrap items-center gap-1.5 text-[11px] text-white/90 px-2.5 py-0.5 rounded-full bg-black/25 backdrop-blur-sm border border-white/20 font-medium" aria-label="Breadcrumb">
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span class="text-white">Home</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs line-clamp-1 max-w-xs sm:max-w-md">
                                {{ $page->title }}
                            </span>
                        </nav>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $page->title }}
                    </h1>
                    @if ($page->subtitle)
                        <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                            {{ $page->subtitle }}
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: TEMPLATE-BASED PAGE BODY ================= -->
        @php
            $wordCount = str_word_count(strip_tags((string) $page->content));
            $readMinutes = max(1, (int) ceil($wordCount / 200));
        @endphp
        <section class="py-10 sm:py-14 lg:py-16 {{ $template === 'full-page' ? 'bg-gradient-to-b from-[#FAF7F2] via-[#FAF7F2]/60 to-white dark:from-slate-900/60 dark:via-slate-950 dark:to-slate-950' : 'bg-white dark:bg-slate-950' }} transition-colors">
            @if ($template === 'full-page')
                <!-- FULL PAGE / FULL WIDTH TEMPLATE -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">
                        <!-- Top Brand Gradient Accent Bar -->
                        <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59]"></div>

                        <!-- Optional Featured Cover Banner -->
                        @if ($page->image_url)
                            <div class="relative w-full max-h-[460px] overflow-hidden bg-slate-100 dark:bg-slate-800 border-b border-slate-200/70 dark:border-slate-800">
                                <img
                                    src="{{ $page->image_url }}"
                                    alt="{{ $page->title }}"
                                    class="w-full h-full max-h-[460px] object-cover object-center"
                                >
                            </div>
                        @endif

                        <!-- Editorial Content Wrapper -->
                        <div class="px-6 sm:px-10 lg:px-14 py-8 sm:py-10 lg:py-12">
                            <!-- Document Header & Meta Strip -->
                            <header class="pb-6 sm:pb-8 mb-7 sm:mb-9 border-b border-slate-100 dark:border-slate-800 flex flex-col md:flex-row md:items-end justify-between gap-4">
                                <div class="space-y-2 max-w-3xl">
                                    <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                        <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                        <span>{{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</span>
                                    </div>
                                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mb-0">
                                        {{ $page->title }}
                                    </h2>
                                    @if ($page->subtitle)
                                        <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed mb-0">
                                            {{ $page->subtitle }}
                                        </p>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                    @if ($page->published_at)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-[#FAF7F2] dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700">
                                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span>{{ $page->published_at->format('M d, Y') }}</span>
                                        </span>
                                    @endif
                                    @if ($wordCount > 40)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-[#FAF7F2] dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700">
                                            <svg class="w-3.5 h-3.5 text-[#2AAC59]" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>{{ $readMinutes }} min read</span>
                                        </span>
                                    @endif
                                </div>
                            </header>

                            <!-- Rich Article Content -->
                            <div class="custom-page-content page-rich-content max-w-none overflow-x-auto">
                                {!! $page->content !!}
                            </div>

                            <!-- File Download Attachment Box (Full Page) - Shown Only When File is Attached -->
                            @if ($page->has_file_attachment && $page->file_attachment_url)
                                <div class="mt-10 p-5 sm:p-6 rounded-2xl bg-[#FAF7F2] dark:bg-slate-800/60 border border-[#EF7F2E]/25 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-xl bg-[#EF7F2E] text-white flex items-center justify-center shrink-0 shadow-xs">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug mb-0">
                                                {{ $page->file_attachment_label ?: 'Official Document / Attachment' }}
                                            </h3>
                                            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5 mb-0">
                                                Click below to download or view the official document attachment.
                                            </p>
                                        </div>
                                    </div>
                                    <a
                                        href="{{ $page->file_attachment_url }}"
                                        target="_blank"
                                        download
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs sm:text-sm font-bold transition shadow-xs shrink-0 !no-underline"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>{{ $page->file_attachment_label ?: 'Download File' }}</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Subtle Bottom Footer Strip -->
                        <div
                            x-data="{
                                copied: false,
                                copyUrl() {
                                    if (navigator.clipboard && window.isSecureContext) {
                                        navigator.clipboard.writeText(window.location.href).then(() => {
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 2000);
                                        });
                                    }
                                }
                            }"
                            class="px-6 sm:px-10 lg:px-14 py-4 bg-[#FAF7F2]/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3"
                        >
                            <a
                                href="{{ url('/') }}"
                                class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] transition-colors !no-underline"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                <span>Back to Home</span>
                            </a>

                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="copyUrl()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:border-[#EF7F2E] hover:text-[#EF7F2E] transition-colors cursor-pointer"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                    </svg>
                                    <span x-text="copied ? 'Link Copied!' : 'Share Page'">Share Page</span>
                                </button>
                                <a
                                    href="{{ route('contact') }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs font-bold transition-colors !no-underline"
                                >
                                    <span>Contact Us</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

            @else
                <!-- TWO-COLUMN TEMPLATE (LEFT OR RIGHT SIDEBAR) -->
                @php
                    $hasSidebarContent = $page->has_sidebar_content;
                    $hasFileDownload = $page->has_file_attachment && $page->file_attachment_url && in_array('file_download', $page->sidebar_widgets ?? []);
                    $hasContactCard = in_array('contact_card', $page->sidebar_widgets ?? []);
                    $hasRecentUpdates = in_array('recent_updates', $page->sidebar_widgets ?? []) && ($sidebarRecentUpdates ?? collect())->isNotEmpty();
                    $hasQuickLinks = in_array('quick_links', $page->sidebar_widgets ?? []);
                    $hasAnySidebar = $hasSidebarContent || $hasFileDownload || $hasContactCard || $hasRecentUpdates || $hasQuickLinks;
                @endphp

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 {{ $hasAnySidebar ? 'lg:grid-cols-12' : '' }} gap-8 lg:gap-12 items-start">
                        <!-- Main Content Column -->
                        <div class="{{ $hasAnySidebar ? 'lg:col-span-8' : 'w-full' }} {{ $hasAnySidebar && $template === 'left-sidebar' ? 'order-1 lg:order-2' : 'order-1' }} space-y-6">
                            <!-- Featured Image -->
                            @if ($page->image_url)
                                <div class="aspect-[16/10] sm:aspect-[16/9] w-full rounded-2xl sm:rounded-3xl overflow-hidden bg-slate-100 dark:bg-slate-800 shadow-md border border-slate-200/80 dark:border-slate-800">
                                    <img src="{{ $page->image_url }}" alt="{{ $page->title }}" class="w-full h-full object-cover">
                                </div>
                            @endif

                            <!-- Rich Article Content -->
                            <div class="custom-page-content page-rich-content overflow-x-auto">
                                {!! $page->content !!}
                            </div>
                        </div>

                        @if ($hasAnySidebar)
                            <!-- Sidebar Column -->
                            <aside class="lg:col-span-4 {{ $template === 'left-sidebar' ? 'order-2 lg:order-1' : 'order-2' }} space-y-6">
                            <!-- File Download Widget (In Sidebar) - Shown Only When File is Attached -->
                            @if ($page->has_file_attachment && $page->file_attachment_url && in_array('file_download', $page->sidebar_widgets ?? []))
                                <div class="p-5 sm:p-6 rounded-2xl bg-orange-50/80 dark:bg-slate-900 border border-orange-200/80 dark:border-slate-800 shadow-xs space-y-3">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-[#EF7F2E] text-white flex items-center justify-center shrink-0 shadow-xs">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                                {{ $page->file_attachment_label ?: 'Download Attachment' }}
                                            </h3>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                                Official document
                                            </p>
                                        </div>
                                    </div>
                                    <a
                                        href="{{ $page->file_attachment_url }}"
                                        target="_blank"
                                        download
                                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#EF7F2E] hover:bg-[#D96B1D] text-white text-xs font-bold transition shadow-xs !no-underline"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        <span>{{ $page->file_attachment_label ?: 'Download File' }}</span>
                                    </a>
                                </div>
                            @endif

                            <!-- Custom Sidebar Content (Shown Only If Actually Provided) -->
                            @if ($page->has_sidebar_content)
                                <div class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                                    <div class="custom-page-content page-rich-content !text-xs sm:!text-sm">
                                        {!! $page->sidebar_content !!}
                                    </div>
                                </div>
                            @endif

                            <!-- Quick Links Widget (If Enabled) -->
                            @if ($hasQuickLinks)
                                <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                                    <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                                        <span>Quick Help &amp; Resources</span>
                                    </h3>
                                    <ul class="space-y-2 text-xs font-semibold text-slate-700 dark:text-slate-200">
                                        <li>
                                            <a href="{{ url('/#beliefs') }}" class="flex items-center gap-2 hover:text-[#EF7F2E] transition-colors !no-underline">
                                                <span class="text-[#EF7F2E] font-bold">&rsaquo;</span>
                                                <span>Academic &amp; Inclusive Programs</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('updates.index') }}" class="flex items-center gap-2 hover:text-[#EF7F2E] transition-colors !no-underline">
                                                <span class="text-[#EF7F2E] font-bold">&rsaquo;</span>
                                                <span>Latest News &amp; Events</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('contact') }}" class="flex items-center gap-2 hover:text-[#EF7F2E] transition-colors !no-underline">
                                                <span class="text-[#EF7F2E] font-bold">&rsaquo;</span>
                                                <span>Help Desk &amp; Inquiries</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            @endif

                            <!-- Contact Card Widget (Shown Only When Enabled in Sidebar Widgets) -->
                            @if ($hasContactCard)
                                <div class="p-5 sm:p-6 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                                <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                                    <span>Contact &amp; Inquiries</span>
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                                    For admissions, appointments, or queries regarding this page:
                                </p>
                                <div class="space-y-2 text-xs font-semibold text-slate-700 dark:text-slate-200 pt-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>+92 (5811) 455-200</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <a href="mailto:info@mehnazfatima.org" class="hover:underline text-[#EF7F2E] !no-underline">info@mehnazfatima.org</a>
                                    </div>
                                </div>
                                </div>
                            @endif

                            <!-- Recent Updates (Shown Only When Enabled & Available) -->
                            @if ($hasRecentUpdates)
                                <div class="p-5 sm:p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-4">
                                    <h3 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                                        <span>Recent News &amp; Events</span>
                                    </h3>
                                    <div class="space-y-3">
                                        @foreach ($sidebarRecentUpdates as $u)
                                            <a href="{{ route('updates.show', $u->slug) }}" class="block group !no-underline">
                                                <div class="text-xs font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors line-clamp-2 leading-snug">
                                                    {{ $u->title }}
                                                </div>
                                                <div class="text-[11px] text-slate-400 mt-1">
                                                    {{ $u->formatted_date }}
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </aside>
                    @endif
                    </div>
                </div>
            @endif
        </section>

        <!-- ================= SECTION 3: APPENDED DYNAMIC COMPONENTS ================= -->
        @if (!empty($page->appended_components))
            @foreach ($page->appended_components as $componentKey)
                @if (view()->exists("pages.components.{$componentKey}"))
                    @include("pages.components.{$componentKey}")
                @endif
            @endforeach
        @endif
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
