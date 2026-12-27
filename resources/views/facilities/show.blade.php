@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroImage = asset('images/facilities/facility-breadcrumb.jpg');
    $galleryUrls = $facility->gallery_images;
    $galleryItems = collect($galleryUrls)
        ->values()
        ->map(fn (string $url, int $idx): array => [
            'url' => $url,
            'alt' => count($galleryUrls) > 1 ? "{$facility->title} photo " . ($idx + 1) : $facility->title,
        ])
        ->all();
    $primaryImage = $galleryItems[0] ?? ['url' => $facility->image_url, 'alt' => $facility->title];
    $hasMultipleImages = count($galleryItems) > 1;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $facility->title }} — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $facility->excerpt }}">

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
        @click="if ($event.target.matches('.page-rich-content img')) openLightbox([{ url: $event.target.currentSrc || $event.target.src, alt: $event.target.alt || '' }], 0)"
    >
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER WITH IMAGE ================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $heroImage }}"
                alt="{{ $facility->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-14 sm:h-16 bg-gradient-to-t from-slate-950/50 via-slate-950/15 to-transparent"></div>

            <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="w-fit max-w-2xl bg-gradient-to-r from-black/45 via-slate-900/25 to-transparent backdrop-blur-sm border border-white/15 rounded-xl px-4 sm:px-5 py-2.5 sm:py-3 space-y-1.5 text-left">
                    <!-- Breadcrumbs Navigation & Category -->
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
                            <a href="{{ route('facilities.index') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                <span>School Facilities</span>
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs truncate max-w-xs">{{ $facility->title }}</span>
                        </nav>

                        @if ($facility->category)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                {{ $facility->category }}
                            </span>
                        @endif
                    </div>

                    <!-- Page Headline -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $facility->title }}
                    </h1>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: SHOWCASE & OVERVIEW ================= -->
        <section class="py-10 sm:py-14 lg:py-16 bg-[#F8F5F1] dark:bg-slate-900/50 transition-colors">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                    <!-- Left: Signature Offset Yellow Photo Showcase + Thumbnails (Sticky on Desktop) -->
                    <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-5">
                        <div class="relative group">
                            <!-- Signature MFF Offset Gold Card -->
                            <div class="absolute inset-0 bg-[#FFB82E] rounded-3xl translate-x-3 translate-y-3 sm:translate-x-4 sm:translate-y-4 transition-transform duration-300 group-hover:translate-x-5 group-hover:translate-y-5"></div>
                            <!-- Clickable Zoomable Primary Photograph -->
                            <button
                                type="button"
                                @click="openLightbox({{ \Illuminate\Support\Js::from($galleryItems) }}, 0)"
                                class="relative z-10 block w-full overflow-hidden rounded-3xl shadow-xl border border-black/5 dark:border-white/10 bg-slate-100 dark:bg-slate-800 cursor-zoom-in focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E]"
                                aria-label="Zoom {{ $primaryImage['alt'] }}"
                            >
                                <img
                                    src="{{ $primaryImage['url'] }}"
                                    alt="{{ $primaryImage['alt'] }}"
                                    class="w-full aspect-[4/3] object-cover object-center transition-transform duration-500 group-hover:scale-105"
                                >
                                <span class="pointer-events-none absolute top-3.5 right-3.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/65 text-white text-xs font-semibold opacity-90 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity backdrop-blur-sm">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14zm0-10v6m-3-3h6" />
                                    </svg>
                                    <span>Zoom</span>
                                </span>
                            </button>
                        </div>

                        <!-- Quick Gallery Thumbnail Strip (When Multiple Images Exist) -->
                        @if ($hasMultipleImages)
                            <div class="grid grid-cols-4 gap-2.5 pt-2">
                                @foreach (array_slice($galleryItems, 0, 4) as $thumbIdx => $thumb)
                                    <button
                                        type="button"
                                        @click="openLightbox({{ \Illuminate\Support\Js::from($galleryItems) }}, {{ $thumbIdx }})"
                                        class="relative aspect-square rounded-xl overflow-hidden border-2 {{ $thumbIdx === 0 ? 'border-[#EF7F2E]' : 'border-white dark:border-slate-800 hover:border-[#FFB82E]' }} shadow-xs cursor-zoom-in transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF7F2E] group"
                                        aria-label="Zoom {{ $thumb['alt'] }}"
                                    >
                                        <img
                                            src="{{ $thumb['url'] }}"
                                            alt="{{ $thumb['alt'] }}"
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300"
                                            loading="lazy"
                                        >
                                        @if ($thumbIdx === 3 && count($galleryItems) > 4)
                                            <span class="absolute inset-0 bg-slate-950/65 flex items-center justify-center text-white text-xs font-bold">
                                                +{{ count($galleryItems) - 4 }}
                                            </span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-3 pt-1 px-1 text-xs text-slate-500 dark:text-slate-400">
                            <span class="inline-flex items-center gap-1.5 font-medium">
                                <span class="w-2 h-2 rounded-full bg-[#2AAC59]"></span>
                                {{ $hasMultipleImages ? count($galleryItems) . ' Photos Available' : ($facility->category ?: 'Campus Facility') }}
                            </span>
                            <span>Click photo to zoom</span>
                        </div>
                    </div>

                    <!-- Right: Editorial Facility Overview Card -->
                    <div class="lg:col-span-7">
                        <article class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden border border-slate-200/80 dark:border-slate-800 shadow-sm">
                            <!-- Top Brand Accent Bar -->
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-[#FFB82E] to-[#2AAC59]"></div>

                            <div class="p-6 sm:p-8 lg:p-10 space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 pb-4">
                                    <div class="space-y-1">
                                        <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">
                                            <span class="w-5 h-0.5 rounded-full bg-[#EF7F2E]"></span>
                                            <span>Facility Overview</span>
                                        </div>
                                        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight leading-snug">
                                            {{ $facility->title }}
                                        </h2>
                                    </div>

                                    @if ($facility->is_featured)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/70">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#2AAC59]"></span>
                                            Featured
                                        </span>
                                    @endif
                                </div>

                                <div class="page-rich-content [&_img]:cursor-zoom-in text-slate-700 dark:text-slate-200 leading-relaxed">
                                    {!! $facility->description !!}
                                </div>

                                <!-- Card Footer Actions -->
                                <div class="pt-5 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-4">
                                    <a
                                        href="{{ route('facilities.index') }}"
                                        class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] transition-colors !no-underline"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        <span>Back to All Facilities</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 3: RELATED FACILITIES ================= -->
        @if ($relatedFacilities && $relatedFacilities->isNotEmpty())
            <section class="py-10 sm:py-14 bg-white dark:bg-slate-950 border-t border-slate-200/70 dark:border-slate-800 transition-colors">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7 sm:mb-8">
                        <div class="space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#EF7F2E]">Discover More Spaces</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                                Other Learning &amp; Therapeutic Spaces
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400">
                                Explore more purpose-built facilities across the Mehnaz Fatima Foundation campus.
                            </p>
                        </div>
                        <a
                            href="{{ route('facilities.index') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#EF7F2E] hover:text-[#D96B1D] transition-colors shrink-0 !no-underline"
                        >
                            <span>View All Facilities</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($relatedFacilities as $relIndex => $related)
                            @php
                                $topBar = match ($relIndex % 3) {
                                    0 => 'from-[#EF7F2E] via-[#FFB82E] to-[#EF7F2E]',
                                    1 => 'from-[#2AAC59] via-[#34D399] to-[#2AAC59]',
                                    default => 'from-[#FFB82E] via-[#EF7F2E] to-[#FFB82E]',
                                };
                                $linkAccent = match ($relIndex % 3) {
                                    1 => 'text-[#2AAC59] group-hover:text-[#187A3C]',
                                    default => 'text-[#EF7F2E] group-hover:text-[#D96B1D]',
                                };
                            @endphp

                            <article class="bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-xs border border-slate-200/80 dark:border-slate-800 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group">
                                <div>
                                    <div class="h-1.5 w-full bg-gradient-to-r {{ $topBar }}"></div>

                                    <a href="{{ route('facilities.show', $related->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-slate-800 !no-underline">
                                        <img
                                            src="{{ $related->image_url }}"
                                            alt="{{ $related->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            loading="lazy"
                                        >
                                        @if ($related->category)
                                            <span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-950/75 text-white backdrop-blur-sm">
                                                {{ $related->category }}
                                            </span>
                                        @endif
                                    </a>

                                    <div class="p-5 sm:p-6 space-y-2">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white group-hover:text-[#EF7F2E] transition-colors leading-snug">
                                            <a href="{{ route('facilities.show', $related->slug) }}" class="!no-underline text-inherit">
                                                {{ $related->title }}
                                            </a>
                                        </h3>
                                        @if ($related->excerpt)
                                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 line-clamp-2 leading-relaxed">
                                                {{ $related->excerpt }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="px-5 sm:px-6 pb-5 pt-3 border-t border-slate-100 dark:border-slate-800">
                                    <a href="{{ route('facilities.show', $related->slug) }}" class="text-xs sm:text-sm font-bold {{ $linkAccent }} !no-underline inline-flex items-center gap-1.5 transition-colors">
                                        <span>Explore Facility</span>
                                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- ================= IMAGE ZOOM LIGHTBOX MODAL ================= -->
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
            aria-label="Facility Image Zoom Preview"
            @click.self="closeLightbox()"
        >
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

            <div class="relative z-20 px-4 py-3 text-center text-[11px] text-slate-400 bg-gradient-to-t from-slate-950/90 to-transparent">
                Click the image to toggle zoom &middot; Use arrow keys for gallery &middot; Press Esc to close
            </div>
        </div>
    </main>

    <!-- Footer -->
    @include('partials.footer')
</body>
</html>
