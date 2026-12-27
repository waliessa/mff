@php
    use App\Models\SiteSetting;
    use Filament\Support\Facades\FilamentView;
    use Filament\Tables\Contracts\HasTable;
    use Filament\View\PanelsRenderHook;

    $siteSettings = rescue(fn () => SiteSetting::current(), null, false);
    $schoolName = $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation';
    $logoUrl = $siteSettings?->logo_url ?? asset('images/logo.png');
    $campusImageUrl = asset('images/default-image.jpg');
@endphp

<div class="min-h-screen w-full flex flex-col lg:flex-row bg-[#F8FAFC] dark:bg-slate-950 font-sans text-slate-800 dark:text-slate-200 selection:bg-[#EF7F2E] selection:text-white overflow-x-hidden">
    <!-- Left Column: Crisp Campus Showcase Panel (Desktop) -->
    <div class="hidden lg:flex lg:w-[54%] xl:w-[58%] relative flex-col justify-between overflow-hidden bg-[#0B1324] p-10 xl:p-14 text-white">
        <!-- Full-Bleed Crisp Campus Photograph (No Blur Over Photo) -->
        <img
            src="{{ $campusImageUrl }}"
            alt="{{ $schoolName }} Campus"
            class="absolute inset-0 w-full h-full object-cover object-[38%_28%] select-none"
            loading="eager"
            decoding="sync"
            fetchpriority="high"
        />

        <!-- Editorial Scrims: Light Top Vignette + Smooth Lower Gradient (Keeps Campus & House Banners Vibrant) -->
        <div class="pointer-events-none absolute inset-x-0 top-0 h-44 bg-gradient-to-b from-[#0B1324]/65 via-[#0B1324]/25 to-transparent"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[48%] bg-gradient-to-t from-[#0B1324] via-[#0B1324]/88 via-45% to-transparent"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-24 bg-gradient-to-l from-[#0B1324]/35 to-transparent"></div>

        <!-- Top Signature Dual-Brand Accent Line -->
        <div class="pointer-events-none absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-[#2AAC59] via-[#EF7F2E] to-[#2AAC59] z-20"></div>

        <!-- Left Top: Glass Brand Identity & Status Pill -->
        <div class="relative z-10 flex items-center justify-between gap-4">
            <a
                href="{{ url('/') }}"
                class="inline-flex items-center gap-3.5 px-4 py-2.5 rounded-2xl bg-[#0B1324]/45 backdrop-blur-md border border-white/15 shadow-lg shadow-black/20 hover:bg-[#0B1324]/60 transition-colors !no-underline"
            >
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $schoolName }}"
                    class="w-10 h-10 rounded-full object-contain bg-white p-0.5 ring-2 ring-[#EF7F2E]/60 shadow-sm shrink-0"
                />
                <div class="min-w-0">
                    <span class="block text-sm xl:text-base font-extrabold tracking-tight text-white leading-tight">
                        {{ $schoolName }}
                    </span>
                    <span class="block text-[10.5px] text-[#FDBA74] font-semibold tracking-wider uppercase mt-0.5">
                        Administration &amp; Governance
                    </span>
                </div>
            </a>

            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#0B1324]/45 backdrop-blur-md border border-white/15 text-xs font-medium text-white/95 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-[#2AAC59] animate-pulse"></span>
                <span>Gilgit-Baltistan</span>
            </div>
        </div>

        <!-- Left Bottom: Editorial Headline, Governance Highlights & Quote -->
        <div class="relative z-10 mt-auto space-y-6 max-w-xl">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#0B1324]/65 backdrop-blur-md border border-white/15 shadow-xs">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#EF7F2E]"></span>
                    <span class="text-[10.5px] font-bold uppercase tracking-[0.14em] text-[#FDBA74]">
                        Management Console &bull; Est. 1998
                    </span>
                </div>

                <h1 class="text-3xl xl:text-[2.35rem] font-extrabold text-white tracking-tight leading-[1.15] drop-shadow-sm">
                    Empowering Every Child, Building Inclusive Futures.
                </h1>

                <p class="text-sm xl:text-[15px] text-slate-200/90 leading-relaxed !mb-0 max-w-lg">
                    Centralized workspace for managing academic programs, rehabilitation initiatives, community impact, and institutional transparency.
                </p>
            </div>

            <!-- Inspirational Quote -->
            <div class="pt-5 border-t border-white/15 text-xs">
                <p class="italic text-slate-300/95 leading-relaxed !mb-0">
                    &ldquo;The best of people are those that bring most benefit to the rest of mankind.&rdquo;
                </p>
            </div>
        </div>
    </div>

    <!-- Right Column: Clean Executive Sign-In Surface -->
    <div class="w-full lg:w-[46%] xl:w-[42%] flex flex-col justify-between min-h-screen bg-white dark:bg-slate-950 relative overflow-y-auto">
        <!-- Top Brand Accent Line (Mobile & Tablet) -->
        <div class="lg:hidden h-1 w-full bg-gradient-to-r from-[#2AAC59] via-[#EF7F2E] to-[#2AAC59] shrink-0"></div>

        <!-- Mobile Campus Hero Banner (Shown only below lg) -->
        <div class="lg:hidden relative h-40 sm:h-48 w-full overflow-hidden bg-[#0B1324] shrink-0">
            <img
                src="{{ $campusImageUrl }}"
                alt="{{ $schoolName }} Campus"
                class="w-full h-full object-cover object-[38%_28%]"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1324]/90 via-[#0B1324]/35 to-[#0B1324]/40"></div>
            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <img
                        src="{{ $logoUrl }}"
                        alt="{{ $schoolName }}"
                        class="w-9 h-9 rounded-full object-contain bg-white p-0.5 ring-2 ring-[#EF7F2E]/60 shrink-0"
                    />
                    <div class="min-w-0">
                        <div class="font-extrabold text-white text-sm leading-tight truncate">{{ $schoolName }}</div>
                        <div class="text-[10px] font-semibold uppercase tracking-wider text-[#FDBA74] truncate">Administration Portal</div>
                    </div>
                </div>
                <a
                    href="{{ url('/') }}"
                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-white bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/20 px-2.5 py-1.5 rounded-lg transition-colors shrink-0 !no-underline"
                >
                    <span>Website</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <div class="flex-1 flex flex-col justify-between px-6 sm:px-10 lg:px-12 xl:px-16 py-6 sm:py-8 lg:py-10">
            <!-- Top Navigation Bar (Desktop) -->
            <div class="hidden lg:flex items-center justify-between pb-4">
                <div class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 dark:text-slate-500">
                    <span class="w-2 h-2 rounded-full bg-[#EF7F2E]"></span>
                    <span>Admin Access</span>
                </div>

                <a
                    href="{{ url('/') }}"
                    class="group inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors px-3.5 py-1.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/40 bg-slate-50/70 dark:bg-slate-900/70 !no-underline"
                >
                    <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Back to website</span>
                </a>
            </div>

            <!-- Centered Sign-In Card Container -->
            <div class="w-full max-w-[420px] mx-auto my-auto py-4 sm:py-6">
                <!-- Form Header -->
                <div class="mb-7 space-y-2">
                    <div class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-gradient-to-br from-[#EF7F2E]/15 to-[#2AAC59]/10 border border-[#EF7F2E]/20 text-[#EF7F2E] mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h2 class="text-2xl sm:text-[1.75rem] font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight !mb-0">
                        Sign in to your account
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed !mb-0">
                        Enter your authorized credentials to access the {{ $schoolName }} dashboard.
                    </p>
                </div>

                @if (app()->isLocal())
                    <!-- Local Development Quick Auto-Fill Helper (Automatically Hidden in Production) -->
                    <div class="mb-6 p-3.5 rounded-xl bg-amber-50/70 dark:bg-slate-900 border border-amber-200/80 dark:border-slate-800 text-xs">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-700 dark:text-slate-200">Local Dev Admin</span>
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wide bg-[#EF7F2E]/15 text-[#EF7F2E]">Local Only</span>
                            </div>
                            <button
                                type="button"
                                x-on:click="$wire.set('data.email', 'admin@example.com'); $wire.set('data.password', 'password')"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#EF7F2E] hover:bg-[#D96B1D] text-white font-semibold text-[11px] transition-colors cursor-pointer"
                                title="Click to auto-fill local credentials"
                            >
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                <span>Auto-fill</span>
                            </button>
                        </div>
                        <div class="font-mono text-[11px] text-slate-600 dark:text-slate-400 flex flex-wrap items-center gap-x-4 gap-y-1">
                            <span>Email: <span class="text-emerald-700 dark:text-emerald-400 font-semibold select-all">admin@example.com</span></span>
                            <span>Pass: <span class="text-emerald-700 dark:text-emerald-400 font-semibold select-all">password</span></span>
                        </div>
                    </div>
                @endif

                <!-- Filament Simple Page / Form Content -->
                <div class="fi-simple-page">
                    {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_PAGE_START, scopes: $this->getRenderHookScopes()) }}

                    <div class="fi-simple-page-content">
                        {{ $this->content }}
                    </div>

                    @if (! $this instanceof HasTable)
                        <x-filament-actions::modals />
                    @endif

                    {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_PAGE_END, scopes: $this->getRenderHookScopes()) }}
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-6 border-t border-slate-100 dark:border-slate-800/80 text-center sm:text-left text-[11px] text-slate-400 dark:text-slate-500">
                &copy; {{ date('Y') }} <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $schoolName }}</span>. All rights reserved.
            </div>
        </div>
    </div>
