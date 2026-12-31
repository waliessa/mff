<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $settings?->hero_title ? $settings->hero_title . ' — ' : 'Your Giving Makes a Difference — ' }}{{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="{{ $settings?->hero_subtitle ?? 'Support inclusive education, special needs rehabilitation, and healthcare for children in Gilgit-Baltistan with Mehnaz Fatima Foundation.' }}">

    <!-- Google Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Cloudflare Turnstile (automatically skipped on local) -->
    @if ($siteSettings?->shouldRenderTurnstileWidget())
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>

<body
    class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-[#EF7F2E] selection:text-white bg-white dark:bg-slate-950"
    x-data="{
        copiedItem: null,
        copiedLabel: '',
        zoomQrImage: null,
        zoomQrTitle: '',
        copyToClipboard(text, id, label) {
            if (!text) return;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(() => {
                    this.showCopied(id, label);
                }).catch(() => {
                    this.fallbackCopy(text, id, label);
                });
            } else {
                this.fallbackCopy(text, id, label);
            }
        },
        fallbackCopy(text, id, label) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            textArea.style.top = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                this.showCopied(id, label);
            } catch (err) {
                console.error('Fallback copy failed', err);
            }
            document.body.removeChild(textArea);
        },
        showCopied(id, label) {
            this.copiedItem = id;
            this.copiedLabel = label;
            setTimeout(() => {
                if (this.copiedItem === id) {
                    this.copiedItem = null;
                }
            }, 3000);
        }
    }"
