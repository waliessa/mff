<!-- Site Footer (MFF Theme: Background MFF-Orange #EF7F2E, Text & Nav #212529 Bold, Hover #f5f5f5, All Icons #fff) -->
<footer id="contact" class="bg-[#EF7F2E] text-[#212529] pt-10 sm:pt-14 pb-8 border-t border-[#D96B1D] text-xs mt-auto relative overflow-hidden">
    <!-- Top Signature Brand Accent Line -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-[#2AAC59]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-10">
            <!-- Col 1: Brand & Foundation Overview (Span 2) -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <img
                        src="{{ $siteSettings?->footer_logo_url ?? asset('images/logo.png') }}"
                        alt="{{ $siteSettings?->footer_logo_alt ?? ($siteSettings?->school_name ?? 'Mehnaz Fatima Foundation Logo') }}"
                        class="w-12 h-12 rounded-full object-contain shrink-0 ring-2 ring-white/50 bg-white/20 p-0.5 shadow-sm"
                    >
                    <div class="min-w-0">
                        <span class="text-base sm:text-lg font-black text-[#212529] tracking-tight leading-tight block">
                            {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}
                        </span>
                        <p class="text-[10.5px] text-[#212529] font-bold tracking-wide uppercase mt-0.5">
                            {{ $siteSettings?->school_tagline ?? 'Quality Education • Inclusive Rehabilitation' }}
                        </p>
                    </div>
                </div>

                <p class="text-[#212529] font-medium leading-relaxed text-xs pr-2 sm:pr-6">
                    Stimulating lives through quality education & inclusive services. A registered non-profit organization providing early childhood development, inclusive schooling, and specialized rehabilitation therapies for children of all abilities in Gilgit-Baltistan.
                </p>

                @if (!empty($siteSettings?->social_links))
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        @foreach ($siteSettings->social_links as $social)
                            @if ($social['is_active'] ?? true)
                                <a
                                    href="{{ $social['url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="{{ $social['label'] ?? ucfirst($social['platform'] ?? 'Link') }}"
                                    class="social-link w-7 h-7 rounded-full bg-white/20 hover:bg-white text-white hover:text-[#2AAC59] flex items-center justify-center transition-all shadow-xs text-xs font-bold"
                                    aria-label="{{ $social['label'] ?? 'Social Link' }}"
                                >
                                    @php
                                        $platform = strtolower($social['platform'] ?? '');
                                    @endphp
                                    @if ($platform === 'facebook')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                    @elseif ($platform === 'instagram')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    @elseif ($platform === 'linkedin')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    @elseif ($platform === 'youtube')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                    @elseif ($platform === 'twitter')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                    @elseif ($platform === 'whatsapp')
                                        <svg class="social-svg w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                    @else
                                        <svg class="social-svg w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                    @endif
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Col 2: Educational Programs -->
            <div class="space-y-4">
                <h4 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    <span>{{ $footerProgramsMenu?->name ?? 'Programs' }}</span>
                </h4>
                <ul class="space-y-2.5">
                    @if ($footerProgramsMenu && $footerProgramsMenu->rootItems->isNotEmpty())
                        @foreach ($footerProgramsMenu->rootItems as $item)
                            @php
                                $itemUrl = str_starts_with($item->formatted_url, '#') ? url('/' . $item->formatted_url) : $item->formatted_url;
                            @endphp
                            <li>
                                <a
                                    href="{{ $itemUrl }}"
                                    target="{{ $item->target ?? '_self' }}"
                                    class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline"
                                >
                                    <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                    <span>{{ $item->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li>
                            <a href="{{ url('/#programs') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Inclusive Schooling</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#programs') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Special Needs Therapy</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#programs') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Early Childhood Development</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#programs') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Clean Water Systems</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/#programs') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Community Support</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Col 3: Foundation Credentials & Governance -->
            <div class="space-y-4">
                <h4 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    <span>{{ $footerAboutMenu?->name ?? 'About MFF' }}</span>
                </h4>
                <ul class="space-y-2.5">
                    @if ($footerAboutMenu && $footerAboutMenu->rootItems->isNotEmpty())
                        @foreach ($footerAboutMenu->rootItems as $item)
                            @php
                                $itemUrl = str_starts_with($item->formatted_url, '#') ? url('/' . $item->formatted_url) : $item->formatted_url;
                            @endphp
                            <li>
                                <a
                                    href="{{ $itemUrl }}"
                                    target="{{ $item->target ?? '_self' }}"
                                    class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline"
                                >
                                    <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                    <span>{{ $item->title }}</span>
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li>
                            <a href="{{ url('/about') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>About Us &amp; Introduction</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/about#story') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Our Story &amp; Journey</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/about#values') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Vision, Mission &amp; Values</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/about#history') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Milestone History</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('accreditations.index') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Accreditations &amp; Audits</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/our-team') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Our Team &amp; Leadership</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/academic-calendar') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Academic Calendar</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/annual-reports') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Annual Financials</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/gallery') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Campus Photo Gallery</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('videos.index') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Video Gallery</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/alumni') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Alumni Stories &amp; Network</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/careers') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Careers &amp; Opportunities</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/downloads') }}" class="footer-nav-link group flex items-center gap-1.5 text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors py-0.5 !no-underline">
                                <span class="text-white group-hover:text-[#f5f5f5] group-hover:translate-x-0.5 transition-all text-xs font-bold">&rsaquo;</span>
                                <span>Certifications & Audits</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Col 4: Headquarters & Contact Details -->
            <div class="space-y-4">
                <h4 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    <span>Headquarters</span>
                </h4>
                <ul class="space-y-3 text-[#212529] font-medium">
                    <li class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-white shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="leading-relaxed">{{ $siteSettings?->address ?? 'Mehnaz Fatima Foundation Complex, Near Serena Hotel, Jutial, Gilgit, Pakistan' }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings?->phone ?? '+925811455200') }}" class="footer-nav-link text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors !no-underline">{{ $siteSettings?->phone ?? '+92 (5811) 455-200' }}</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:{{ $siteSettings?->email ?? 'info@mehnazfatima.org' }}" class="footer-nav-link text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors !no-underline">{{ $siteSettings?->email ?? 'info@mehnazfatima.org' }}</a>
                    </li>
                    <li class="flex items-center gap-2.5 text-[#212529] text-[11px] pt-1">
                        <svg class="w-3.5 h-3.5 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Office Hours: {{ $siteSettings?->office_hours ?? 'Mon – Fri 8:00 AM – 3:00 PM' }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Subfooter Bar -->
        <div class="pt-8 border-t border-[#D96B1D] flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] sm:text-xs text-[#212529] font-medium">
            <p>&copy; {{ date('Y') }} {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}. All rights reserved.</p>

            <div class="flex flex-wrap items-center gap-3 sm:gap-5">
                @if ($footerLegalMenu && $footerLegalMenu->rootItems->isNotEmpty())
                    @foreach ($footerLegalMenu->rootItems as $idx => $item)
                        @if ($idx > 0)
                            <span class="text-[#212529]/40">&bull;</span>
                        @endif
                        @php
                            $legalUrl = str_starts_with($item->formatted_url, '#') ? url('/' . $item->formatted_url) : $item->formatted_url;
                        @endphp
                        <a
                            href="{{ $legalUrl }}"
                            target="{{ $item->target ?? '_self' }}"
                            class="footer-nav-link text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors !no-underline"
                        >
                            {{ $item->title }}
                        </a>
                    @endforeach
                @else
                    <a href="{{ url('/#privacy') }}" class="footer-nav-link text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors !no-underline">Privacy Policy</a>
                    <span class="text-[#212529]/40">&bull;</span>
                    <a href="{{ url('/#terms') }}" class="footer-nav-link text-[#212529] font-bold hover:text-[#f5f5f5] transition-colors !no-underline">Terms of Governance</a>
                @endif
            </div>
        </div>
    </div>
</footer>
