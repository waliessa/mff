@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $heroBgImage ?? $post->breadcrumb_image_url ?? $post->category?->breadcrumb_image_url ?? $siteSettings?->blog_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
    $wordCount = str_word_count(strip_tags($post->description ?? ''));
    $readMinutes = max(1, (int) ceil($wordCount / 200));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $post->title }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ Str::limit(strip_tags($post->subtitle ?: $post->description), 160) }}">

    <!-- OpenGraph / Social Sharing -->
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($post->subtitle ?: $post->description), 160) }}">
    <meta property="og:image" content="{{ $post->image_url }}">
    <meta property="og:type" content="article">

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
        <!-- ================= HERO & BREADCRUMB BANNER WITH IMAGE ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroBgImage }}"
                alt="{{ $post->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-3xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation & Category Badge (Inline) -->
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
                            <a href="{{ route('blogs.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">Blogs</a>
                            @if ($post->category)
                                <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                <a href="{{ route('blogs.index', ['category' => $post->category->slug]) }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                    {{ $post->category->title }}
                                </a>
                            @endif
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $post->title }}</span>
                        </nav>

                        @if ($post->category)
                            <a href="{{ route('blogs.index', ['category' => $post->category->slug]) }}" class="px-2 py-0.5 rounded-md bg-[#EF7F2E] text-white font-semibold text-[11px] tracking-wider uppercase drop-shadow-xs !no-underline hover:bg-[#D96B1D] transition-colors">
                                {{ $post->category->title }}
                            </a>
                        @endif
                    </div>

                    <!-- Post Title -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $post->title }}
                    </h1>

                    <!-- Article Meta Tags -->
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-200/90 pt-1">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $post->date ? $post->date->format('F d, Y') : now()->format('F d, Y') }}</span>
                        </div>
                        <span>&bull;</span>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $readMinutes }} min read</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= ARTICLE BODY & SIDEBAR ================= -->
        <section class="py-12 sm:py-16 lg:py-20 bg-white dark:bg-slate-950">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                    <!-- Left: Main Article Content (8 Cols) -->
                    <div class="lg:col-span-8">
                        <!-- Featured Article Cover Image -->
                        @if (filled($post->image))
                            <div class="mb-8 rounded-2xl overflow-hidden shadow-md border border-slate-200/80 dark:border-slate-800 bg-slate-100 dark:bg-slate-900">
                                <img
                                    src="{{ $post->image_url }}"
                                    alt="{{ $post->title }}"
                                    class="w-full max-h-[500px] object-cover object-center"
                                >
                            </div>
                        @endif

                        <!-- Rich Text Article Body -->
                        <div class="prose prose-slate dark:prose-invert lg:prose-lg max-w-none prose-headings:font-bold prose-headings:tracking-tight prose-headings:text-slate-900 dark:prose-headings:text-white prose-p:leading-relaxed prose-a:text-[#EF7F2E] prose-a:no-underline hover:prose-a:underline prose-img:rounded-2xl">
                            {!! $post->description !!}
                        </div>

                        <!-- Social Share Bar & Tags -->
                        <div
                            class="mt-12 pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4"
                            x-data="{
                                copied: false,
                                copyLink() {
                                    const url = window.location.href;
                                    if (navigator.clipboard && window.isSecureContext) {
                                        navigator.clipboard.writeText(url)
                                            .then(() => this.triggerSuccess())
                                            .catch(() => this.fallbackCopy(url));
                                    } else {
                                        this.fallbackCopy(url);
                                    }
                                },
                                fallbackCopy(text) {
                                    try {
                                        const textArea = document.createElement('textarea');
                                        textArea.value = text;
                                        textArea.style.position = 'fixed';
                                        textArea.style.left = '-999999px';
                                        textArea.style.top = '-999999px';
                                        textArea.setAttribute('readonly', '');
                                        document.body.appendChild(textArea);
                                        textArea.focus();
                                        textArea.select();
                                        const successful = document.execCommand('copy');
                                        document.body.removeChild(textArea);
                                        if (successful) {
                                            this.triggerSuccess();
                                        }
                                    } catch (err) {
                                        console.error('Fallback copy failed: ', err);
                                    }
                                },
                                triggerSuccess() {
                                    this.copied = true;
                                    setTimeout(() => this.copied = false, 2500);
                                }
                            }"
                        >
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-300">
                                <span>Share this story:</span>
                                <!-- Facebook -->
                                <a
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 flex items-center justify-center transition-colors !no-underline"
                                    aria-label="Share on Facebook"
                                >
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                </a>
                                <!-- Twitter / X -->
                                <a
                                    href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(request()->url()) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 flex items-center justify-center transition-colors !no-underline"
                                    aria-label="Share on Twitter"
                                >
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                </a>
                                <!-- LinkedIn -->
                                <a
                                    href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-[#EF7F2E] hover:text-white text-slate-700 dark:text-slate-200 flex items-center justify-center transition-colors !no-underline"
                                    aria-label="Share on LinkedIn"
                                >
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                </a>
                                <!-- Copy Link -->
                                <button
                                    type="button"
                                    @click="copyLink()"
                                    :class="copied ? 'bg-emerald-600 text-white' : 'bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200'"
                                    class="px-3 py-1.5 rounded-full text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                                    title="Copy article link"
                                >
                                    <svg x-show="!copied" class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <svg x-show="copied" x-cloak class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    <span x-text="copied ? 'Link Copied!' : 'Copy Link'"></span>
                                </button>
                            </div>

                            <a href="{{ route('blogs.index') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors !no-underline">
                                <span>&larr; Back to All Articles</span>
                            </a>
                        </div>

                        <!-- Organization Author Box -->
                        <div class="mt-8 p-6 rounded-2xl bg-[#FAF7F2] dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 flex flex-col sm:flex-row items-center sm:items-start gap-4">
                            <img
                                src="{{ $siteSettings?->logo_url ?? asset('images/logo.png') }}"
                                alt="{{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}"
                                class="w-14 h-14 rounded-full object-contain bg-white dark:bg-slate-800 p-1 shadow-xs shrink-0"
                            >
                            <div class="text-center sm:text-left">
                                <h4 class="text-base font-bold text-slate-900 dark:text-white">Mehnaz Fatima Foundation</h4>
                                <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                                    Stimulating lives through quality education &amp; inclusive services. Nurturing children with neurodiverse and general learning abilities across Gilgit-Baltistan since 2008.
                                </p>
                                <div class="mt-3 flex flex-wrap items-center justify-center sm:justify-start gap-3">
                                    <a href="{{ url('/volunteer') }}" class="text-xs font-bold text-[#EF7F2E] hover:underline !no-underline">Volunteer With Us &rarr;</a>
                                    <span class="text-slate-300 dark:text-slate-700">&bull;</span>
                                    <a href="{{ url('/#donate') }}" class="text-xs font-bold text-[#2AAC59] hover:underline !no-underline">Support Our Programs &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Sidebar (4 Cols) -->
                    <aside class="lg:col-span-4 space-y-8">
                        <!-- Categories Widget -->
                        @if ($categories && $categories->isNotEmpty())
                            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-[#EF7F2E]"></span>
                                    <span>Categories</span>
                                </h3>
                                <ul class="space-y-2">
                                    @foreach ($categories as $cat)
                                        <li>
                                            <a
                                                href="{{ route('blogs.index', ['category' => $cat->slug]) }}"
                                                class="flex items-center justify-between text-xs sm:text-sm py-1.5 px-2 rounded-lg hover:bg-slate-50 dark:hover:bg-slate-800/60 transition-colors {{ ($post->category?->id === $cat->id) ? 'font-bold text-[#EF7F2E]' : 'text-slate-700 dark:text-slate-300' }} !no-underline"
                                            >
                                                <span>{{ $cat->title }}</span>
                                                <span class="text-[11px] px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
                                                    {{ $cat->posts_count }}
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Related Articles Widget -->
                        @if ($relatedPosts && $relatedPosts->isNotEmpty())
                            <div class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs">
                                <h3 class="text-base font-bold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-[#EF7F2E]"></span>
                                    <span>Related Stories</span>
                                </h3>
                                <div class="space-y-4">
                                    @foreach ($relatedPosts as $rel)
                                        <article class="flex items-start gap-3 group">
                                            <a href="{{ route('blogs.show', $rel->slug) }}" class="w-20 h-16 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-800 shrink-0 relative !no-underline block">
                                                <img
                                                    src="{{ $rel->image_url }}"
                                                    alt="{{ $rel->title }}"
                                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                                >
                                            </a>
                                            <div class="min-w-0">
                                                <span class="text-[11px] font-semibold text-slate-400 block mb-0.5">
                                                    {{ $rel->date ? $rel->date->format('M d, Y') : now()->format('M d, Y') }}
                                                </span>
                                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug line-clamp-2">
                                                    <a href="{{ route('blogs.show', $rel->slug) }}" class="text-inherit !no-underline">
                                                        {{ $rel->title }}
                                                    </a>
                                                </h4>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Call To Action Widget -->
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-[#EF7F2E] to-[#D96B1D] text-white shadow-md">
                            <span class="text-[11px] font-bold uppercase tracking-wider bg-white/20 px-2.5 py-1 rounded-md inline-block mb-3">
                                Support Inclusion
                            </span>
                            <h3 class="text-lg font-black leading-tight mb-2">Empower Children with Special Needs</h3>
                            <p class="text-xs text-white/90 leading-relaxed mb-5">
                                Help us provide early childhood therapy, assistive learning aids, and scholarships to deserving students across Gilgit-Baltistan.
                            </p>
                            <a
                                href="{{ url('/#donate') }}"
                                class="inline-flex items-center justify-center w-full px-4 py-2.5 rounded-lg bg-white text-[#EF7F2E] font-bold text-xs uppercase tracking-wider hover:bg-slate-50 transition-colors shadow-xs !no-underline"
                            >
                                Donate Now
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
