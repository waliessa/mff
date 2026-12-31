@php
    $showFooterPrograms = $footerProgramsMenu ? $footerProgramsMenu->is_active : true;
    $showFooterAbout = $footerAboutMenu ? $footerAboutMenu->is_active : true;
    $showFooterLegal = $footerLegalMenu ? $footerLegalMenu->is_active : true;
    $footerPhones = collect(explode(',', $siteSettings?->phone ?? '+92 (5811) 455-200'))
        ->map(fn (string $phone) => trim($phone))
        ->filter()
        ->values();
    $footerEmails = collect(explode(',', $siteSettings?->email ?? 'info@mehnazfatima.org'))
        ->map(fn (string $email) => trim($email))
        ->filter()
        ->values();
@endphp

<!-- Site Footer (Executive Dark Slate #0F172A with MFF Orange #EF7F2E & MFF Green #2AAC59 Brand Accents) -->
<footer id="contact" class="bg-[#0F172A] text-slate-300 mt-auto relative overflow-hidden">
    <!-- Top Signature Dual-Brand Accent Bar -->
    <div class="h-1 w-full bg-gradient-to-r from-[#2AAC59] via-[#EF7F2E] to-[#2AAC59]"></div>

    <!-- Subtle Ambient Brand Glows -->
    <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-[#EF7F2E]/[0.07] blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-[#2AAC59]/[0.07] blur-3xl"></div>

    <!-- Main Footer Columns -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-10 sm:pb-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-9 lg:gap-10">
            <!-- Col 1: Brand & Foundation Overview -->
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3.5 group !no-underline">
                    <img
                        src="{{ $siteSettings?->footer_logo_url ?? asset('images/logo.png') }}"
                        alt="{{ $siteSettings?->footer_logo_alt ?? ($siteSettings?->school_name ?? 'Mehnaz Fatima Foundation Logo') }}"
                        class="w-13 h-13 rounded-full object-contain shrink-0 bg-white p-1 ring-2 ring-[#EF7F2E]/50 shadow-lg shadow-black/25 group-hover:ring-[#EF7F2E] transition-all"
                    >
                    <div class="min-w-0">
                        <span class="text-base sm:text-lg font-extrabold text-white tracking-tight leading-tight block">
                            {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}
                        </span>
                        <p class="text-[10px] text-[#EF7F2E] font-bold tracking-[0.12em] uppercase mt-1 mb-0">
                            {{ $siteSettings?->school_tagline ?? 'Quality Education • Inclusive Rehabilitation' }}
                        </p>
                    </div>
                </a>

                <p class="text-slate-300/90 font-normal leading-relaxed text-[13px] pr-0 lg:pr-4 mb-0">
                    Stimulating lives through quality education & inclusive services. A registered non-profit organization providing early childhood development, inclusive schooling, and specialized rehabilitation therapies for children of all abilities in Gilgit-Baltistan.
                </p>

                @if (!empty($siteSettings?->social_links))
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        @foreach ($siteSettings->social_links as $social)
                            @if ($social['is_active'] ?? true)
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="{{ $social['label'] ?? ucfirst($social['platform'] ?? 'Link') }}"
                                    class="social-link w-9 h-9 rounded-full flex items-center justify-center transition-all text-xs font-bold"
                                    aria-label="{{ $social['label'] ?? 'Social Link' }}"
                                >
                                    @php
                                        $platform = strtolower($social['platform'] ?? '');
                                    @endphp
                                    @if ($platform === 'facebook')
                                        <svg class="social-svg w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    @elseif ($platform === 'instagram')
                                        <svg class="social-svg w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    @elseif ($platform === 'linkedin')
                                        <svg class="social-svg w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    @elseif ($platform === 'youtube')
                                        <svg class="social-svg w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                    @elseif ($platform === 'twitter')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                    @elseif ($platform === 'whatsapp')
                                        <svg class="social-svg w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                    @else
                                        <svg class="social-svg w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                    @endif
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Col 2: Educational Programs -->
            @if ($showFooterPrograms)
                <div class="lg:col-span-3 space-y-5">
                    <div class="space-y-2">
                        <h4 class="text-xs font-extrabold text-white uppercase tracking-[0.14em] flex items-center gap-2">
                            <span>{{ $footerProgramsMenu?->name ?? 'Programs' }}</span>
                        </h4>
                        <div class="h-0.5 w-8 rounded-full bg-gradient-to-r from-[#EF7F2E] to-[#2AAC59]"></div>
                    </div>

                    <ul class="space-y-2.5 pl-0 mb-0 list-none text-[13px]">
                        @if ($footerProgramsMenu && $footerProgramsMenu->rootItems->isNotEmpty())
                            @foreach ($footerProgramsMenu->rootItems as $item)
                                @php
                                    $itemUrl = str_starts_with($item->formatted_url, '#') ? url('/' . $item->formatted_url) : $item->formatted_url;
                                @endphp
                                <li>
                                    <a
                                        href="{{ $itemUrl }}"
                                        target="{{ $item->target ?? '_self' }}"
                                        class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline"
                                    >
                                        <span class="text-[#EF7F2E] group-hover:translate-x-1 transition-transform text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                        <span>{{ $item->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @elseif (isset($footerFallbackPrograms) && $footerFallbackPrograms->isNotEmpty())
                            @foreach ($footerFallbackPrograms as $program)
                                <li>
                                    <a
                                        href="{{ route('programs.show', $program->slug) }}"
                                        class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline"
                                    >
                                        <span class="text-[#EF7F2E] group-hover:translate-x-1 transition-transform text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                        <span>{{ $program->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li>
                                <a href="{{ route('programs.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#EF7F2E] group-hover:translate-x-1 transition-transform text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Inclusive Schooling</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('programs.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#EF7F2E] group-hover:translate-x-1 transition-transform text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Special Needs Therapy</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('programs.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#EF7F2E] group-hover:translate-x-1 transition-transform text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Early Childhood Development</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('programs.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#EF7F2E] group-hover:translate-x-1 transition-transform text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>All Academic Programs</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Col 3: Foundation Credentials & Governance -->
            @if ($showFooterAbout)
                <div class="lg:col-span-2 space-y-5">
                    <div class="space-y-2">
                        <h4 class="text-xs font-extrabold text-white uppercase tracking-[0.14em] flex items-center gap-2">
                            <span>{{ $footerAboutMenu?->name ?? 'About MFF' }}</span>
                        </h4>
                        <div class="h-0.5 w-8 rounded-full bg-gradient-to-r from-[#2AAC59] to-[#EF7F2E]"></div>
                    </div>

                    <ul class="space-y-2.5 pl-0 mb-0 list-none text-[13px]">
                        @if ($footerAboutMenu && $footerAboutMenu->rootItems->isNotEmpty())
                            @foreach ($footerAboutMenu->rootItems as $item)
                                @php
                                    $itemUrl = str_starts_with($item->formatted_url, '#') ? url('/' . $item->formatted_url) : $item->formatted_url;
                                @endphp
                                <li>
                                    <a
                                        href="{{ $itemUrl }}"
                                        target="{{ $item->target ?? '_self' }}"
                                        class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline"
                                    >
                                        <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                        <span>{{ $item->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li>
                                <a href="{{ url('/about') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>About Us &amp; Introduction</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/about#story') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Our Story &amp; Journey</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/about#values') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Vision, Mission &amp; Values</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/about#history') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Milestone History</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('accreditations.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Accreditations &amp; Audits</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/our-team') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Our Team &amp; Leadership</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/academic-calendar') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Academic Calendar</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('trainings.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Trainings &amp; Development</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/annual-reports') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Annual Financials</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/gallery') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Campus Photo Gallery</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('videos.index') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Video Gallery</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/alumni') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Alumni Stories &amp; Network</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/careers') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Careers &amp; Opportunities</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/downloads') }}" class="footer-nav-link group flex items-start gap-2 text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors py-0.5 leading-snug !no-underline">
                                    <span class="text-[#2AAC59] group-hover:text-[#EF7F2E] group-hover:translate-x-1 transition-all text-sm font-bold leading-snug shrink-0">&rsaquo;</span>
                                    <span>Certifications &amp; Audits</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif

            <!-- Col 4: Headquarters & Contact Details -->
            <div class="lg:col-span-3 space-y-5">
                <div class="space-y-2">
                    <h4 class="text-xs font-extrabold text-white uppercase tracking-[0.14em] flex items-center gap-2">
                        <span>Headquarters</span>
                    </h4>
                    <div class="h-0.5 w-8 rounded-full bg-gradient-to-r from-[#EF7F2E] to-[#2AAC59]"></div>
                </div>

                <ul class="space-y-3.5 text-slate-300 pl-0 mb-0 list-none text-[13px]">
                    <li class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-white/[0.06] ring-1 ring-white/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <span class="leading-relaxed text-slate-300">{{ $siteSettings?->address ?? 'Mehnaz Fatima Foundation Complex, Near Serena Hotel, Jutial, Gilgit, Pakistan' }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-white/[0.06] ring-1 ring-white/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </span>
                        <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 leading-snug pt-1">
                            @foreach ($footerPhones as $phoneNumber)
                                <span class="inline-flex items-center">
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneNumber) }}" class="footer-nav-link text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors !no-underline">{{ $phoneNumber }}</a>@if (! $loop->last)<span class="text-slate-500">,</span>@endif
                                </span>
                            @endforeach
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-white/[0.06] ring-1 ring-white/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 leading-snug pt-1">
                            @foreach ($footerEmails as $emailAddress)
                                <span class="inline-flex items-center">
                                    <a href="mailto:{{ $emailAddress }}" class="footer-nav-link text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors !no-underline">{{ $emailAddress }}</a>@if (! $loop->last)<span class="text-slate-500">,</span>@endif
                                </span>
                            @endforeach
                        </div>
                    </li>
                    <li class="flex items-start gap-3 text-slate-400 text-xs">
                        <span class="w-7 h-7 rounded-lg bg-white/[0.06] ring-1 ring-white/10 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div class="leading-snug">
                            <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-400">Office Hours</span>
                            <span class="block text-slate-300 mt-0.5">{{ $siteSettings?->office_hours ?? 'Mon – Fri 8:00 AM – 3:00 PM' }}</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom Subfooter Bar -->
    <div class="border-t border-white/10 bg-black/20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <p class="mb-0 text-slate-400">
                &copy; {{ date('Y') }} <span class="text-slate-200 font-semibold">{{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</span>. All rights reserved.
            </p>

            @if ($showFooterLegal)
                <div class="flex flex-wrap items-center gap-3 sm:gap-5">
                    @if ($footerLegalMenu && $footerLegalMenu->rootItems->isNotEmpty())
                        @foreach ($footerLegalMenu->rootItems as $idx => $item)
                            @if ($idx > 0)
                                <span class="text-slate-600">&bull;</span>
                            @endif
                            @php
                                $legalUrl = str_starts_with($item->formatted_url, '#') ? url('/' . $item->formatted_url) : $item->formatted_url;
                            @endphp
                            <a
                                href="{{ $legalUrl }}"
                                target="{{ $item->target ?? '_self' }}"
                                class="footer-nav-link text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors !no-underline"
                            >
                                {{ $item->title }}
                            </a>
                        @endforeach
                    @else
                        <a href="{{ url('/#privacy') }}" class="footer-nav-link text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors !no-underline">Privacy Policy</a>
                        <span class="text-slate-600">&bull;</span>
                        <a href="{{ url('/#terms') }}" class="footer-nav-link text-slate-300 font-medium hover:text-[#EF7F2E] transition-colors !no-underline">Terms of Governance</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</footer>
