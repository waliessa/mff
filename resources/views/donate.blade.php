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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">{{ $settings?->hero_breadcrumb_label ?: 'Donate' }}</span>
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

    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