>
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">

        <!-- Floating Toast Notification on Copy -->
        <div
            x-show="copiedItem"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            style="display: none;"
            class="fixed bottom-6 right-6 z-50 max-w-sm bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-2xl border border-slate-700 flex items-center gap-3"
            role="status"
            aria-live="polite"
        >
            <div class="w-8 h-8 rounded-full bg-[#2AAC59] text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-bold text-white">Copied to Clipboard!</p>
                <p class="text-[11px] text-slate-300 truncate" x-text="copiedLabel + ' is ready to paste into your banking app.'"></p>
            </div>
            <button type="button" @click="copiedItem = null" class="text-slate-400 hover:text-white text-sm font-bold">&times;</button>
        </div>

        <!-- QR Code Zoom Modal (For PC or Mobile Users) -->
        <div
            x-show="zoomQrImage"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
            @click.self="zoomQrImage = null"
            @keydown.escape.window="zoomQrImage = null"
        >
            <div
                class="relative bg-white dark:bg-slate-900 rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-200 dark:border-slate-800"
                @click.stop
            >
                <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white" x-text="zoomQrTitle || 'Scan to Donate'"></h3>
                    <button type="button" @click="zoomQrImage = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 text-lg leading-none font-bold">&times;</button>
                </div>
                <div class="p-3 bg-white rounded-2xl inline-block shadow-inner border border-slate-100 mx-auto">
                    <img :src="zoomQrImage" :alt="zoomQrTitle" class="w-64 h-64 object-contain mx-auto">
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-4 leading-relaxed">
                    Open your mobile banking app (Soneri, Meezan, HBL, EasyPaisa, JazzCash, Raast, or Nayapay) and scan to transfer.
                </p>
                <div class="mt-5">
                    <button
                        type="button"
                        @click="zoomQrImage = null"
                        class="w-full py-2.5 px-4 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 font-semibold text-xs rounded-xl transition cursor-pointer"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BREADCRUMB & HERO HEADER (WITH CUSTOM UPLOADED BACKGROUND OPTION) -->
        <!-- ========================================================================= -->
        <section class="mff-breadcrumb-hero relative bg-slate-950 text-white overflow-hidden min-h-[140px] sm:min-h-[160px] lg:min-h-[180px] flex items-center py-4 sm:py-5 lg:py-6 border-b border-slate-200/80 dark:border-slate-800">
            <!-- Background Image with Ambient Gradient Overlay -->
            <img
                src="{{ $settings?->breadcrumb_image_url ?? $settings?->hero_bg_image_url }}"
                alt="{{ $settings?->hero_title ?? 'Donate to Mehnaz Fatima Foundation' }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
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
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            <a href="{{ url('/#involved') }}" class="text-white hover:text-[#EF7F2E] transition-colors !no-underline drop-shadow-xs">
                                Get Involved
                            </a>
                            <svg class="w-3 h-3 text-slate-300 drop-shadow-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            <span class="text-white font-semibold drop-shadow-xs">{{ $settings?->hero_breadcrumb_label ?: 'Donate' }}</span>
                        </nav>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-base sm:text-lg lg:text-xl font-bold !text-white tracking-tight leading-snug drop-shadow-[0_2px_4px_rgba(0,0,0,0.85)] !mb-0">
                        {{ $settings?->hero_breadcrumb_label ?: 'Donate' }}
                    </h1>
                    @php
                        $breadcrumbDetail = $settings?->breadcrumb_detail_text ?: $settings?->hero_subtitle;
                    @endphp
                    @if (filled($breadcrumbDetail))
                        <p class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-normal max-w-xl drop-shadow-[0_1px_2px_rgba(0,0,0,0.85)] !mb-0">
                            {{ $breadcrumbDetail }}
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- CORE DONATION SECTION (POLISHED CARD UX WITH UPLOADED QR & BANK DETAILS) -->
        <!-- ========================================================================= -->
        <section class="py-10 sm:py-14 lg:py-16 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- 1. Top Narrative & Estimated Need (Centered as requested) -->
                <div class="max-w-4xl mx-auto mb-10 sm:mb-12 text-center space-y-3">
                    <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-950 dark:text-white tracking-tight leading-tight">
                        {{ $settings?->intro_heading ?: 'Your Giving Makes a Difference.' }}
                    </h2>
                    <p class="text-xs sm:text-[13.5px] lg:text-sm text-slate-600 dark:text-slate-300 leading-relaxed mx-auto max-w-3xl">
                        {{ $settings?->intro_description ?: 'As we are a non-profit organization, all funds are used to improve the organization. We primarily collect funds for poor children, orphans and those with disabilities, in order to provide them with high quality education, rehabilitation services, and fee remission for those who are in need. We estimate our need for 2026-2027 to be 18 M PKR ($65,000) for our Rehabilitation Programme and 9 M PKR ($32,500) for those in need.' }}
                    </p>
                </div>

                <!-- 2. Two-Column Layout (Matching Mockup: Left Accounts & QR, Right Photo) -->
                @php
                    $primaryAccount = $accounts->firstWhere('is_recommended', true) ?? $accounts->first();

                    $bankName = $settings?->bank_name ?: ($primaryAccount?->bank_name ?? 'Soneri Bank Limited');
                    $bankHeading = $settings?->bank_details_heading ?: 'MFF Bank Details';
                    $accountTitle = $settings?->account_title ?: ($primaryAccount?->account_title ?? 'Mehnaz Fatima Foundation (MFF)');
                    $iban = $settings?->iban ?: ($primaryAccount?->iban ?? 'PK79SONE0001020006717811');
                    $accountNumber = $settings?->account_number ?: ($primaryAccount?->account_number ?? '20006717811');
                    $swiftCode = $settings?->swift_code ?: ($primaryAccount?->swift_code ?? 'SONEPKKAGLH');

                    // Prioritize uploaded QR Code from Settings first so user uploads show immediately
                    $qrImageUrl = $settings?->qr_code_image_url
                        ?: ($primaryAccount?->qr_code_image_url
                            ?: (file_exists(public_path('images/donations/donation-qr-code.png')) ? asset('images/donations/donation-qr-code.png') : null));

                    // Prioritize uploaded impact photo from Settings first
                    $impactPhotoUrl = $settings?->impact_image_url
                        ?: (file_exists(public_path('images/donations/donation-impact-girl.jpg')) ? asset('images/donations/donation-impact-girl.jpg') : null);

                    $intlUrl = $settings?->international_url ?: 'https://zauqitrust.networkforgood.com';
                    $allCopyText = "{$bankHeading}\nBank: {$bankName}\nAccount Title: {$accountTitle}\nIBN No.: {$iban}\nAccount No: {$accountNumber}\nSwift No.: {$swiftCode}";
                @endphp

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                    <!-- LEFT COLUMN: Donations within Pakistan (7 cols) -->
                    <div class="lg:col-span-7 space-y-6">

                        <!-- SECTION A: DONATIONS WITHIN PAKISTAN -->
                        <div id="donations-within-pakistan" class="space-y-5 scroll-mt-24">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-950 dark:text-white tracking-tight">
                                    {{ $settings?->pakistan_heading ?: 'Donations within Pakistan' }}
                                </h3>
                                <p class="mt-1.5 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    {{ $settings?->pakistan_description ?: 'For those in Pakistan, please use the bank information or QR code below to make contributions. You will need to go into your bank app first to scan the code.' }}
                                </p>
                            </div>

                            <!-- Main Primary Bank Card (Soneri Bank with Scan to Donate QR) -->
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 sm:p-6 border border-slate-200/90 dark:border-slate-800 shadow-sm hover:shadow-md transition">

                                <div class="space-y-6">

                                    <!-- Scan to Donate QR Box (PC + Mobile Responsive) -->
                                    @if ($qrImageUrl)
                                        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-700/60">
                                            <!-- QR Image Frame -->
                                            <div
                                                class="group relative bg-white p-2 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xs cursor-pointer shrink-0 hover:border-[#EF7F2E] transition"
                                                @click="zoomQrImage = '{{ $qrImageUrl }}'; zoomQrTitle = '{{ $bankHeading }} — Scan to Donate'"
                                                title="Click to view full size QR code"
                                            >
                                                <img
                                                    src="{{ $qrImageUrl }}"
                                                    alt="Scan to Donate QR Code"
                                                    class="w-36 h-36 object-contain rounded-lg mx-auto"
                                                >
                                                <div class="mt-1 text-[10px] font-bold text-center text-slate-500 group-hover:text-[#EF7F2E] flex items-center justify-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                    <span>Click to Zoom</span>
                                                </div>
                                            </div>

                                            <!-- QR Instructions Text for Desktop & Mobile -->
                                            <div class="text-center sm:text-left space-y-1.5 pt-1">
                                                <span class="inline-flex items-center gap-1 text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#EF7F2E]/10 text-[#EF7F2E]">
                                                    <span>📱</span> Instant Bank QR
                                                </span>
                                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                                    Scan to Donate Instantly
                                                </h4>
                                                <p class="text-[11.5px] text-slate-600 dark:text-slate-400 leading-relaxed">
                                                    <span class="hidden sm:inline">On PC, open your banking app (Soneri, Meezan, HBL, EasyPaisa, Raast, or Nayapay) and point your camera to scan.</span>
                                                    <span class="sm:hidden">On mobile, you can use the 1-tap copy buttons below for Account No. and IBAN to transfer easily.</span>
                                                </p>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- MFF Bank Details List (Clean, Aligned, with 1-Tap Copy on Mobile & PC) -->
                                    <div class="space-y-3 pt-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs sm:text-sm font-bold text-slate-700 dark:text-slate-300 tracking-tight">
                                                {{ $bankHeading }} ({{ $bankName }})
                                            </span>
                                            <span class="text-[10px] font-bold text-[#2AAC59] bg-emerald-50 dark:bg-emerald-950/40 px-2 py-0.5 rounded-md border border-emerald-200/50 dark:border-emerald-800/50">
                                                Verified Direct Account
                                            </span>
                                        </div>

                                        <div class="divide-y divide-slate-100 dark:divide-slate-800 bg-slate-50/70 dark:bg-slate-900/80 rounded-xl p-3 sm:p-4 border border-slate-100 dark:border-slate-800 text-xs sm:text-sm">

                                            <!-- Account Title -->
                                            <div class="py-2.5 flex items-center justify-between gap-3">
                                                <div class="min-w-0 flex items-center gap-2">
                                                    <span class="text-slate-500 dark:text-slate-400 font-medium w-28 sm:w-32 shrink-0">Account Title</span>
                                                    <span class="text-slate-400 dark:text-slate-500 font-semibold">:</span>
                                                    <span class="font-bold text-slate-900 dark:text-white select-all truncate">{{ $accountTitle }}</span>
                                                </div>
                                                <button
                                                    type="button"
                                                    @click="copyToClipboard('{{ $accountTitle }}', 'main-title', 'Account Title')"
                                                    class="shrink-0 px-2.5 py-1 text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:text-[#EF7F2E] bg-white dark:bg-slate-800 rounded-lg shadow-2xs border border-slate-200 dark:border-slate-700 hover:border-[#EF7F2E] active:scale-95 transition flex items-center gap-1 cursor-pointer"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                    <span x-text="copiedItem === 'main-title' ? 'Copied! ✓' : 'Copy'">Copy</span>
                                                </button>
                                            </div>

                                            <!-- IBN No. -->
                                            @if (filled($iban))
                                                <div class="py-2.5 flex items-center justify-between gap-3">
                                                    <div class="min-w-0 flex items-center gap-2">
                                                        <span class="text-slate-500 dark:text-slate-400 font-medium w-28 sm:w-32 shrink-0">IBN No.</span>
                                                        <span class="text-slate-400 dark:text-slate-500 font-semibold">:</span>
                                                        <span class="font-mono font-bold text-slate-900 dark:text-white select-all truncate">{{ $iban }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        @click="copyToClipboard('{{ $iban }}', 'main-iban', 'IBN No')"
                                                        class="shrink-0 px-2.5 py-1 text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:text-[#EF7F2E] bg-white dark:bg-slate-800 rounded-lg shadow-2xs border border-slate-200 dark:border-slate-700 hover:border-[#EF7F2E] active:scale-95 transition flex items-center gap-1 cursor-pointer"
                                                    >
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                        <span x-text="copiedItem === 'main-iban' ? 'Copied! ✓' : 'Copy'">Copy</span>
                                                    </button>
                                                </div>
                                            @endif

                                            <!-- Account No. (Primary) -->
                                            <div class="py-2.5 flex items-center justify-between gap-3 bg-orange-50/50 dark:bg-orange-950/20 px-2.5 rounded-lg">
                                                <div class="min-w-0 flex items-center gap-2">
                                                    <span class="text-[#EF7F2E] font-bold w-28 sm:w-32 shrink-0">Account No</span>
                                                    <span class="text-[#EF7F2E] font-bold">:</span>
                                                    <span class="font-mono font-black text-sm sm:text-base text-slate-900 dark:text-white select-all truncate">{{ $accountNumber }}</span>
                                                </div>
                                                <button
                                                    type="button"
                                                    @click="copyToClipboard('{{ $accountNumber }}', 'main-acc', 'Account No')"
                                                    class="shrink-0 px-3 py-1.5 text-xs font-black text-white bg-[#EF7F2E] hover:bg-[#d96b1d] active:scale-95 rounded-lg shadow-xs transition flex items-center gap-1 cursor-pointer"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                    <span x-text="copiedItem === 'main-acc' ? 'Copied! ✓' : 'Copy Number'">Copy Number</span>
                                                </button>
                                            </div>

                                            <!-- Swift No. -->
                                            @if (filled($swiftCode))
                                                <div class="py-2.5 flex items-center justify-between gap-3">
                                                    <div class="min-w-0 flex items-center gap-2">
                                                        <span class="text-slate-500 dark:text-slate-400 font-medium w-28 sm:w-32 shrink-0">Swift No.</span>
                                                        <span class="text-slate-400 dark:text-slate-500 font-semibold">:</span>
                                                        <span class="font-mono font-bold text-slate-900 dark:text-white select-all">{{ $swiftCode }}</span>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        @click="copyToClipboard('{{ $swiftCode }}', 'main-swift', 'Swift No')"
                                                        class="shrink-0 px-2.5 py-1 text-[11px] font-bold text-slate-700 dark:text-slate-300 hover:text-[#EF7F2E] bg-white dark:bg-slate-800 rounded-lg shadow-2xs border border-slate-200 dark:border-slate-700 hover:border-[#EF7F2E] active:scale-95 transition flex items-center gap-1 cursor-pointer"
                                                    >
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                        <span x-text="copiedItem === 'main-swift' ? 'Copied! ✓' : 'Copy'">Copy</span>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Bottom Action: Copy All Details -->
                                        <div class="pt-2 flex items-center justify-between">
                                            <button
                                                type="button"
                                                @click="copyToClipboard(@js($allCopyText), 'main-all', 'Complete Bank Details')"
                                                class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] transition-colors cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                                <span x-text="copiedItem === 'main-all' ? 'All Details Copied! ✓' : 'Copy All Bank Details'">Copy All Bank Details</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT COLUMN: Donations outside of Pakistan + Featured Photograph (5 cols) -->
                    <div class="lg:col-span-5 space-y-6 sticky top-24">

                        <!-- SECTION B: DONATIONS OUTSIDE OF PAKISTAN (MOVED TO RIGHT AS REQUESTED) -->
                        <div id="donations-outside-pakistan" class="space-y-4">
                            <div>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-950 dark:text-white tracking-tight">
                                    {{ $settings?->international_heading ?: 'Donations outside of Pakistan' }}
                                </h3>
                                <p class="mt-1.5 text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                                    {{ $settings?->international_description ?: 'For those outside Pakistan, donations may be made through the Zauqi Charitable and Educational Trust using the link below.' }}
                                </p>
                            </div>

                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 sm:p-6 border border-slate-200/90 dark:border-slate-800 shadow-sm space-y-4">
                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                    <a
                                        href="{{ $intlUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-xs sm:text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 shadow-sm hover:shadow transition !no-underline"
                                    >
                                        <span>{{ $settings?->international_button_label ?: 'Donate via Zauqi Charitable and Educational Trust' }}</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>

                                    <button
                                        type="button"
                                        @click="copyToClipboard('{{ $intlUrl }}', 'intl-url', 'International Donation Link')"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        <span x-text="copiedItem === 'intl-url' ? 'Link Copied! ✓' : 'Copy Link'">Copy Link</span>
                                    </button>
                                </div>

                                <div class="text-xs text-slate-500 font-mono select-all break-all pt-0.5">
                                    {{ $intlUrl }}
                                </div>
                            </div>
                        </div>

                        <!-- FEATURED PHOTOGRAPH -->
                        @if ($impactPhotoUrl)
                            <div class="overflow-hidden rounded-2xl sm:rounded-3xl shadow-xl border border-slate-200/90 dark:border-slate-800 bg-white dark:bg-slate-900">
                                <img
                                    src="{{ $impactPhotoUrl }}"
                                    alt="Special Needs Rehabilitation & Inclusive Education at Mehnaz Fatima Foundation"
                                    class="w-full h-auto object-cover"
                                >
                            </div>
                        @endif

                    </div>

                </div>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- DONOR FEEDBACK FORM & PUBLIC DONOR SCROLL SECTION -->
        <!-- ========================================================================= -->
        @php
            $initialDonorName = old('donor_name', '');
            $initialDonorEmail = old('donor_email', '');
            $initialDonationAmount = old('donation_amount', '');
            $initialCurrency = old('currency', 'PKR');
            $initialNote = old('note', '');
            $initialPostAmount = old('_token') ? (bool) old('post_amount') : true;
            $initialPostName = old('_token') ? (bool) old('post_name') : true;
            $initialTributeType = old('tribute_type', '');
            $initialHonoreeName = old('honoree_name', '');
            $initialHonoreeRelationship = old('honoree_relationship', '');
        @endphp

        <section
            id="donor-feedback"
            class="scroll-mt-20 py-14 sm:py-18 lg:py-20 bg-gradient-to-b from-[#F8F5F1] via-white to-[#F8F5F1]/60 dark:from-slate-900/70 dark:via-slate-950 dark:to-slate-900/50 border-t border-slate-200/80 dark:border-slate-800/80"
            x-data="{
                donorName: @js($initialDonorName),
                donationAmount: @js($initialDonationAmount),
                currency: @js($initialCurrency),
                note: @js($initialNote),
                postAmount: @js($initialPostAmount),
                postName: @js($initialPostName),
                tributeType: @js($initialTributeType),
                honoreeName: @js($initialHonoreeName),
                honoreeRelationship: @js($initialHonoreeRelationship),
                maxNoteLength: 150,
                get noteLength() {
                    return (this.note || '').length;
                },
                get noteProgress() {
                    return Math.min(100, Math.round((this.noteLength / this.maxNoteLength) * 100));
                },
                get isTributeActive() {
                    return this.tributeType === 'honor' || this.tributeType === 'remember';
                },
                get previewDisplayName() {
                    const trimmed = (this.donorName || '').trim();
                    return (this.postName && trimmed.length > 0) ? trimmed : 'Anonymous Supporter';
                },
                get previewInitials() {
                    const trimmed = (this.donorName || '').trim();
                    if (!this.postName || trimmed.length === 0) {
                        return '♥';
                    }
                    const parts = trimmed.split(/\s+/).filter(Boolean).slice(0, 2);
                    return parts.map(p => p.charAt(0).toUpperCase()).join('') || '♥';
                },
                get previewFormattedAmount() {
                    if (!this.postAmount) return null;
                    const cleaned = String(this.donationAmount || '').replace(/,/g, '').trim();
                    if (!cleaned || isNaN(Number(cleaned)) || Number(cleaned) <= 0) return null;
                    const num = Number(cleaned);
                    const formatted = Number.isInteger(num) ? num.toLocaleString() : num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    return `${this.currency} ${formatted}`;
                },
                get previewTributeHeading() {
                    if (this.tributeType === 'honor') return 'In Honor of';
                    if (this.tributeType === 'remember') return 'In Memory of';
                    return null;
                }
            }"
        >
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Section Header -->
                <div class="max-w-3xl mx-auto text-center mb-10 sm:mb-12 flex flex-col items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-widest bg-[#EF7F2E]/10 text-[#EF7F2E] border border-[#EF7F2E]/20">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        <span>Donor Feedback &amp; Scroll</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-950 dark:text-white tracking-tight leading-tight mb-0">
                        Share Your Note for the Donor Scroll
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl mb-0">
                        Have you just made a gift or would you like to dedicate your contribution? Leave a public note about why you're choosing to give, or honor and remember someone special.
                    </p>
                </div>

                <!-- 12-Column Pro Split Layout: Left Form (7 cols) + Right Live Preview & Scroll (5 cols) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                    <!-- LEFT COLUMN: DONOR FEEDBACK FORM CARD (7 cols) -->
                    <div class="lg:col-span-7">
                        <div class="relative overflow-hidden bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-lg shadow-slate-900/5 dark:shadow-none">
                            <!-- Top Brand Accent Bar -->
                            <div class="h-1.5 w-full bg-gradient-to-r from-[#EF7F2E] via-amber-400 to-[#2AAC59]"></div>

                            <div class="p-6 sm:p-8 flex flex-col gap-6">
                                <!-- Flash Success Banner -->
                                @if (session('feedback_success'))
                                    <div
                                        role="status"
                                        class="flex items-start gap-3.5 p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200/90 dark:border-emerald-800/70 text-emerald-900 dark:text-emerald-200"
                                    >
                                        <div class="w-8 h-8 rounded-full bg-[#2AAC59] text-white flex items-center justify-center shrink-0 mt-0.5 shadow-xs">
                                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-bold text-emerald-950 dark:text-emerald-100 mb-0.5">Thank you for your generosity!</p>
                                            <p class="text-xs sm:text-[13px] text-emerald-800 dark:text-emerald-300 leading-relaxed mb-0">{{ session('feedback_success') }}</p>
                                        </div>
                                    </div>
                                @endif

                                <!-- Form Header -->
                                <div class="flex items-center justify-between gap-4 pb-4 border-b border-slate-100 dark:border-slate-800">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-base sm:text-lg font-extrabold text-slate-950 dark:text-white tracking-tight mb-0">
                                                Donor Feedback Form
                                            </h3>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-0">
                                                Customize how your message and tribute appear on the Donor Scroll.
                                            </p>
                                        </div>
                                    </div>
                                    <span class="hidden sm:inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full shrink-0">
                                        <svg class="w-3.5 h-3.5 text-[#2AAC59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                        Moderated Wall
                                    </span>
                                </div>

                                <form
                                    action="{{ route('donate.feedback') }}"
                                    method="POST"
                                    class="flex flex-col gap-6"
                                >
                                    @csrf

                                    <!-- 1. YOUR NOTE FOR THE DONOR SCROLL -->
                                    <div class="flex flex-col gap-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <label for="donor-note" class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1">
                                                <span>Your Note for the Donor Scroll</span>
                                                <span class="text-rose-500" aria-hidden="true">*</span>
                                            </label>
                                            <span class="text-[11px] font-medium text-slate-400 dark:text-slate-500">
                                                Public message
                                            </span>
                                        </div>

                                        <div class="relative">
                                            <textarea
                                                id="donor-note"
                                                name="note"
                                                rows="4"
                                                maxlength="150"
                                                required
                                                x-model="note"
                                                placeholder="Write a public note about why you're choosing to give!"
                                                class="w-full px-4 py-3.5 rounded-2xl border @error('note') border-rose-500 ring-2 ring-rose-500/15 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-950/70 text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 text-sm leading-relaxed focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/30 focus:border-[#EF7F2E] transition resize-y"
                                            >{{ $initialNote }}</textarea>
                                        </div>

                                        <!-- Live Character Counter + Progress Bar -->
                                        <div class="flex items-center justify-between gap-4">
                                            <div class="flex-1 h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                                <div
                                                    class="h-full rounded-full transition-all duration-200"
                                                    :class="{
                                                        'bg-[#2AAC59]': noteLength > 0 && noteLength < 120,
                                                        'bg-amber-500': noteLength >= 120 && noteLength < 150,
                                                        'bg-rose-500': noteLength >= 150,
                                                        'bg-slate-300 dark:bg-slate-700': noteLength === 0
                                                    }"
                                                    :style="`width: ${noteProgress}%`"
                                                ></div>
                                            </div>
                                            <span
                                                class="text-xs font-mono font-semibold tabular-nums shrink-0"
                                                :class="{
                                                    'text-slate-500 dark:text-slate-400': noteLength < 120,
                                                    'text-amber-600 dark:text-amber-400': noteLength >= 120 && noteLength < 150,
                                                    'text-rose-600 dark:text-rose-400': noteLength >= 150
                                                }"
                                                x-text="`${noteLength} / ${maxNoteLength}`"
                                            >0 / 150</span>
                                        </div>

                                        @error('note')
                                            <p class="text-xs font-medium text-rose-500 mb-0">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- 2. PRIVACY / DISPLAY CHECKBOXES -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                        <!-- Post my donation amount -->
                                        <label
                                            for="post_amount"
                                            class="group flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition select-none"
                                            :class="postAmount
                                                ? 'border-[#2AAC59]/50 bg-emerald-50/40 dark:bg-emerald-950/20 dark:border-emerald-700/60'
                                                : 'border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-700'"
                                        >
                                            <input type="hidden" name="post_amount" value="0">
                                            <input
                                                type="checkbox"
                                                id="post_amount"
                                                name="post_amount"
                                                value="1"
                                                x-model="postAmount"
                                                @checked($initialPostAmount)
                                                class="mt-0.5 h-4.5 w-4.5 rounded-md border-slate-300 dark:border-slate-600 text-[#2AAC59] accent-[#2AAC59] focus:ring-2 focus:ring-[#2AAC59]/30 cursor-pointer shrink-0"
                                            >
                                            <span class="flex flex-col gap-0.5">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                                    Post my donation amount
                                                </span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
                                                    Display your gift total alongside your note
                                                </span>
                                            </span>
                                        </label>

                                        <!-- Post my name -->
                                        <label
                                            for="post_name"
                                            class="group flex items-start gap-3 p-3.5 rounded-2xl border cursor-pointer transition select-none"
                                            :class="postName
                                                ? 'border-[#2AAC59]/50 bg-emerald-50/40 dark:bg-emerald-950/20 dark:border-emerald-700/60'
                                                : 'border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/60 hover:border-slate-300 dark:hover:border-slate-700'"
                                        >
                                            <input type="hidden" name="post_name" value="0">
                                            <input
                                                type="checkbox"
                                                id="post_name"
                                                name="post_name"
                                                value="1"
                                                x-model="postName"
                                                @checked($initialPostName)
                                                class="mt-0.5 h-4.5 w-4.5 rounded-md border-slate-300 dark:border-slate-600 text-[#2AAC59] accent-[#2AAC59] focus:ring-2 focus:ring-[#2AAC59]/30 cursor-pointer shrink-0"
                                            >
                                            <span class="flex flex-col gap-0.5">
                                                <span class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug">
                                                    Post my name
                                                </span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug">
                                                    Uncheck to appear as Anonymous Supporter
                                                </span>
                                            </span>
                                        </label>
                                    </div>

                                    <!-- 3. DONOR & GIFT DETAILS (OPTIONAL) -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <!-- Your Name -->
                                        <div class="flex flex-col gap-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <label for="donor_name" class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200">
                                                    Your Name
                                                </label>
                                                <span
                                                    class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                                    :class="postName ? 'bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'"
                                                    x-text="postName ? 'Public' : 'Private'"
                                                ></span>
                                            </div>
                                            <input
                                                type="text"
                                                id="donor_name"
                                                name="donor_name"
                                                x-model="donorName"
                                                value="{{ $initialDonorName }}"
                                                maxlength="150"
                                                placeholder="e.g. Ayesha Khan"
                                                class="w-full px-3.5 py-2.5 rounded-xl border @error('donor_name') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-950/70 text-slate-900 dark:text-white placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/30 focus:border-[#EF7F2E] transition"
                                            >
                                            @error('donor_name')
                                                <p class="text-xs text-rose-500 mb-0">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Donation Amount + Currency -->
                                        <div class="flex flex-col gap-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <label for="donation_amount" class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200">
                                                    Donation Amount <span class="font-normal text-slate-400">(Optional)</span>
                                                </label>
                                                <span
                                                    class="text-[10px] font-bold px-2 py-0.5 rounded-full"
                                                    :class="postAmount ? 'bg-emerald-50 text-[#187A3C] dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400'"
                                                    x-text="postAmount ? 'Public' : 'Private'"
                                                ></span>
                                            </div>
                                            <div class="flex rounded-xl overflow-hidden border @error('donation_amount') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror focus-within:ring-2 focus-within:ring-[#EF7F2E]/30 focus-within:border-[#EF7F2E] bg-white dark:bg-slate-950/70 transition">
                                                <select
                                                    name="currency"
                                                    aria-label="Currency"
                                                    x-model="currency"
                                                    class="px-3 py-2.5 bg-slate-50 dark:bg-slate-800/90 text-slate-700 dark:text-slate-200 text-xs font-bold border-r border-slate-200 dark:border-slate-700 focus:outline-none cursor-pointer"
                                                >
                                                    <option value="PKR" @selected($initialCurrency === 'PKR')>PKR</option>
                                                    <option value="USD" @selected($initialCurrency === 'USD')>USD</option>
                                                    <option value="GBP" @selected($initialCurrency === 'GBP')>GBP</option>
                                                    <option value="EUR" @selected($initialCurrency === 'EUR')>EUR</option>
                                                </select>
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    min="1"
                                                    id="donation_amount"
                                                    name="donation_amount"
                                                    x-model="donationAmount"
                                                    value="{{ $initialDonationAmount }}"
                                                    placeholder="e.g. 10000"
                                                    class="w-full px-3.5 py-2.5 bg-transparent text-slate-900 dark:text-white placeholder:text-slate-400 text-sm focus:outline-none"
                                                >
                                            </div>
                                            @error('donation_amount')
                                                <p class="text-xs text-rose-500 mb-0">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Email Address (Private) -->
                                        <div class="sm:col-span-2 flex flex-col gap-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <label for="donor_email" class="text-xs sm:text-sm font-semibold text-slate-800 dark:text-slate-200">
                                                    Email Address <span class="font-normal text-slate-400">(Optional)</span>
                                                </label>
                                                <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-500">
                                                    Never displayed publicly
                                                </span>
                                            </div>
                                            <input
                                                type="email"
                                                id="donor_email"
                                                name="donor_email"
                                                value="{{ $initialDonorEmail }}"
                                                maxlength="150"
                                                placeholder="For acknowledgment or thank-you note (kept private)"
                                                class="w-full px-3.5 py-2.5 rounded-xl border @error('donor_email') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-950/70 text-slate-900 dark:text-white placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]/30 focus:border-[#EF7F2E] transition"
                                            >
                                            @error('donor_email')
                                                <p class="text-xs text-rose-500 mb-0">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- 4. HONOR OR REMEMBER SOMEONE WITH YOUR GIFT? -->
                                    <div class="rounded-2xl p-4 sm:p-5 bg-slate-50/90 dark:bg-slate-800/45 border border-slate-200/80 dark:border-slate-700/70 flex flex-col gap-4">
                                        <div class="flex flex-col gap-2">
                                            <label for="tribute_type" class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                                <svg class="w-4 h-4 text-[#2AAC59] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                                </svg>
                                                <span>Honor or remember someone with your gift?</span>
                                            </label>

                                            <div class="relative sm:max-w-xs">
                                                <select
                                                    id="tribute_type"
                                                    name="tribute_type"
                                                    x-model="tributeType"
                                                    class="w-full appearance-none pl-4 pr-10 py-2.5 rounded-xl border-2 text-sm font-semibold bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#2AAC59]/30 focus:border-[#2AAC59] transition cursor-pointer"
                                                    :class="isTributeActive
                                                        ? 'border-[#2AAC59] ring-2 ring-[#2AAC59]/15'
                                                        : 'border-slate-300 dark:border-slate-700'"
                                                >
                                                    <option value="" @selected($initialTributeType === '')>No, this is a general gift</option>
                                                    <option value="honor" @selected($initialTributeType === 'honor')>Honor</option>
                                                    <option value="remember" @selected($initialTributeType === 'remember')>Remember</option>
                                                </select>
                                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 dark:text-slate-400">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                                                    </svg>
                                                </div>
                                            </div>
                                            @error('tribute_type')
                                                <p class="text-xs text-rose-500 mb-0">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <!-- Conditional Recognition & Relationship Inputs -->
                                        <div
                                            x-show="isTributeActive"
                                            x-cloak
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 -translate-y-1"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-150"
                                            x-transition:leave-start="opacity-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 -translate-y-1"
                                            class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-200/70 dark:border-slate-700/70"
                                        >
                                            <!-- Whom do you want to recognize? -->
                                            <div class="flex flex-col gap-1.5">
                                                <label for="honoree_name" class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white flex items-center gap-1">
                                                    <span class="text-rose-500" aria-hidden="true">*</span>
                                                    <span>Whom do you want to recognize?</span>
                                                </label>
                                                <input
                                                    type="text"
                                                    id="honoree_name"
                                                    name="honoree_name"
                                                    x-model="honoreeName"
                                                    :required="isTributeActive"
                                                    value="{{ $initialHonoreeName }}"
                                                    maxlength="150"
                                                    placeholder="Person or group name"
                                                    class="w-full px-3.5 py-2.5 rounded-xl border @error('honoree_name') border-rose-500 ring-2 ring-rose-500/15 @else border-slate-300 dark:border-slate-600 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#2AAC59]/30 focus:border-[#2AAC59] transition"
                                                >
                                                @error('honoree_name')
                                                    <p class="text-xs font-medium text-rose-500 mb-0">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <!-- Your relationship to them -->
                                            <div class="flex flex-col gap-1.5">
                                                <label for="honoree_relationship" class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">
                                                    Your relationship to them:
                                                </label>
                                                <input
                                                    type="text"
                                                    id="honoree_relationship"
                                                    name="honoree_relationship"
                                                    x-model="honoreeRelationship"
                                                    value="{{ $initialHonoreeRelationship }}"
                                                    maxlength="100"
                                                    placeholder="E.g. Father"
                                                    class="w-full px-3.5 py-2.5 rounded-xl border @error('honoree_relationship') border-rose-500 @else border-slate-300 dark:border-slate-600 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#2AAC59]/30 focus:border-[#2AAC59] transition"
                                                >
                                                @error('honoree_relationship')
                                                    <p class="text-xs font-medium text-rose-500 mb-0">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Cloudflare Turnstile (automatically skipped on local) -->
                                    @if ($siteSettings?->shouldRenderTurnstileWidget())
                                        <div>
                                            <div class="cf-turnstile" data-sitekey="{{ $siteSettings->effective_turnstile_site_key }}" data-theme="light"></div>
                                            @error('cf-turnstile-response')
                                                <p class="mt-1.5 text-xs text-rose-500 mb-0">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    @endif

                                    <!-- Submit Bar -->
                                    <div class="pt-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-[#EF7F2E] to-[#d96b1d] hover:from-[#e06e1e] hover:to-[#c25b13] active:scale-[0.99] shadow-md shadow-[#EF7F2E]/20 hover:shadow-lg transition cursor-pointer"
                                        >
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                            </svg>
                                            <span>Submit Donor Feedback</span>
                                        </button>

                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-snug mb-0">
                                            Messages are briefly reviewed before publishing to the Donor Scroll.
                                        </p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN: LIVE PREVIEW CARD + PUBLIC DONOR SCROLL (5 cols) -->
                    <div class="lg:col-span-5 flex flex-col gap-6 lg:sticky lg:top-24">

                        <!-- 1. LIVE DONOR SCROLL CARD PREVIEW -->
                        <div class="rounded-3xl bg-slate-900 text-white p-6 border border-slate-800 shadow-xl flex flex-col gap-4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="inline-flex items-center gap-2">
                                    <span class="relative flex h-2.5 w-2.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#2AAC59] opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#2AAC59]"></span>
                                    </span>
                                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-slate-300">
                                        Live Scroll Preview
                                    </span>
                                </div>
                                <span class="text-[11px] font-medium text-slate-400">
                                    Updates as you type
                                </span>
                            </div>

                            <!-- Preview Card Body -->
                            <div class="rounded-2xl bg-slate-800/80 border border-slate-700/80 p-5 flex flex-col gap-3.5">
                                <!-- Top Row: Avatar, Name, Amount Badge -->
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br from-[#EF7F2E] to-amber-500 text-white font-black text-sm flex items-center justify-center shrink-0 shadow-sm"
                                            x-text="previewInitials"
                                        >♥</div>
                                        <div class="min-w-0">
                                            <p
                                                class="text-sm font-bold text-white truncate mb-0"
                                                x-text="previewDisplayName"
                                            >Anonymous Supporter</p>
                                            <p class="text-[11px] text-slate-400 mb-0">Donor Scroll Supporter • Just now</p>
                                        </div>
                                    </div>

                                    <template x-if="previewFormattedAmount">
                                        <span
                                            class="shrink-0 px-2.5 py-1 rounded-full text-xs font-extrabold bg-[#2AAC59]/20 text-emerald-300 border border-[#2AAC59]/40"
                                            x-text="previewFormattedAmount"
                                        ></span>
                                    </template>
                                </div>

                                <!-- Tribute Ribbon (Visible when Honor or Remember selected) -->
                                <template x-if="isTributeActive">
                                    <div class="flex items-center gap-2 px-3 py-2 rounded-xl bg-amber-500/10 border border-amber-400/25 text-amber-200 text-xs">
                                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                        </svg>
                                        <span class="leading-snug">
                                            <span class="font-bold" x-text="previewTributeHeading"></span>
                                            <span class="font-extrabold text-white" x-text="(honoreeName || '').trim() || 'Person or group name'"></span>
                                            <template x-if="(honoreeRelationship || '').trim().length > 0">
                                                <span class="text-amber-200/80" x-text="` (${honoreeRelationship.trim()})`"></span>
                                            </template>
                                        </span>
                                    </div>
                                </template>

                                <!-- Note Quote -->
                                <p
                                    class="text-sm leading-relaxed mb-0 break-words"
                                    :class="noteLength > 0 ? 'text-slate-100' : 'text-slate-400 italic'"
                                    x-text="noteLength > 0 ? `“${note}”` : '“Write a public note about why you\'re choosing to give!”'"
                                ></p>
                            </div>
                        </div>

                        <!-- 2. APPROVED PUBLIC DONOR SCROLL FEED -->
                        <div class="rounded-3xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-sm p-6 flex flex-col gap-4">
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-[#2AAC59]/10 text-[#2AAC59] flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-950 dark:text-white tracking-tight mb-0">
                                        Community Donor Scroll
                                    </h3>
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                    {{ $donorFeedbacks->count() }} {{ \Illuminate\Support\Str::plural('Note', $donorFeedbacks->count()) }}
                                </span>
                            </div>

                            @if ($donorFeedbacks->isNotEmpty())
                                <div class="flex flex-col gap-3 max-h-[420px] overflow-y-auto pr-1">
                                    @foreach ($donorFeedbacks as $feedback)
                                        <article class="rounded-2xl p-4 bg-slate-50/80 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800 flex flex-col gap-2.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <div class="w-8 h-8 rounded-full bg-[#EF7F2E]/15 text-[#EF7F2E] font-bold text-xs flex items-center justify-center shrink-0">
                                                        {{ $feedback->initials }}
                                                    </div>
                                                    <div class="min-w-0">
                                                        <p class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate mb-0">
                                                            {{ $feedback->public_display_name }}
                                                        </p>
                                                        <p class="text-[10.5px] text-slate-400 dark:text-slate-500 mb-0">
                                                            {{ $feedback->created_at?->diffForHumans() }}
                                                        </p>
                                                    </div>
                                                </div>

                                                @if ($feedback->formatted_amount)
                                                    <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-emerald-50 dark:bg-emerald-950/60 text-[#187A3C] dark:text-emerald-300 border border-emerald-200/70 dark:border-emerald-800/60">
                                                        {{ $feedback->formatted_amount }}
                                                    </span>
                                                @endif
                                            </div>

                                            @if ($feedback->tribute_label && filled($feedback->honoree_name))
                                                <div class="inline-flex flex-wrap items-center gap-1 text-[11px] font-semibold text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 border border-amber-200/70 dark:border-amber-800/50 rounded-lg px-2.5 py-1 w-fit">
                                                    <span>{{ $feedback->tribute_label }}</span>
                                                    <span class="font-extrabold">{{ $feedback->honoree_name }}</span>
                                                    @if (filled($feedback->honoree_relationship))
                                                        <span class="opacity-80">({{ $feedback->honoree_relationship }})</span>
                                                    @endif
                                                </div>
                                            @endif

                                            <p class="text-xs sm:text-[13px] text-slate-700 dark:text-slate-300 leading-relaxed mb-0">
                                                “{{ $feedback->note }}”
                                            </p>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-2xl p-6 text-center bg-slate-50/70 dark:bg-slate-800/40 border border-dashed border-slate-200 dark:border-slate-700 flex flex-col items-center gap-2">
                                    <div class="w-10 h-10 rounded-full bg-[#EF7F2E]/10 text-[#EF7F2E] flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </div>
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 mb-0">
                                        Be the first to sign the Donor Scroll
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-xs leading-relaxed mb-0">
                                        Share why you support Mehnaz Fatima Foundation or dedicate your gift in honor or memory of a loved one.
                                    </p>
                                </div>
                            @endif
                        </div>

                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
