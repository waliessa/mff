@php
    use Filament\Support\Facades\FilamentView;
    use Filament\Tables\Contracts\HasTable;
    use Filament\View\PanelsRenderHook;

    $heading = $this->getHeading();
    $subheading = $this->getSubheading();
@endphp

<div class="min-h-screen w-full flex flex-col lg:flex-row bg-slate-50 dark:bg-slate-950 font-sans text-slate-800 dark:text-slate-200 selection:bg-[#EF7F2E] selection:text-white overflow-x-hidden">
    <!-- Left Column: Visual Image & Foundation Showcase -->
    <div class="hidden lg:flex lg:w-1/2 xl:w-7/12 relative flex-col justify-between overflow-hidden bg-slate-950 p-10 xl:p-14 text-white">
        <!-- Background Image with Overlay -->
        <img
            src="{{ asset('images/auth-bg.jpg') }}"
            alt="Mehnaz Fatima Foundation"
            class="absolute inset-0 w-full h-full object-cover object-center transform scale-105 transition-transform duration-1000 ease-out"
        />

        <!-- Multi-layer Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/75 to-slate-900/60 backdrop-blur-[2px]"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-950/40 to-transparent"></div>
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-[#EF7F2E]/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Left Top: Brand Identity -->
        <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Mehnaz Fatima Foundation"
                    class="w-11 h-11 rounded-full object-contain bg-white/95 p-0.5 shadow-md shadow-black/30"
                />
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-white leading-tight">Mehnaz Fatima Foundation</h1>
                    <p class="text-xs text-amber-300/90 font-medium">Administration &amp; Governance Portal</p>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur border border-white/15 text-xs text-slate-200">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Protected System</span>
            </div>
        </div>

        <!-- Left Middle: Mission & Feature Highlights -->
        <div class="relative z-10 my-auto py-12 max-w-xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#EF7F2E]/20 border border-[#EF7F2E]/30 text-[#EF7F2E] text-xs font-semibold uppercase tracking-wider mb-6">
                <span>Enterprise Portal</span>
            </div>

            <h2 class="text-3xl xl:text-4xl font-extrabold text-white tracking-tight leading-tight mb-4">
                Empowering Communities, Transforming Lives.
            </h2>

            <p class="text-base text-slate-300 leading-relaxed mb-8">
                Welcome to the centralized management console. Access role-based security, comprehensive auditing, and granular administrative controls for the foundation.
            </p>

            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-white/5 backdrop-blur border border-white/10">
                    <div class="text-[#EF7F2E] text-lg font-bold mb-1">Role-Based Access</div>
                    <p class="text-xs text-slate-300 !mb-0">Granular role permissions protecting foundation operations.</p>
                </div>
                <div class="p-4 rounded-xl bg-white/5 backdrop-blur border border-white/10">
                    <div class="text-emerald-400 text-lg font-bold mb-1">Audit &amp; Security</div>
                    <p class="text-xs text-slate-300 !mb-0">Protected administrative endpoints with rate-limiting.</p>
                </div>
            </div>
        </div>

        <!-- Left Bottom: Inspirational Quote & Footer -->
        <div class="relative z-10 pt-6 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
            <div class="max-w-md italic text-slate-300">
                &ldquo;The best of people are those that bring most benefit to the rest of mankind.&rdquo;
            </div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-[11px] text-slate-300 font-medium">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>System Secure</span>
            </div>
        </div>
    </div>

    <!-- Right Column: Login Form -->
    <div class="w-full lg:w-1/2 xl:w-5/12 flex flex-col justify-between min-h-screen p-6 sm:p-10 lg:p-12 xl:p-16 bg-white dark:bg-slate-900 overflow-y-auto">
        <!-- Top Navigation -->
        <div class="flex items-center justify-between pb-6 gap-3">
            <!-- Mobile Brand Logo -->
            <div class="flex items-center gap-2.5 lg:hidden min-w-0">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Mehnaz Fatima Foundation"
                    class="w-9 h-9 rounded-full object-contain shrink-0 bg-white p-0.5 shadow-sm"
                />
                <span class="font-bold text-slate-900 dark:text-white text-sm truncate">Mehnaz Fatima Foundation</span>
            </div>

            <div class="hidden lg:block"></div>

            <a
                href="{{ url('/') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] transition-colors px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800 hover:border-[#EF7F2E]/40 dark:hover:border-[#EF7F2E]/40 shrink-0"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to website</span>
            </a>
        </div>

        <!-- Form Center Container -->
        <div class="w-full max-w-md mx-auto my-auto py-6">
            <!-- Form Header -->
            <div class="mb-8">
                <div class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-[#EF7F2E]/10 text-[#EF7F2E] font-bold mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Sign in to your account
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1.5 !mb-0">
                    Enter your credentials below to access the administrative dashboard.
                </p>
            </div>

            <!-- Quick Demo Credentials Banner -->
            <div class="mb-6 p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/70 text-xs">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-slate-700 dark:text-slate-200">Default Super Admin</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#EF7F2E]/15 text-[#EF7F2E]">Demo</span>
                    </div>
                    <button
                        type="button"
                        x-on:click="$wire.set('data.email', 'admin@example.com'); $wire.set('data.password', 'password')"
                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-[#EF7F2E]/10 hover:bg-[#EF7F2E]/20 text-[#EF7F2E] font-semibold text-[11px] transition-colors"
                        title="Click to auto-fill credentials"
                    >
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Auto-fill</span>
                    </button>
                </div>
                <div class="font-mono text-[11px] text-slate-600 dark:text-slate-400 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1.5">
                    <div>Email: <span class="text-emerald-600 dark:text-emerald-400 font-medium select-all">admin@example.com</span></div>
                    <div>Password: <span class="text-emerald-600 dark:text-emerald-400 font-medium select-all">password</span></div>
                </div>
            </div>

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

        <!-- Bottom Footer -->
        <div class="pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400">
            <div>
                &copy; {{ date('Y') }} Mehnaz Fatima Foundation. All rights reserved.
            </div>
            <div class="flex items-center gap-2 text-[11px]">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span class="text-emerald-600 dark:text-emerald-400 font-medium">SSL Encrypted &amp; Protected</span>
            </div>
        </div>
    </div>
</div>

<style>
    /* Enhanced Login Form Inputs & Dark Mode Visibility */
    .fi-simple-page .fi-fo-field-label {
        font-size: 0.85rem !important;
        font-weight: 600 !important;
        color: #334155;
        margin-bottom: 0.35rem;
    }
    .dark .fi-simple-page .fi-fo-field-label {
        color: #cbd5e1 !important;
    }
    .fi-simple-page .fi-input-wrp {
        border-radius: 0.75rem !important;
        border: 1.5px solid #e2e8f0 !important;
        background-color: #ffffff !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03) !important;
        transition: all 0.15s ease-in-out !important;
    }
    .fi-simple-page .fi-input-wrp:hover {
        border-color: #cbd5e1 !important;
    }
    .fi-simple-page .fi-input-wrp:focus-within {
        border-color: #EF7F2E !important;
        box-shadow: 0 0 0 3px rgba(239, 127, 46, 0.18) !important;
    }
    .dark .fi-simple-page .fi-input-wrp {
        background-color: #0f172a !important;
        border: 1.5px solid #334155 !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.3) !important;
    }
    .dark .fi-simple-page .fi-input-wrp:hover {
        border-color: #475569 !important;
    }
    .dark .fi-simple-page .fi-input-wrp:focus-within {
        border-color: #EF7F2E !important;
        box-shadow: 0 0 0 3px rgba(239, 127, 46, 0.3) !important;
    }
    .fi-simple-page .fi-input {
        font-size: 0.925rem !important;
        padding: 0.65rem 0.85rem !important;
    }
    .dark .fi-simple-page .fi-input {
        color: #f1f5f9 !important;
    }
    /* Checkbox Polish & Visibility */
    .fi-simple-page .fi-checkbox-input {
        width: 1.125rem !important;
        height: 1.125rem !important;
        border-radius: 0.375rem !important;
        border: 1.5px solid #94a3b8 !important;
        background-color: #ffffff !important;
        cursor: pointer !important;
        transition: all 0.15s ease !important;
    }
    .dark .fi-simple-page .fi-checkbox-input {
        background-color: #1e293b !important;
        border-color: #64748b !important;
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
        font-weight: 600 !important;
        font-size: 0.95rem !important;
        padding: 0.75rem 1rem !important;
        border-radius: 0.75rem !important;
        border: none !important;
        box-shadow: 0 4px 14px rgba(239, 127, 46, 0.25) !important;
        transition: all 0.2s ease-in-out !important;
    }
    .fi-simple-page .fi-ac-btn-action.fi-btn:hover {
        background: linear-gradient(135deg, #f0883b 0%, #e07425 100%) !important;
        box-shadow: 0 6px 18px rgba(239, 127, 46, 0.35) !important;
        transform: translateY(-1px);
    }
    .fi-simple-page .fi-ac-btn-action.fi-btn:active {
        transform: translateY(0);
    }
</style>
