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
    <main class="flex-1">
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
            <section class="relative bg-slate-950 text-white overflow-hidden py-8 sm:py-10 lg:py-12 border-b border-slate-800">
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
                <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-25"></div>

                <!-- Banner Content -->
                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Breadcrumb Navigation Trail -->
                    <nav class="flex flex-wrap items-center gap-2 text-xs text-slate-300/80 mb-3.5 font-medium" aria-label="Breadcrumb">
                        <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 hover:text-white transition-colors">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="text-[#EF7F2E]">Home</span>
                        </a>
                        <svg class="w-3 h-3 text-slate-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        @if ($program->category)
                            <svg class="w-3 h-3 text-slate-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-slate-300">
                                {{ $program->category->name }}
                            </span>
                        @endif
                        <svg class="w-3 h-3 text-slate-400/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="text-[#EF7F2E] font-semibold">
                            {{ $program->title }}
                        </span>
                    </nav>

                    <div class="space-y-2.5 max-w-3xl">
{{--                        @if ($program->category)--}}
{{--                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/10 backdrop-blur-sm text-emerald-300 border border-white/10">--}}
{{--                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>--}}
{{--                                <span>{{ $program->category->name }}</span>--}}
{{--                            </div>--}}
{{--                        @endif--}}

                        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight leading-snug drop-shadow-sm">
                            {{ $bannerTitle }}
                        </h1>

                        @if ($bannerSubtitle)
                            <p class="text-sm sm:text-[15px] text-slate-200/90 leading-relaxed font-normal">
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
                        <a href="{{ url('/#beliefs') }}" class="hover:text-[#EF7F2E] transition-colors">Academic Programs</a>
                        @if ($program->category)
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            <span>{{ $program->category->name }}</span>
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
                                                <!-- Image -->
                                                <img
                                                    src="{{ $imgUrl }}"
                                                    alt="{{ $detail->title }} photo {{ $imgIdx + 1 }}"
                                                    class="relative z-10 w-full h-36 sm:h-44 object-cover rounded-2xl shadow-sm border border-black/5 dark:border-white/5"
                                                    loading="lazy"
                                                >
                                            </div>
                                        @endforeach
                                    </div>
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
                                        <!-- Image -->
                                        <img
                                            src="{{ $singleImage }}"
                                            alt="{{ $detail->title }}"
                                            class="relative z-10 w-full h-[280px] sm:h-[350px] object-cover rounded-3xl shadow-md border border-black/5 dark:border-white/5"
                                            loading="lazy"
                                        >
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
                                </div>

                                <div class="relative group max-w-3xl mx-auto">
                                    <!-- Offset Yellow / Gold Backdrop Card -->
                                    <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                                    <!-- Image -->
                                    <img
                                        src="{{ $singleImage }}"
                                        alt="{{ $detail->title }}"
                                        class="relative z-10 w-full h-[320px] sm:h-[420px] object-cover rounded-3xl shadow-lg border border-black/5 dark:border-white/5"
                                        loading="lazy"
                                    >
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
                                    @endif
                                </div>

                                <!-- Right Image with Offset Yellow Backdrop + Badges Below -->
                                <div class="lg:col-span-6">
                                    <div class="relative group max-w-lg mx-auto lg:mx-0">
                                        <!-- Offset Yellow Backdrop Card -->
                                        <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                                        <!-- Image -->
                                        <img
                                            src="{{ $singleImage }}"
                                            alt="{{ $detail->title }}"
                                            class="relative z-10 w-full h-[280px] sm:h-[350px] object-cover rounded-3xl shadow-md border border-black/5 dark:border-white/5"
                                            loading="lazy"
                                        >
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
                        <a href="{{ url('/#beliefs') }}" class="text-xs font-semibold text-[#EF7F2E] hover:underline">
                            View all programs &rarr;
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
    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
