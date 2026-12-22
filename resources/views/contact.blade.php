@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);

    // Format phone numbers (supports single or multi-line/comma-separated numbers from website settings)
    $phoneRaw = $siteSettings?->phone ?? '';
    $phoneNumbers = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $phoneRaw)));
    if (empty($phoneNumbers)) {
        $phoneNumbers = ['+92-5811 454966', '+92-5811 459892'];
    }

    // Format emails (supports single or multi-line/comma-separated emails from website settings)
    $emailRaw = $siteSettings?->email ?? '';
    $emailAddresses = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $emailRaw)));
    if (empty($emailAddresses)) {
        $emailAddresses = ['ceo@mff.org.pk', 'hro@mff.org.pk'];
    }

    // Active social links
    $socialLinks = collect($siteSettings?->social_links ?? [])->filter(fn ($item) => ($item['is_active'] ?? true) && filled($item['url'] ?? null));
    if ($socialLinks->isEmpty()) {
        $socialLinks = collect([
            ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com'],
            ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com'],
            ['platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com'],
            ['platform' => 'twitter', 'label' => 'X (Twitter)', 'url' => 'https://twitter.com'],
        ]);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Contact us — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="Get in touch with Mehnaz Fatima Foundation to learn more about our programs, partnerships, or ways you can support our mission. We'd love to hear from you.">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Cloudflare Turnstile if configured -->
    @if (($siteSettings?->turnstile_enabled ?? false) && filled($siteSettings?->turnstile_site_key))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
</head>
<body class="min-h-full flex flex-col font-sans text-slate-800 dark:text-slate-200 antialiased selection:bg-[#EF7F2E] selection:text-white bg-white dark:bg-slate-950">
    <!-- Header & Navigation -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- Flash Success Notification -->
        @if (session('contact_success'))
            <div x-data="{ show: true }" x-show="show" class="bg-emerald-50 dark:bg-emerald-950/60 border-b border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-200 py-3.5 px-4 sm:px-6">
                <div class="max-w-6xl mx-auto flex items-center justify-between gap-3 text-xs sm:text-sm font-semibold">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('contact_success') }}</span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-900 transition-colors cursor-pointer text-base leading-none">&times;</button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show" class="bg-rose-50 dark:bg-rose-950/60 border-b border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-200 py-3.5 px-4 sm:px-6">
                <div class="max-w-6xl mx-auto flex items-center justify-between gap-3 text-xs sm:text-sm font-semibold">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Please correct the errors in the form below before submitting.</span>
                    </div>
                    <button type="button" @click="show = false" class="text-rose-700 dark:text-rose-300 hover:text-rose-900 transition-colors cursor-pointer text-base leading-none">&times;</button>
                </div>
            </div>
        @endif

        <!-- Hero & Breadcrumb Banner -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800">
            <!-- Background Image -->
            <img
                src="{{ $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png') }}"
                alt="{{ $siteSettings?->school_name ?? 'Contact Mehnaz Fatima Foundation' }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Ambient Gradient Overlay (Balanced for high image visibility & sharp text legibility) -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                    <!-- Breadcrumbs Navigation -->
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
                            <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Contact Us</span>
                        </nav>
                    </div>

                    <!-- Page Headline & Subtitle -->
                    <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                        Contact Us
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                        Get in touch with Mehnaz Fatima Foundation to learn more about our programs, partnerships, or ways you can support our mission. We'd love to hear from you.
                    </p>
                </div>
            </div>
        </section>

        <!-- Main Content: Form (Left) & Contact Details (Right) -->
        <section class="py-10 sm:py-14 lg:py-16 bg-white dark:bg-slate-950">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

                    <!-- Left Column: Form -->
                    <div class="lg:col-span-7">
                        <h2 class="text-2xl sm:text-[28px] font-bold text-slate-900 dark:text-white tracking-tight mb-7">
                            Lets' get in touch
                        </h2>

                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                            @csrf

                            <!-- Name Field -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1.5">
                                    Name
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="e.g Adnan khan"
                                    required
                                    class="w-full px-4 py-2.5 sm:py-3 rounded-lg border @error('name') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E] focus:border-[#EF7F2E] text-sm transition"
                                >
                                @error('name')
                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1.5">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="e.g Adnankhan@gmail.com"
                                    required
                                    class="w-full px-4 py-2.5 sm:py-3 rounded-lg border @error('email') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E] focus:border-[#EF7F2E] text-sm transition"
                                >
                                @error('email')
                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone Field -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1.5">
                                    Phone
                                </label>
                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="e.g. +92 300 1234567"
                                    class="w-full px-4 py-2.5 sm:py-3 rounded-lg border @error('phone') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E] focus:border-[#EF7F2E] text-sm transition"
                                >
                                @error('phone')
                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Subject Field -->
                            <div>
                                <label for="subject" class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1.5">
                                    Subject
                                </label>
                                <div class="relative">
                                    <select
                                        id="subject"
                                        name="subject"
                                        required
                                        class="w-full px-4 py-2.5 sm:py-3 rounded-lg border @error('subject') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white appearance-none focus:outline-none focus:ring-2 focus:ring-[#EF7F2E] focus:border-[#EF7F2E] text-sm transition pr-10"
                                    >
                                        <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select subject</option>
                                        <option value="General Inquiry" {{ old('subject') === 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                                        <option value="Admissions & ECD Enrollment" {{ old('subject') === 'Admissions & ECD Enrollment' ? 'selected' : '' }}>Admissions & ECD Enrollment</option>
                                        <option value="Special Needs & Inclusive Education" {{ old('subject') === 'Special Needs & Inclusive Education' ? 'selected' : '' }}>Special Needs & Inclusive Education</option>
                                        <option value="Donations & Child Sponsorship" {{ old('subject') === 'Donations & Child Sponsorship' ? 'selected' : '' }}>Donations & Child Sponsorship</option>
                                        <option value="Volunteering & Careers" {{ old('subject') === 'Volunteering & Careers' ? 'selected' : '' }}>Volunteering & Careers</option>
                                        <option value="Corporate Partnerships & CSR" {{ old('subject') === 'Corporate Partnerships & CSR' ? 'selected' : '' }}>Corporate Partnerships & CSR</option>
                                        <option value="Other" {{ old('subject') === 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                                @error('subject')
                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Message Field -->
                            <div>
                                <label for="message" class="block text-sm font-medium text-slate-800 dark:text-slate-200 mb-1.5">
                                    Any message
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="5"
                                    placeholder="Write your message here"
                                    required
                                    class="w-full px-4 py-2.5 sm:py-3 rounded-lg border @error('message') border-rose-500 @else border-slate-300 dark:border-slate-700 @enderror bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#EF7F2E] focus:border-[#EF7F2E] text-sm transition resize-y"
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Cloudflare Turnstile if configured -->
                            @if (($siteSettings?->turnstile_enabled ?? false) && filled($siteSettings?->turnstile_site_key))
                                <div class="pt-1">
                                    <div class="cf-turnstile" data-sitekey="{{ $siteSettings->turnstile_site_key }}" data-theme="auto"></div>
                                    @error('cf-turnstile-response')
                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <!-- Submit Button -->
                            <div class="pt-2">
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center px-7 py-2.5 bg-[#EF7F2E] hover:bg-[#d96b1d] text-white font-semibold text-sm rounded-lg shadow-sm hover:shadow transition-all duration-200 cursor-pointer"
                                >
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Right Column: Contact Details (faithful to PDF mockup) -->
                    <div class="lg:col-span-5 space-y-7 lg:pl-6 pt-1">

                        <!-- Address Block -->
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded-full border border-[#EF7F2E] flex items-center justify-center text-[#EF7F2E] shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Address</h3>
                            </div>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
                                {{ $siteSettings?->address ?: 'Hussainabad Colony, Near Serena Hotel Jutial, Gilgit, Pakistan' }}
                            </p>
                        </div>

                        <!-- Phone Block -->
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded-full border border-[#EF7F2E] flex items-center justify-center text-[#EF7F2E] shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Phone</h3>
                            </div>
                            <div class="mt-2 space-y-1">
                                @foreach ($phoneNumbers as $phone)
                                    <div>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-[#EF7F2E] transition-colors">
                                            {{ $phone }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Email Block -->
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded-full border border-[#EF7F2E] flex items-center justify-center text-[#EF7F2E] shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Email</h3>
                            </div>
                            <div class="mt-2 space-y-1">
                                @foreach ($emailAddresses as $email)
                                    <div>
                                        <a href="mailto:{{ $email }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-[#EF7F2E] transition-colors">
                                            {{ $email }}
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Social links Block -->
                        <div>
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded-full border border-[#EF7F2E] flex items-center justify-center text-[#EF7F2E] shrink-0">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">Social links</h3>
                            </div>
                            <div class="mt-3 flex flex-wrap items-center gap-2.5">
                                @foreach ($socialLinks as $social)
                                    @php
                                        $platform = strtolower($social['platform'] ?? '');
                                    @endphp
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="{{ $social['label'] ?? ucfirst($platform) }}"
                                        class="w-7 h-7 rounded-full bg-slate-900 hover:bg-[#EF7F2E] text-white flex items-center justify-center transition-all duration-200"
                                        aria-label="{{ $social['label'] ?? ucfirst($platform) }}"
                                    >
                                        @if ($platform === 'facebook')
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                        @elseif ($platform === 'instagram')
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                        @elseif ($platform === 'linkedin')
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                        @elseif ($platform === 'twitter')
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                        @elseif ($platform === 'youtube')
                                            <svg class="w-3 h-3 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        @else
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- "Find us" Map Section -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 sm:pb-16 lg:pb-20">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white text-center mb-8 tracking-tight">
                Find us
            </h2>

            <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-sm bg-slate-100 dark:bg-slate-900 min-h-[380px] sm:min-h-[420px]">
                @if (filled($siteSettings?->map_embed_code))
                    <div class="w-full h-[380px] sm:h-[420px] lg:h-[460px] [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0">
                        {!! $siteSettings->map_embed_code !!}
                    </div>
                @else
                    <iframe
                        src="https://maps.google.com/maps?q=Mehnaz%20Fatima%20Foundation%20Jutial%20Gilgit&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="420"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Mehnaz Fatima Foundation Location Map"
                        class="w-full h-[380px] sm:h-[420px] lg:h-[460px] border-0"
                    ></iframe>
                @endif
            </div>
        </section>
    </main>

    <!-- Site Footer -->
    @include('partials.footer')
</body>
</html>