</div>

<style>
    /* Executive Login Form Inputs & Dark Mode Polish */
    .fi-simple-page .fi-fo-field-label {
        font-size: 0.8125rem !important;
        font-weight: 600 !important;
        color: #1e293b;
        margin-bottom: 0.375rem;
    }
    .dark .fi-simple-page .fi-fo-field-label {
        color: #e2e8f0 !important;
    }
    .fi-simple-page .fi-input-wrp {
        border-radius: 0.75rem !important;
        border: 1.5px solid #e2e8f0 !important;
        background-color: #f8fafc !important;
        box-shadow: none !important;
        transition: all 0.18s ease-in-out !important;
    }
    .fi-simple-page .fi-input-wrp:hover {
        border-color: #cbd5e1 !important;
        background-color: #ffffff !important;
    }
    .fi-simple-page .fi-input-wrp:focus-within {
        border-color: #EF7F2E !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(239, 127, 46, 0.16) !important;
    }
    .dark .fi-simple-page .fi-input-wrp {
        background-color: #0f172a !important;
        border: 1.5px solid #1e293b !important;
        box-shadow: none !important;
    }
    .dark .fi-simple-page .fi-input-wrp:hover {
        border-color: #334155 !important;
    }
    .dark .fi-simple-page .fi-input-wrp:focus-within {
        border-color: #EF7F2E !important;
        box-shadow: 0 0 0 3px rgba(239, 127, 46, 0.25) !important;
    }
    .fi-simple-page .fi-input {
        font-size: 0.9rem !important;
        padding: 0.675rem 0.9rem !important;
    }
    .dark .fi-simple-page .fi-input {
        color: #f8fafc !important;
    }
    /* Checkbox Polish */
    .fi-simple-page .fi-checkbox-input {
        width: 1.0625rem !important;
        height: 1.0625rem !important;
        border-radius: 0.3125rem !important;
        border: 1.5px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
    }
    .dark .fi-simple-page .fi-checkbox-input {
        background-color: #0f172a !important;
        border-color: #475569 !important;
    }
    .fi-simple-page .fi-checkbox-input:checked {
        background-color: #EF7F2E !important;
        border-color: #EF7F2E !important;
    }
    .fi-simple-page .fi-checkbox-input:focus {
        box-shadow: 0 0 0 3px rgba(239, 127, 46, 0.2) !important;
    }
    /* Primary Submit Button Polish */
    .fi-simple-page .fi-ac-btn-action.fi-btn {
        background: linear-gradient(135deg, #EF7F2E 0%, #D96B1D 100%) !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 0.925rem !important;
        letter-spacing: 0.01em !important;
        padding: 0.78rem 1.25rem !important;
        border-radius: 0.75rem !important;
        border: none !important;
        box-shadow: 0 6px 18px -4px rgba(239, 127, 46, 0.4) !important;
        transition: all 0.2s ease-in-out !important;
    }
    .fi-simple-page .fi-ac-btn-action.fi-btn:hover {
        background: linear-gradient(135deg, #f18a3f 0%, #e07222 100%) !important;
        box-shadow: 0 10px 22px -4px rgba(239, 127, 46, 0.48) !important;
        transform: translateY(-1px);
    }
    .fi-simple-page .fi-ac-btn-action.fi-btn:active {
        transform: translateY(0);
    }
</style>
