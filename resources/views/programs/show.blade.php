<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $program->title }} - Mehnaz Fatima Foundation</title>
    <meta name="description" content="{{ Str::limit($program->summary, 160) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ rescue(fn () => \App\Models\SiteSetting::current()->favicon_url, asset('images/logo.png'), false) }}">
    <link rel="shortcut icon" href="{{ rescue(fn () => \App\Models\SiteSetting::current()->favicon_url, asset('images/logo.png'), false) }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-emerald-600 selection:text-white bg-white dark:bg-slate-950">
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content -->
    <main
        class="flex-1"
        x-data="{
            lightboxOpen: false,
            lightboxImages: [],
            lightboxIndex: 0,
            zoomLevel: 1,
            openLightbox(images, index = 0) {
                if (!Array.isArray(images) || images.length === 0) return;
                this.lightboxImages = images;
                this.lightboxIndex = index;
                this.zoomLevel = 1;
                this.lightboxOpen = true;
                document.body.classList.add('overflow-hidden');
            },
            closeLightbox() {
                this.lightboxOpen = false;
                this.zoomLevel = 1;
                document.body.classList.remove('overflow-hidden');
            },
            nextImage() {
                if (this.lightboxImages.length < 2) return;
                this.lightboxIndex = (this.lightboxIndex + 1) % this.lightboxImages.length;
                this.zoomLevel = 1;
            },
            prevImage() {
                if (this.lightboxImages.length < 2) return;
                this.lightboxIndex = (this.lightboxIndex - 1 + this.lightboxImages.length) % this.lightboxImages.length;
                this.zoomLevel = 1;
            },
            zoomIn() {
                this.zoomLevel = Math.min(3, +(this.zoomLevel + 0.5).toFixed(1));
            },
            zoomOut() {
                this.zoomLevel = Math.max(1, +(this.zoomLevel - 0.5).toFixed(1));
            },
            toggleZoom() {
                this.zoomLevel = this.zoomLevel > 1 ? 1 : 2;
            },
            get currentImage() {
                return this.lightboxImages[this.lightboxIndex] ?? { url: '', alt: '' };
            }
        }"
        @keydown.escape.window="if (lightboxOpen) closeLightbox()"
        @keydown.arrow-right.window="if (lightboxOpen) nextImage()"
        @keydown.arrow-left.window="if (lightboxOpen) prevImage()"
        @click="if ($event.target.matches('.program-rich-content img')) openLightbox([{ url: $event.target.currentSrc || $event.target.src, alt: $event.target.alt || '' }], 0)"
    >
        @php
            $showBanner = $program->show_breadcrumb_banner ?? true;
            $overlayStyle = $program->breadcrumb_banner_overlay ?? 'dark';
            $bannerTitle = $program->breadcrumb_banner_title ?: $program->title;
            $bannerSubtitle = $program->breadcrumb_banner_subtitle ?: $program->summary;
            $bannerImage = $program->formatted_breadcrumb_banner_url;

            $overlayClasses = match($overlayStyle) {
                'brand' => 'bg-gradient-to-r from-[#0d2a21]/80 via-[#133e31]/60 to-[#0b211a]/45',
                'subtle' => 'bg-gradient-to-t from-slate-950/70 via-slate-950/40 to-slate-950/20',
                'minimal' => 'bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-slate-950/70',
                default => 'bg-gradient-to-r from-slate-950/70 via-slate-900/50 to-slate-950/35',
            };
        @endphp

        @if ($showBanner)
            <!-- Breadcrumb Hero Banner Option -->
            <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
                <!-- Background Banner Photo (if not minimal style) -->
                @if ($overlayStyle !== 'minimal' && !empty($bannerImage))
                    <img
                        src="{{ $bannerImage }}"
                        alt="{{ $bannerTitle }} banner"
                        class="absolute inset-0 w-full h-full object-cover object-center"
                    >
                @endif

                <!-- Ambient Color & Overlay Gradient (Balanced for high image visibility & sharp text legibility) -->
                <div class="absolute inset-0 {{ $overlayClasses }} pointer-events-none"></div>

                <!-- Decorative Pattern Grid Overlay -->
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

                <!-- Banner Content -->
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                    <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                        <!-- Breadcrumb Navigation & Category Badge (Inline) -->
                        <div class="flex flex-wrap items-center gap-2">
                            <nav class="inline-flex items-center gap-1.5 text-xs text-slate-200 px-2.5 py-1 rounded-md bg-gradient-to-r from-black/80 via-slate-900/60 to-black/30 border border-white/15 font-medium drop-shadow-xs" aria-label="Breadcrumb">
                                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                    <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span class="text-white">Home</span>
                                </a>
                                <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                @if ($program->category)
                                    <a href="{{ route('programs.category', $program->category->slug) }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                        {{ $program->category->name }}
                                    </a>
                                    <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                @endif
                                <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">
                                    {{ $program->title }}
                                </span>
                            </nav>

                            @if ($program->category)
                                <a href="{{ route('programs.category', $program->category->slug) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] hover:bg-[#EF7F2E]/30 border border-[#EF7F2E]/30 drop-shadow-xs !no-underline transition-colors">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                    {{ $program->category->name }}
                                </a>
                            @endif
                        </div>

                        <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                            {{ $bannerTitle }}
                        </h1>

                        @if ($bannerSubtitle)
                            <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                                {{ $bannerSubtitle }}
                            </p>
                        @endif
                    </div>
                </div>
            </section>
        @else
            <!-- Minimal Breadcrumb Bar Option -->
            <div class="border-b border-slate-100 dark:border-slate-900 bg-slate-50/60 dark:bg-slate-950 py-3.5">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400 font-medium" aria-label="Breadcrumb">
                        <a href="{{ url('/') }}" class="hover:text-[#EF7F2E] transition-colors">Home</a>
                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        <a href="{{ route('programs.index') }}" class="hover:text-[#EF7F2E] transition-colors">Academic Programs</a>
                        @if ($program->category)
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            <a href="{{ route('programs.category', $program->category->slug) }}" class="hover:text-[#EF7F2E] transition-colors">{{ $program->category->name }}</a>
                        @endif
                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        <span class="text-slate-900 dark:text-white font-semibold">{{ $program->title }}</span>
                    </nav>
                </div>
            </div>
        @endif

        <!-- Dynamic Program Details Sections (Matching User Screenshots Exactly) -->
        <div class="divide-y divide-slate-200/60 dark:divide-slate-800/80">
            @forelse ($program->details as $index => $detail)
                @php
                    $isAlternate = $loop->count > 1 && $loop->even;
                    $sectionBg = $isAlternate
                        ? 'bg-[#F8F5F1] dark:bg-slate-900/60'
                        : 'bg-white dark:bg-slate-950';

                    $layout = $detail->layout_style ?? 'image_right';
                    $badges = is_array($detail->badges) ? $detail->badges : [];
                    $images = $detail->formatted_images;
                    $singleImage = $detail->formatted_image_url ?? ($images[0] ?? $program->formatted_image_url);
                    $gridGalleryItems = collect(array_slice($images, 0, 4))
                        ->values()
                        ->map(fn (string $url, int $idx): array => [
                            'url' => $url,
                            'alt' => "{$detail->title} photo " . ($idx + 1),
                        ])
                        ->all();
                    $singleGalleryItems = [
                        ['url' => $singleImage, 'alt' => $detail->title],
                    ];
                @endphp

                <section class="py-8 sm:py-10 lg:py-12 {{ $sectionBg }} overflow-hidden transition-colors">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                        @if ($layout === 'multi_image_grid')
                            <!-- Layout: 2x2 Multi-Image Grid with Yellow Backdrop Cards (Screenshot 2 Top) -->
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                                <!-- Left Content -->
                                <div class="lg:col-span-6 space-y-4">
                                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                        {{ $detail->title }}
                                    </h2>

                                    @if ($detail->subtitle)
                                        <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                            {{ $detail->subtitle }}
                                        </p>
                                    @endif

                                    <div class="program-rich-content">
                                        {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                    </div>

                                    @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])

                                    @if (!empty($badges))
                                        <div class="flex flex-wrap gap-2.5 pt-3">
                                            @foreach ($badges as $badge)
                                                @include('programs.partials.badge', ['badge' => $badge])
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Right 2x2 Multi-Image Collage with Yellow Offset Backdrops -->
                                <div class="lg:col-span-6">
                                    <div class="grid grid-cols-2 gap-5 sm:gap-6">
                                        @foreach (array_slice($images, 0, 4) as $imgIdx => $imgUrl)
                                            <div class="relative group">
                                                <!-- Offset Yellow / Gold Backdrop Card -->
                                                <div class="absolute inset-0 bg-[#FFB82E] rounded-2xl translate-x-2.5 translate-y-2.5 transition-transform group-hover:translate-x-3 group-hover:translate-y-3"></div>
                                                <!-- Clickable Image -->
                                                <button
                                                    type="button"
                                                    @click="openLightbox({{ \Illuminate\Support\Js::from($gridGalleryItems) }}, {{ $imgIdx }})"
                                                    class="relative z-10 block w-full overflow-hidden rounded-2xl shadow-sm border border-black/5 dark:border-white/5 cursor-zoom-in focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E]"
                                                    aria-label="Zoom {{ $detail->title }} photo {{ $imgIdx + 1 }}"
                                                >
                                                    <img
                                                        src="{{ $imgUrl }}"
                                                        alt="{{ $detail->title }} photo {{ $imgIdx + 1 }}"
                                                        class="w-full h-36 sm:h-44 object-cover transition-transform duration-300 group-hover:scale-105"
                                                        loading="lazy"
                                                    >
                                                    <span class="pointer-events-none absolute top-2.5 right-2.5 inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-950/60 text-white opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                                                        </svg>
                                                    </span>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                        @elseif ($layout === 'multi_image_grid_left')
                            <!-- Layout: 2x2 Multi-Image Grid Left + Content Right -->
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                                <!-- Left 2x2 Multi-Image Collage with Yellow Offset Backdrops -->
                                <div class="lg:col-span-6 order-2 lg:order-1">
                                    <div class="grid grid-cols-2 gap-5 sm:gap-6">
                                        @foreach (array_slice($images, 0, 4) as $imgIdx => $imgUrl)
                                            <div class="relative group">
                                                <!-- Offset Yellow / Gold Backdrop Card -->
                                                <div class="absolute inset-0 bg-[#FFB82E] rounded-2xl translate-x-2.5 translate-y-2.5 transition-transform group-hover:translate-x-3 group-hover:translate-y-3"></div>
                                                <!-- Clickable Image -->
                                                <button
                                                    type="button"
                                                    @click="openLightbox({{ \Illuminate\Support\Js::from($gridGalleryItems) }}, {{ $imgIdx }})"
                                                    class="relative z-10 block w-full overflow-hidden rounded-2xl shadow-sm border border-black/5 dark:border-white/5 cursor-zoom-in focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E]"
                                                    aria-label="Zoom {{ $detail->title }} photo {{ $imgIdx + 1 }}"
                                                >
                                                    <img
                                                        src="{{ $imgUrl }}"
                                                        alt="{{ $detail->title }} photo {{ $imgIdx + 1 }}"
                                                        class="w-full h-36 sm:h-44 object-cover transition-transform duration-300 group-hover:scale-105"
                                                        loading="lazy"
                                                    >
                                                    <span class="pointer-events-none absolute top-2.5 right-2.5 inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-950/60 text-white opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                                                        </svg>
                                                    </span>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>

                                    @if (!empty($badges))
                                        <div class="flex flex-wrap gap-2.5 mt-8 justify-center lg:justify-start">
                                            @foreach ($badges as $badge)
                                                @include('programs.partials.badge', ['badge' => $badge])
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Right Content -->
                                <div class="lg:col-span-6 order-1 lg:order-2 space-y-4">
                                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                        {{ $detail->title }}
                                    </h2>

                                    @if ($detail->subtitle)
                                        <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                            {{ $detail->subtitle }}
                                        </p>
                                    @endif

                                    <div class="program-rich-content">
                                        {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                    </div>

                                    @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])
                                </div>
                            </div>

                        @elseif ($layout === 'image_left')
                            <!-- Layout: Single Image Left + Content Right (Screenshot 2 Bottom) -->
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                                <!-- Left Image Container -->
                                <div class="lg:col-span-6 order-2 lg:order-1">
                                    <div class="relative group max-w-lg mx-auto lg:mx-0">
                                        <!-- Offset Yellow / Gold Backdrop Card -->
                                        <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                                        <!-- Clickable Image -->
                                        <button
                                            type="button"
                                            @click="openLightbox({{ \Illuminate\Support\Js::from($singleGalleryItems) }}, 0)"
                                            class="relative z-10 block w-full overflow-hidden rounded-3xl shadow-md border border-black/5 dark:border-white/5 cursor-zoom-in focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E]"
                                            aria-label="Zoom {{ $detail->title }}"
                                        >
                                            <img
                                                src="{{ $singleImage }}"
                                                alt="{{ $detail->title }}"
                                                class="w-full h-[280px] sm:h-[350px] object-cover transition-transform duration-300 group-hover:scale-105"
                                                loading="lazy"
                                            >
                                            <span class="pointer-events-none absolute top-3.5 right-3.5 inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-950/60 text-white opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs">
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                                                </svg>
                                            </span>
                                        </button>
                                    </div>

                                    @if (!empty($badges))
                                        <!-- Badges Below Image (Exact from Screenshot) -->
                                        <div class="flex flex-wrap gap-2.5 mt-8 justify-center lg:justify-start">
                                            @foreach ($badges as $badge)
                                                @include('programs.partials.badge', ['badge' => $badge])
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Right Content -->
                                <div class="lg:col-span-6 order-1 lg:order-2 space-y-4">
                                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                        {{ $detail->title }}
                                    </h2>

                                    @if ($detail->subtitle)
                                        <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                            {{ $detail->subtitle }}
                                        </p>
                                    @endif

                                    <div class="program-rich-content">
                                        {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                    </div>

                                    @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])
                                </div>
                            </div>

                        @elseif ($layout === 'single_image')
                            <!-- Layout: Full-Width Showcase Image with Top Content -->
                            <div class="max-w-4xl mx-auto space-y-6">
                                <div class="space-y-3 text-center">
                                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                        {{ $detail->title }}
                                    </h2>

                                    @if ($detail->subtitle)
                                        <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                            {{ $detail->subtitle }}
                                        </p>
                                    @endif

                                    <div class="program-rich-content text-left sm:text-center max-w-3xl mx-auto">
                                        {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                    </div>

                                    <div class="max-w-3xl mx-auto">
                                        @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])
                                    </div>
                                </div>

                                <div class="relative group max-w-3xl mx-auto">
                                    <!-- Offset Yellow / Gold Backdrop Card -->
                                    <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                                    <!-- Clickable Image -->
                                    <button
                                        type="button"
                                        @click="openLightbox({{ \Illuminate\Support\Js::from($singleGalleryItems) }}, 0)"
                                        class="relative z-10 block w-full overflow-hidden rounded-3xl shadow-lg border border-black/5 dark:border-white/5 cursor-zoom-in focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E]"
                                        aria-label="Zoom {{ $detail->title }}"
                                    >
                                        <img
                                            src="{{ $singleImage }}"
                                            alt="{{ $detail->title }}"
                                            class="w-full h-[320px] sm:h-[420px] object-cover transition-transform duration-300 group-hover:scale-105"
                                            loading="lazy"
                                        >
                                        <span class="pointer-events-none absolute top-3.5 right-3.5 inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-950/60 text-white opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs">
                                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                                            </svg>
                                        </span>
                                    </button>
                                </div>

                                @if (!empty($badges))
                                    <div class="flex flex-wrap gap-2.5 justify-center pt-2">
                                        @foreach ($badges as $badge)
                                            @include('programs.partials.badge', ['badge' => $badge])
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                        @elseif ($layout === 'content_only')
                            <!-- Layout: Clean Content Only (No Media) -->
                            <div class="max-w-4xl mx-auto space-y-4">
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                    {{ $detail->title }}
                                </h2>

                                @if ($detail->subtitle)
                                    <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                        {{ $detail->subtitle }}
                                    </p>
                                @endif

                                <div class="program-rich-content">
                                    {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                </div>

                                @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])

                                @if (!empty($badges))
                                    <div class="flex flex-wrap gap-2.5 pt-3">
                                        @foreach ($badges as $badge)
                                            @include('programs.partials.badge', ['badge' => $badge])
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                        @else
                            <!-- Layout: Content Left + Single Image Right (Screenshot 1 Exact) -->
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                                <!-- Left Content -->
                                <div class="lg:col-span-6 space-y-4">
                                    @if ($index === 0 && ! $showBanner)
                                        <!-- Main Program Header if First Section & Banner Disabled -->
                                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                            {{ $program->title }}
                                        </h1>

                                        @if ($program->summary)
                                            <p class="text-sm sm:text-[15px] text-slate-600 dark:text-slate-300 leading-relaxed font-normal">
                                                {{ $program->summary }}
                                            </p>
                                        @endif

                                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800/80 space-y-3">
                                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                                {{ $detail->title }}
                                            </h2>
                                            @if ($detail->subtitle)
                                                <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                                    {{ $detail->subtitle }}
                                                </p>
                                            @endif
                                            <div class="program-rich-content mt-2">
                                                {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                            </div>
                                            @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])
                                        </div>
                                    @else
                                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                            {{ $detail->title }}
                                        </h2>

                                        @if ($detail->subtitle)
                                            <p class="text-sm sm:text-[15px] font-semibold text-slate-700 dark:text-slate-300">
                                                {{ $detail->subtitle }}
                                            </p>
                                        @endif

                                        <div class="program-rich-content">
                                            {!! Str::contains($detail->content, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']) ? $detail->content : nl2br(e($detail->content)) !!}
                                        </div>

                                        @include('programs.partials.description-tabs', ['items' => $detail->description_items, 'groupId' => $detail->id])
                                    @endif
                                </div>

                                <!-- Right Image with Offset Yellow Backdrop + Badges Below -->
                                <div class="lg:col-span-6">
                                    <div class="relative group max-w-lg mx-auto lg:mx-0">
                                        <!-- Offset Yellow Backdrop Card -->
                                        <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                                        <!-- Clickable Image -->
                                        <button
                                            type="button"
                                            @click="openLightbox({{ \Illuminate\Support\Js::from($singleGalleryItems) }}, 0)"
                                            class="relative z-10 block w-full overflow-hidden rounded-3xl shadow-md border border-black/5 dark:border-white/5 cursor-zoom-in focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E]"
                                            aria-label="Zoom {{ $detail->title }}"
                                        >
                                            <img
                                                src="{{ $singleImage }}"
                                                alt="{{ $detail->title }}"
                                                class="w-full h-[280px] sm:h-[350px] object-cover transition-transform duration-300 group-hover:scale-105"
                                                loading="lazy"
                                            >
                                            <span class="pointer-events-none absolute top-3.5 right-3.5 inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-950/60 text-white opacity-0 group-hover:opacity-100 transition-opacity backdrop-blur-xs">
                                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                                                </svg>
                                            </span>
                                        </button>
                                    </div>

                                    @if (!empty($badges))
                                        <!-- Badges Below Image (Exact from Screenshot 1) -->
                                        <div class="flex flex-wrap gap-2.5 mt-8 justify-center lg:justify-start">
                                            @foreach ($badges as $badge)
                                                @include('programs.partials.badge', ['badge' => $badge])
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            @empty
                <section class="py-24 bg-white dark:bg-slate-950 text-center">
                    <div class="max-w-2xl mx-auto px-4">
                        <h1 class="text-3xl font-black text-slate-900 dark:text-white">{{ $program->title }}</h1>
                        <p class="text-slate-600 dark:text-slate-400 mt-3">{{ $program->summary }}</p>
                        <p class="text-xs text-slate-400 mt-6">Curriculum details for this program are being updated.</p>
                    </div>
                </section>
            @endforelse
        </div>

        <!-- Related Programs / More Academics Bar -->
        @if ($relatedPrograms->isNotEmpty())
            <section class="py-10 sm:py-12 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-200/80 dark:border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">Explore More</span>
                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white mt-1">Other Academic Programs</h2>
                        </div>
                        <a href="{{ $program->category ? route('programs.category', $program->category->slug) : route('programs.index') }}" class="text-xs font-semibold text-[#EF7F2E] hover:underline">
                            {{ $program->category ? 'View all ' . $program->category->name . ' programs' : 'View all programs' }} &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($relatedPrograms as $rel)
                            <a
                                href="{{ route('programs.show', $rel->slug) }}"
                                class="p-6 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 hover:border-[#EF7F2E] hover:-translate-y-1 transition group !no-underline shadow-xs"
                            >
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                    {{ $rel->category?->name ?? 'General Education' }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors mt-2">
                                    {{ $rel->title }}
                                </h3>
                                <p class="text-xs text-slate-600 dark:text-slate-400 mt-2 line-clamp-2 leading-relaxed">
                                    {{ $rel->summary }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        <!-- Image Zoom Lightbox Modal -->
        <div
            x-show="lightboxOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex flex-col justify-between bg-slate-950/95 backdrop-blur-xl select-none"
            role="dialog"
            aria-modal="true"
            aria-label="Image Zoom Preview"
            @click.self="closeLightbox()"
        >
            <!-- Top Control Bar -->
            <div class="relative z-20 flex items-center justify-between gap-4 px-4 sm:px-6 py-4 bg-gradient-to-b from-slate-950/90 to-transparent">
                <div class="flex items-center gap-3 text-white min-w-0">
                    <span
                        x-show="lightboxImages.length > 1"
                        x-cloak
                        class="px-2.5 py-1 rounded-full text-xs font-mono font-bold bg-white/10 border border-white/15 text-[#EF7F2E] shrink-0"
                    >
                        <span x-text="lightboxIndex + 1"></span> / <span x-text="lightboxImages.length"></span>
                    </span>
                    <span class="text-xs sm:text-sm font-medium text-slate-200 truncate" x-text="currentImage.alt"></span>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <button
                        type="button"
                        @click="zoomOut()"
                        :disabled="zoomLevel <= 1"
                        class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/15 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                        title="Zoom Out"
                        aria-label="Zoom Out"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zM8 11h6" />
                        </svg>
                    </button>

                    <span class="px-2 py-1 rounded-lg text-xs font-mono font-semibold text-white bg-white/10 border border-white/15 min-w-[3.25rem] text-center" x-text="Math.round(zoomLevel * 100) + '%'"></span>

                    <button
                        type="button"
                        @click="zoomIn()"
                        :disabled="zoomLevel >= 3"
                        class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/15 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer"
                        title="Zoom In"
                        aria-label="Zoom In"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                        </svg>
                    </button>

                    <a
                        :href="currentImage.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="p-2 rounded-xl text-white/80 hover:text-white hover:bg-white/15 transition-colors !no-underline"
                        title="Open Full Resolution Photo"
                        aria-label="Open Full Resolution Photo"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>

                    <button
                        type="button"
                        @click="closeLightbox()"
                        class="p-2 rounded-xl text-white/80 hover:bg-red-500/20 hover:text-red-400 transition-colors cursor-pointer"
                        title="Close Lightbox (Esc)"
                        aria-label="Close Lightbox"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Main Stage -->
            <div
                class="relative flex-1 flex items-center justify-center px-4 sm:px-14 py-2 overflow-auto"
                @click.self="closeLightbox()"
            >
                <button
                    type="button"
                    x-show="lightboxImages.length > 1"
                    x-cloak
                    @click.stop="prevImage()"
                    class="fixed left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-slate-900/70 hover:bg-[#EF7F2E] text-white flex items-center justify-center transition-all backdrop-blur-md border border-white/10 shadow-xl cursor-pointer hover:scale-105"
                    title="Previous Photo (Left Arrow)"
                    aria-label="Previous Photo"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <img
                    :src="currentImage.url"
                    :alt="currentImage.alt"
                    @click.stop="toggleZoom()"
                    :style="{ transform: 'scale(' + zoomLevel + ')' }"
                    :class="zoomLevel > 1 ? 'cursor-zoom-out' : 'cursor-zoom-in'"
                    class="max-h-[76vh] max-w-[90vw] sm:max-w-[82vw] object-contain rounded-xl shadow-2xl transition-transform duration-200 origin-center ring-1 ring-white/10"
                >

                <button
                    type="button"
                    x-show="lightboxImages.length > 1"
                    x-cloak
                    @click.stop="nextImage()"
                    class="fixed right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-slate-900/70 hover:bg-[#EF7F2E] text-white flex items-center justify-center transition-all backdrop-blur-md border border-white/10 shadow-xl cursor-pointer hover:scale-105"
                    title="Next Photo (Right Arrow)"
                    aria-label="Next Photo"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <!-- Hint Footer -->
            <div class="relative z-20 px-4 py-3 text-center text-[11px] text-slate-400 bg-gradient-to-t from-slate-950/90 to-transparent">
                Click the image to toggle zoom &middot; Press Esc to close
            </div>
        </div>
    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
