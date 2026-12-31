<!-- Header & Navigation Container with Scoped Alpine State -->
<div
    x-data="{
        mobileMenuOpen: false,
        openDropdown: null,
        mobileDropdown: null,
        navVisibleCount: null,
        navItemWidths: [],
        lastIs2xl: window.innerWidth >= 1536,
        currentHash: window.location.hash || '',
        activeHash: (window.location.hash || '').replace('#', '').toLowerCase(),
        init() {
            const updateHash = () => {
                this.currentHash = window.location.hash || '';
                this.activeHash = (window.location.hash || '').replace('#', '').toLowerCase();
            };
            window.addEventListener('hashchange', updateHash);
            if (window.location.hash) {
                updateHash();
            }

            const isHomePage = (window.location.pathname === '/' || window.location.pathname === '');
            if (isHomePage) {
                const handleScroll = () => {
                    if (window.scrollY < 120 && !window.location.hash) {
                        this.activeHash = '';
                        this.currentHash = '';
                    }
                };
                window.addEventListener('scroll', handleScroll, { passive: true });

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting && entry.target.id) {
                            this.activeHash = entry.target.id.toLowerCase();
                            this.currentHash = '#' + entry.target.id;
                        }
                    });
                }, { rootMargin: '-15% 0px -65% 0px', threshold: 0.05 });

                document.querySelectorAll('section[id], div[id], footer[id]').forEach(el => {
                    if (el.id && ['beliefs', 'about', 'programs', 'donate', 'values', 'impact', 'contact', 'team', 'downloads', 'alumni'].includes(el.id)) {
                        observer.observe(el);
                    }
                });
            }

            this.$nextTick(() => {
                this.measureAndUpdateNav();
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(() => this.measureAndUpdateNav(true));
                }
                const headerRow = this.$refs.headerRow;
                if (headerRow && typeof ResizeObserver !== 'undefined') {
                    const ro = new ResizeObserver(() => this.measureAndUpdateNav(false));
                    ro.observe(headerRow);
                } else {
                    window.addEventListener('resize', () => this.measureAndUpdateNav(false), { passive: true });
                }
            });
        },
        measureAndUpdateNav(forceRemeasure = false) {
            const nav = this.$refs.desktopNav;
            if (!nav || window.innerWidth < 1280) {
                this.navVisibleCount = null;
                return;
            }

            const items = Array.from(nav.querySelectorAll('[data-nav-index]'));
            if (!items.length) {
                this.navVisibleCount = 0;
                return;
            }

            const is2xl = window.innerWidth >= 1536;
            const crossedBreakpoint = is2xl !== this.lastIs2xl;
            this.lastIs2xl = is2xl;

            if (forceRemeasure || crossedBreakpoint || this.navItemWidths.length !== items.length) {
                this.navVisibleCount = null;
                this.$nextTick(() => {
                    this.navItemWidths = items.map(el => Math.ceil(el.getBoundingClientRect().width));
                    this.computeNavFit();
                });
                return;
            }

            this.computeNavFit();
        },
        computeNavFit() {
            const nav = this.$refs.desktopNav;
            if (!nav || window.innerWidth < 1280) {
                this.navVisibleCount = null;
                return;
            }

            const available = nav.clientWidth;
            if (available <= 0 || !this.navItemWidths.length) {
                return;
            }

            const computedStyle = window.getComputedStyle(nav);
            const gap = parseFloat(computedStyle.columnGap || computedStyle.gap || '4') || 4;
            const totalItems = this.navItemWidths.length;

            const totalAllWidth = this.navItemWidths.reduce((sum, w, idx) => sum + w + (idx > 0 ? gap : 0), 0);
            if (totalAllWidth <= available) {
                this.navVisibleCount = totalItems;
                return;
            }

            const moreButtonWidth = 78 + gap;
            const budget = Math.max(0, available - moreButtonWidth);
            let used = 0;
            let count = 0;

            for (let i = 0; i < totalItems; i++) {
                const nextWidth = this.navItemWidths[i] + (count > 0 ? gap : 0);
                if (used + nextWidth <= budget) {
                    used += nextWidth;
                    count++;
                } else {
                    break;
                }
            }

            this.navVisibleCount = count;
        },
        isNavActive(hashTarget, isServerActive) {
            const isHomePage = (window.location.pathname === '/' || window.location.pathname === '');
            if (!isHomePage) {
                return !!isServerActive;
            }

            if (this.activeHash) {
                if (!hashTarget) {
                    return false;
                }
                const target = hashTarget.toLowerCase().replace('#', '');
                const current = this.activeHash.toLowerCase().replace('#', '');

                if (target === current) {
                    return true;
                }
                if (target === 'about' && (current === 'beliefs' || current === 'values')) {
                    return true;
                }
                if (target === 'programs' && current === 'programs') {
                    return true;
                }
                if (target === 'involved' && current === 'donate') {
                    return true;
                }
                if (target === 'resources' && current === 'downloads') {
                    return true;
                }
                return false;
            }

            if (!hashTarget || hashTarget === 'home') {
                return true;
            }

            return false;
        },
        toggleDropdown(name) {
            this.openDropdown = (this.openDropdown === name) ? null : name;
        },
        toggleMobileDropdown(name) {
            this.mobileDropdown = (this.mobileDropdown === name) ? null : name;
        },
        closeAll() {
            this.openDropdown = null;
        }
    }"
    @keydown.escape.window="closeAll(); mobileMenuOpen = false"
    class="relative z-40"
>
    @php
        $topbarMenu = $topbarMenu ?? rescue(fn () => \App\Models\Menu::getTree('topbar'), null, false);
        $showTopbar = $topbarMenu ? $topbarMenu->is_active : true;
        $topbarNotice = $topbarMenu ? $topbarMenu->description : 'Admissions & ECD Enrollment Open for Academic Session 2026–2027';
        $topbarItems = ($topbarMenu && $topbarMenu->is_active)
            ? $topbarMenu->rootItems
            : ($topbarMenu ? collect() : collect([
                (object) ['title' => 'Alumni', 'formatted_url' => url('/alumni'), 'target' => '_self'],
                (object) ['title' => 'Alumni Registration', 'formatted_url' => url('/alumni/register'), 'target' => '_self'],
                (object) ['title' => 'Our Team', 'formatted_url' => url('/our-team'), 'target' => '_self'],
                (object) ['title' => 'Downloads', 'formatted_url' => url('/downloads'), 'target' => '_self'],
            ]));

        $mainMenu = $mainMenu ?? rescue(fn () => \App\Models\Menu::getTree('main'), null, false);
        $showMainMenu = $mainMenu ? $mainMenu->is_active : true;
        $mainNavItems = ($mainMenu && $mainMenu->is_active)
            ? ($mainMenu->rootItems->where('is_button', false))
            : ($mainMenu ? collect() : collect());
        $mainCtaItem = ($mainMenu && $mainMenu->is_active)
            ? ($mainMenu->rootItems->firstWhere('is_button', true))
            : ($mainMenu ? null : (object) ['title' => 'Donate Now', 'formatted_url' => route('donate'), 'target' => '_self', 'button_style' => 'primary']);

        if (! $mainMenu && $mainNavItems->isEmpty()) {
            $mainNavItems = collect([
                (object) [
                    'id' => 'about',
                    'title' => 'About Us',
                    'formatted_url' => url('/about'),
                    'target' => '_self',
                    'children' => collect([
                        (object) ['title' => 'Introduction & Overview', 'description' => 'About Mehnaz Fatima Foundation', 'formatted_url' => url('/about'), 'target' => '_self'],
                        (object) ['title' => 'Our Story & Journey', 'description' => 'From a small Montessori to regional movement', 'formatted_url' => url('/about#story'), 'target' => '_self'],
                        (object) ['title' => 'Vision, Mission & Core Values', 'description' => 'Dignity, neurodiversity & inclusion', 'formatted_url' => url('/about#values'), 'target' => '_self'],
                        (object) ['title' => 'Our History', 'description' => 'Interactive milestone timeline', 'formatted_url' => url('/about#history'), 'target' => '_self'],
                        (object) ['title' => 'Accreditations & Achievements', 'description' => 'SECP, PCP, EAD & regional bodies', 'formatted_url' => route('accreditations.index'), 'target' => '_self'],
                        (object) ['title' => 'Our Team', 'description' => 'Patrons, Board & Leadership', 'formatted_url' => url('/our-team'), 'target' => '_self'],
                        (object) ['title' => 'Organogram', 'description' => 'Our leadership & organizational structure', 'formatted_url' => url('/organogram'), 'target' => '_self'],
                        (object) ['title' => 'School Facilities', 'description' => 'Therapeutic, athletic & academic spaces', 'formatted_url' => route('facilities.index'), 'target' => '_self'],
                        (object) ['title' => 'Trainings & Development', 'description' => 'Professional development, workshops & internships', 'formatted_url' => route('trainings.index'), 'target' => '_self'],
                    ]),
                ],
                (object) [
                    'id' => 'programs',
                    'title' => 'Programs',
                    'formatted_url' => url('/#programs'),
                    'target' => '_self',
                    'children' => collect([
                        (object) ['title' => 'Inclusive School Education', 'description' => 'From early learning to secondary schooling', 'formatted_url' => url('/#programs'), 'target' => '_self'],
                        (object) ['title' => 'Special Needs & Therapy', 'description' => 'Speech, physio & behavioral rehabilitation', 'formatted_url' => url('/#programs'), 'target' => '_self'],
                        (object) ['title' => 'Early Childhood Development', 'description' => 'Montessori-inspired foundation programs', 'formatted_url' => url('/#programs'), 'target' => '_self'],
                        (object) ['title' => 'Community & Water Projects', 'description' => 'Clean drinking water & nutrition drives', 'formatted_url' => url('/#programs'), 'target' => '_self'],
                    ]),
                ],
                (object) [
                    'id' => 'impact',
                    'title' => 'Impact',
                    'formatted_url' => url('/impact'),
                    'target' => '_self',
                    'children' => collect(),
                ],
                (object) [
                    'id' => 'involved',
                    'title' => 'Get Involved',
                    'formatted_url' => url('/#involved'),
                    'target' => '_self',
                    'children' => collect([
                        (object) ['title' => 'Donate & Sponsor a Child', 'description' => 'Online bank transfer, Raast & QR codes', 'formatted_url' => route('donate'), 'target' => '_self'],
                        (object) ['title' => 'Volunteer Opportunities', 'description' => 'Teach, mentor or support our clinics', 'formatted_url' => url('/volunteer'), 'target' => '_self'],
                        (object) ['title' => 'Corporate Partnerships', 'description' => 'Collaborative CSR initiatives', 'formatted_url' => url('/#contact'), 'target' => '_self'],
                    ]),
                ],
                (object) [
                    'id' => 'resources',
                    'title' => 'Resources',
                    'formatted_url' => url('/#resources'),
                    'target' => '_self',
                    'children' => collect([
                        (object) ['title' => 'Academic Calendar', 'description' => 'Key term dates, exams & school holidays', 'formatted_url' => url('/academic-calendar'), 'target' => '_self'],
                        (object) ['title' => 'Forms & Prospectus', 'description' => 'Download registration & syllabus documents', 'formatted_url' => url('/downloads?category=Forms'), 'target' => '_self'],
                        (object) ['title' => 'Annual Reports', 'description' => 'Transparency and impact metrics', 'formatted_url' => url('/annual-reports'), 'target' => '_self'],
                        (object) ['title' => 'Photo Gallery', 'description' => 'Campus moments, sports & activities', 'formatted_url' => url('/gallery'), 'target' => '_self'],
                        (object) ['title' => 'Video Gallery', 'description' => 'Documentaries, student stories & events', 'formatted_url' => route('videos.index'), 'target' => '_self'],
                        (object) ['title' => 'Newsletters & Media', 'description' => 'Quarterly updates & community stories', 'formatted_url' => url('/downloads'), 'target' => '_self'],
                    ]),
                ],
                (object) [
                    'id' => 'contact',
                    'title' => 'Contact',
                    'formatted_url' => url('/contact'),
                    'target' => '_self',
                    'children' => collect(),
                ],
            ]);
        }

        // Helper to ensure in-page anchors work seamlessly across all pages
        $formatNavUrl = function ($url) {
            if (str_starts_with($url, '#')) {
                return url('/' . $url);
            }
            return $url;
        };

        // Helper to extract clean hash target from a URL
        $getHash = function ($url) {
            if (blank($url)) {
                return '';
            }
            if (str_starts_with($url, '#')) {
                return ltrim($url, '#');
            }
            $fragment = parse_url($url, PHP_URL_FRAGMENT);
            if (! empty($fragment)) {
                return $fragment;
            }
            $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
            return $path;
        };

        // Helper to determine if a URL/item is active based on current route/path
        $isUrlActive = function ($url, $item = null) use (&$program) {
            if (blank($url)) {
                return false;
            }

            $currentPath = trim(request()->path(), '/');

            // Format target URL
            $targetUrl = $url;
            if (str_starts_with($url, '#')) {
                $targetUrl = url('/' . $url);
            } elseif (! str_starts_with($url, 'http://') && ! str_starts_with($url, 'https://')) {
                $targetUrl = url($url);
            }

            $targetPath = trim(parse_url($targetUrl, PHP_URL_PATH) ?? '', '/');
            $targetFragment = parse_url($url, PHP_URL_FRAGMENT) ?? parse_url($targetUrl, PHP_URL_FRAGMENT);

            // 1. Direct path/route match (e.g. /bootstrap-demo)
            if ($targetPath !== '' && $currentPath === $targetPath) {
                return true;
            }

            // 2. Program details route match
            if (request()->routeIs('programs.*') || request()->is('programs*')) {
                $itemTitle = strtolower($item->title ?? '');
                $itemUrlLower = strtolower($url);

                if ($itemTitle === 'programs' || $url === '#programs' || $url === url('/#programs')) {
                    if ($itemTitle === 'programs') {
                        return true;
                    }
                }

                $prog = request()->route('program') ?? ($program ?? ($GLOBALS['currentProgram'] ?? null));
                if ($prog instanceof \App\Models\Program) {
                    $catName = strtolower($prog->category->name ?? '');
                    $progTitle = strtolower($prog->title ?? '');

                    if ($catName && (str_contains($itemTitle, $catName) || str_contains($catName, $itemTitle))) {
                        return true;
                    }
                    if ($progTitle && (str_contains($itemTitle, $progTitle) || str_contains($progTitle, $itemTitle))) {
                        return true;
                    }
                }

                return false;
            }

            // 3. Contact route match
            if (request()->routeIs('contact*') || request()->is('contact*')) {
                $itemTitle = strtolower($item->title ?? '');
                $itemUrlLower = strtolower($url);
                if ($itemTitle === 'contact' || str_contains($itemUrlLower, 'contact')) {
                    return true;
                }
            }

            // 4. Impact route match
            if (request()->routeIs('impact*') || request()->is('impact*')) {
                $itemTitle = strtolower($item->title ?? '');
                $itemUrlLower = strtolower($url);
                if ($itemTitle === 'impact' || str_contains($itemUrlLower, 'impact')) {
                    return true;
                }
            }

            // 5. Trainings route match
            if (request()->routeIs('trainings.*') || request()->is('trainings*')) {
                $itemTitle = strtolower($item->title ?? '');
                $itemUrlLower = strtolower($url);
                if (str_contains($itemTitle, 'training') || str_contains($itemUrlLower, 'training')) {
                    return true;
                }
            }

            // 4. Bootstrap demo route match
            if (request()->routeIs('bootstrap.demo') || request()->is('bootstrap-demo*')) {
                $itemTitle = strtolower($item->title ?? '');
                $itemUrlLower = strtolower($url);
                if (str_contains($itemTitle, 'demo') || str_contains($itemUrlLower, 'bootstrap-demo')) {
                    return true;
                }
            }

            // 4. Exact root match
            if ($targetPath === '' && $currentPath === '') {
                if (blank($targetFragment) && ($url === '/' || $url === url('/') || strtolower($item->title ?? '') === 'home')) {
                    return true;
                }
            }

            return false;
        };

        // Helper to check if an item or any of its children are active
        $isItemActive = function ($item) use ($isUrlActive) {
            if (! $item) {
                return false;
            }

            $itemUrl = $item->formatted_url ?? ($item->url ?? '');
            if ($isUrlActive($itemUrl, $item)) {
                return true;
            }

            if (! empty($item->children) && count($item->children) > 0) {
                foreach ($item->children as $child) {
                    $childUrl = $child->formatted_url ?? ($child->url ?? '');
                    if ($isUrlActive($childUrl, $child)) {
                        return true;
                    }
                }
            }

            return false;
        };
    @endphp

    @if ($showTopbar)
        <!-- Top Utility Bar (Visible on mobile and desktop) -->
        <div class="topbar block bg-white dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800/80 text-[12px] sm:text-[13px] py-1.5 px-4 sm:px-6 lg:px-8 transition-colors">
            <div class="max-w-[1440px] mx-auto flex items-center justify-between gap-2 sm:gap-4">
                <!-- Left: Social Media Icons -->
                <div class="flex items-center gap-1 sm:gap-2 text-[#EF7F2E] shrink-0">
                    @if (!empty($siteSettings?->social_links))
                        <div class="flex items-center gap-1.5">
                            @foreach ($siteSettings->social_links as $social)
                                @if ($social['is_active'] ?? true)
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="{{ $social['label'] ?? ucfirst($social['platform'] ?? 'Link') }}"
                                        class="topbar-social-link text-[#EF7F2E] hover:text-[#2AAC59] p-1 rounded transition-colors !no-underline"
                                        aria-label="{{ $social['label'] ?? 'Social Link' }}"
                                    >
                                        @php
                                            $platform = strtolower($social['platform'] ?? '');
                                        @endphp
                                        @if ($platform === 'facebook')
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                        @elseif ($platform === 'instagram')
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                        @elseif ($platform === 'linkedin')
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                        @elseif ($platform === 'youtube')
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        @elseif ($platform === 'twitter')
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                        @elseif ($platform === 'whatsapp')
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                        @else
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right-Aligned Utility Links (Exact match with Figma design: #212529 bold, hover MFF-Green #2AAC59, active) -->
                <div class="flex items-center gap-2.5 sm:gap-6 text-[#212529] dark:text-slate-200 font-bold ml-auto text-[11px] sm:text-[13px] whitespace-nowrap overflow-x-auto no-scrollbar shrink min-w-0">
                    @foreach ($topbarItems as $item)
                        @php
                            $itemActive = $isItemActive($item);
                            $itemHash = $getHash($item->formatted_url ?? ($item->url ?? ''));
                        @endphp
                        <a
                            href="{{ $formatNavUrl($item->formatted_url) }}"
                            target="{{ $item->target ?? '_self' }}"
                            class="topbar-link text-[#212529] dark:text-slate-200 font-bold hover:text-[#2AAC59] dark:hover:text-[#2AAC59] hover:no-underline no-underline transition-colors shrink-0 {{ $itemActive ? 'active !text-[#2AAC59]' : '' }}"
                            :class="{ 'active !text-[#2AAC59]': isNavActive('{{ $itemHash }}', {{ $itemActive ? 'true' : 'false' }}) }"
                            @if ($itemActive) aria-current="page" @endif
                        >
                            {{ $item->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- Main Navigation Header -->
    <header class="border-b border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 sticky top-0 shadow-xs transition-colors z-30 px-2.5 min-[380px]:px-4 sm:px-6 lg:px-8">
        <div class="max-w-[1440px] mx-auto">
            <div x-ref="headerRow" class="flex items-center justify-between h-14 sm:h-20 gap-2 sm:gap-3 xl:gap-4 2xl:gap-6">
                <!-- Brand: Logo & Tagline (Never truncates on desktop) -->
                <a href="{{ url('/') }}" class="flex items-center gap-1.5 min-[380px]:gap-2.5 sm:gap-3 min-w-0 shrink xl:shrink-0 group py-1 hover:no-underline no-underline">
                    <!-- Official Mehnaz Fatima Foundation Circular Seal Logo -->
                    <img
                        src="{{ $siteSettings?->logo_url ?? asset('images/logo.png') }}"
                        alt="{{ $siteSettings?->logo_alt ?? ($siteSettings?->school_name ?? 'Mehnaz Fatima Foundation Logo') }}"
                        class="w-8 h-8 min-[380px]:w-9 min-[380px]:h-9 sm:w-10 sm:h-10 xl:w-10 xl:h-10 2xl:w-11 2xl:h-11 rounded-full object-contain shrink-0 group-hover:scale-105 transition-transform drop-shadow-xs"
                    >
                    <div class="flex flex-col min-w-0">
                        <span class="text-[11.5px] min-[360px]:text-[12.5px] min-[400px]:text-[14px] sm:text-[15px] md:text-[16px] xl:text-[15.5px] 2xl:text-[17px] font-bold text-[#EF7F2E] tracking-tight leading-tight whitespace-nowrap hover:no-underline no-underline transition-colors truncate xl:overflow-visible xl:text-clip max-w-[145px] min-[360px]:max-w-[180px] min-[420px]:max-w-none">
                            {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}
                        </span>
                        <span class="hidden md:block text-[9.5px] sm:text-[10px] text-slate-500 dark:text-slate-400 font-normal leading-tight mt-0.5 whitespace-nowrap tracking-tight hover:no-underline no-underline">
                            {{ $siteSettings?->school_tagline ?? 'Stimulating lives through quality education & inclusive services' }}
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Menu with Interactive Dropdowns & Automatic Priority+ Overflow -->
                @php
                    $desktopNavCount = $mainNavItems->count();
                    $overflowActiveIndices = [];
                    foreach ($mainNavItems->values() as $idx => $itemCheck) {
                        if ($isItemActive($itemCheck)) {
                            $overflowActiveIndices[] = $idx;
                        }
                    }
                @endphp
                <nav
                    x-ref="desktopNav"
                    aria-label="Primary Navigation"
                    class="menubar hidden xl:flex items-center justify-center flex-1 min-w-0 gap-0.5 2xl:gap-1.5 text-[12.5px] 2xl:text-[13.5px] font-medium text-[#212529] dark:text-slate-100"
                >
                    @foreach ($mainNavItems->values() as $navIndex => $navItem)
                        @php
                            $hasSub = is_callable([$navItem, 'hasChildren'])
                                ? $navItem->hasChildren()
                                : (!empty($navItem->children) && count($navItem->children) > 0);
                            $dropdownKey = 'item-' . ($navItem->id ?? \Illuminate\Support\Str::slug($navItem->title));
                            $parentActive = $isItemActive($navItem);
                            $parentHash = $getHash($navItem->formatted_url ?? ($navItem->url ?? ''));
                            $alignRight = $desktopNavCount > 4 && $navIndex >= (int) ceil($desktopNavCount / 2);
                        @endphp

                        @if ($hasSub)
                            <div
                                data-nav-index="{{ $navIndex }}"
                                x-show="navVisibleCount === null || {{ $navIndex }} < navVisibleCount"
                                class="relative py-3 group shrink-0"
                                @mouseenter="openDropdown = '{{ $dropdownKey }}'"
                                @mouseleave="openDropdown = null"
                                @click.outside="openDropdown === '{{ $dropdownKey }}' && (openDropdown = null)"
                            >
                                <button
                                    type="button"
                                    @click="toggleDropdown('{{ $dropdownKey }}')"
                                    class="inline-flex items-center gap-1 whitespace-nowrap shrink-0 px-2 2xl:px-2.5 py-1.5 rounded-lg text-[#212529] dark:text-slate-100 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] hover:bg-orange-50/70 dark:hover:bg-slate-800/70 hover:no-underline no-underline transition-colors focus:outline-none cursor-pointer {{ $parentActive ? 'active !text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800/70' : '' }}"
                                    :class="{
                                        '!text-[#EF7F2E] font-semibold bg-orange-50/70 dark:bg-slate-800/70': openDropdown === '{{ $dropdownKey }}',
                                        'active !text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800/70': isNavActive('{{ $parentHash }}', {{ $parentActive ? 'true' : 'false' }})
                                    }"
                                    @if ($parentActive) aria-current="page" @endif
                                >
                                    <span class="whitespace-nowrap">{{ $navItem->title }}</span>
                                    <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200" :class="{'rotate-180': openDropdown === '{{ $dropdownKey }}'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div
                                    x-show="openDropdown === '{{ $dropdownKey }}'"
                                    x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 translate-y-1"
                                    class="absolute top-full {{ $alignRight ? 'right-0' : 'left-0' }} w-72 bg-white dark:bg-slate-900 rounded-xl shadow-xl border border-slate-200 dark:border-slate-800 py-2.5 z-50 mt-1 before:absolute before:-top-3 before:left-0 before:right-0 before:h-3 before:content-['']"
                                >
                                    @foreach ($navItem->children as $child)
                                        @php
                                            $childActive = $isUrlActive($child->formatted_url ?? ($child->url ?? ''), $child);
                                            $childHash = $getHash($child->formatted_url ?? ($child->url ?? ''));
                                            $childIconPath = \App\Models\MenuItem::iconSvgPath($child->icon ?? null);
                                        @endphp
                                        <a
                                            href="{{ $formatNavUrl($child->formatted_url) }}"
                                            target="{{ $child->target ?? '_self' }}"
                                            @click="closeAll()"
                                            class="group/sub flex items-center gap-2.5 px-3 py-2 text-xs text-[#212529] dark:text-slate-100 hover:bg-orange-50/60 dark:hover:bg-slate-800/80 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] hover:no-underline no-underline transition-colors rounded-lg mx-1.5 {{ $childActive ? 'active bg-orange-50/80 dark:bg-slate-800/80 !text-[#EF7F2E] font-bold' : '' }}"
                                            :class="{ 'active bg-orange-50/80 dark:bg-slate-800/80 !text-[#EF7F2E] font-bold': isNavActive('{{ $childHash }}', {{ $childActive ? 'true' : 'false' }}) }"
                                            @if ($childActive) aria-current="page" @endif
                                        >
                                            <span
                                                class="nav-dropdown-icon flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-orange-50/90 text-[#EF7F2E] dark:bg-slate-800 dark:text-orange-400 group-hover/sub:bg-[#EF7F2E] group-hover/sub:text-white transition-colors {{ $childActive ? '!bg-[#EF7F2E] !text-white' : '' }}"
                                                :class="{ '!bg-[#EF7F2E] !text-white': isNavActive('{{ $childHash }}', {{ $childActive ? 'true' : 'false' }}) }"
                                                aria-hidden="true"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    {!! $childIconPath !!}
                                                </svg>
                                            </span>
                                            <div class="min-w-0 flex-1">
                                                <div
                                                    class="child-title font-semibold text-[#212529] dark:text-white group-hover/sub:text-[#EF7F2E] transition-colors hover:no-underline no-underline {{ $childActive ? '!text-[#EF7F2E]' : '' }}"
                                                    :class="{ '!text-[#EF7F2E]': isNavActive('{{ $childHash }}', {{ $childActive ? 'true' : 'false' }}) }"
                                                >
                                                    {{ $child->title }}
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            @php
                                $itemActive = $isItemActive($navItem);
                                $itemHash = $getHash($navItem->formatted_url ?? ($navItem->url ?? ''));
                            @endphp
                            <a
                                data-nav-index="{{ $navIndex }}"
                                x-show="navVisibleCount === null || {{ $navIndex }} < navVisibleCount"
                                href="{{ $formatNavUrl($navItem->formatted_url) }}"
                                target="{{ $navItem->target ?? '_self' }}"
                                class="inline-flex items-center whitespace-nowrap shrink-0 px-2 2xl:px-2.5 py-1.5 rounded-lg text-[#212529] dark:text-slate-100 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] hover:bg-orange-50/70 dark:hover:bg-slate-800/70 hover:no-underline no-underline transition-colors {{ $itemActive ? 'active !text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800/70' : '' }}"
                                :class="{ 'active !text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800/70': isNavActive('{{ $itemHash }}', {{ $itemActive ? 'true' : 'false' }}) }"
                                @if ($itemActive) aria-current="page" @endif
                            >
                                {{ $navItem->title }}
                            </a>
                        @endif
                    @endforeach

                    <!-- Automatic Priority+ "More" Overflow Dropdown (Only appears if links exceed available desktop width) -->
                    @if ($desktopNavCount > 0)
                        <div
                            x-show="navVisibleCount !== null && navVisibleCount < {{ $desktopNavCount }}"
                            x-cloak
                            class="relative py-3 shrink-0"
                            @mouseenter="openDropdown = '__more__'"
                            @mouseleave="openDropdown = null"
                            @click.outside="openDropdown === '__more__' && (openDropdown = null)"
                        >
                            <button
                                type="button"
                                @click="toggleDropdown('__more__')"
                                class="inline-flex items-center gap-1 whitespace-nowrap shrink-0 px-2.5 py-1.5 rounded-lg text-[#212529] dark:text-slate-100 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] hover:bg-orange-50/70 dark:hover:bg-slate-800/70 transition-colors focus:outline-none cursor-pointer"
                                :class="{
                                    '!text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800/70': openDropdown === '__more__' || @js($overflowActiveIndices).some(idx => idx >= navVisibleCount)
                                }"
                            >
                                <span>More</span>
                                <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200" :class="{'rotate-180': openDropdown === '__more__'}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div
                                x-show="openDropdown === '__more__'"
                                x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute top-full right-0 w-64 bg-white dark:bg-slate-900 rounded-xl shadow-xl border border-slate-200 dark:border-slate-800 py-2 z-50 mt-1 before:absolute before:-top-3 before:left-0 before:right-0 before:h-3 before:content-['']"
                            >
                                @foreach ($mainNavItems->values() as $navIndex => $navItem)
                                    @php
                                        $hasSub = is_callable([$navItem, 'hasChildren'])
                                            ? $navItem->hasChildren()
                                            : (!empty($navItem->children) && count($navItem->children) > 0);
                                        $overflowItemActive = $isItemActive($navItem);
                                    @endphp
                                    <div x-show="navVisibleCount !== null && {{ $navIndex }} >= navVisibleCount">
                                        @if ($hasSub)
                                            <div class="px-3.5 pt-2 pb-1 text-[10.5px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                                                {{ $navItem->title }}
                                            </div>
                                            @foreach ($navItem->children as $child)
                                                @php
                                                    $childActive = $isUrlActive($child->formatted_url ?? ($child->url ?? ''), $child);
                                                @endphp
                                                <a
                                                    href="{{ $formatNavUrl($child->formatted_url) }}"
                                                    target="{{ $child->target ?? '_self' }}"
                                                    @click="closeAll()"
                                                    class="flex items-center gap-2 px-3.5 py-2 text-xs font-medium text-[#212529] dark:text-slate-100 hover:bg-orange-50/70 dark:hover:bg-slate-800/80 hover:text-[#EF7F2E] rounded-lg mx-1.5 transition-colors {{ $childActive ? 'active bg-orange-50/80 dark:bg-slate-800/80 !text-[#EF7F2E] font-bold' : '' }}"
                                                >
                                                    <span>{{ $child->title }}</span>
                                                </a>
                                            @endforeach
                                        @else
                                            <a
                                                href="{{ $formatNavUrl($navItem->formatted_url) }}"
                                                target="{{ $navItem->target ?? '_self' }}"
                                                @click="closeAll()"
                                                class="flex items-center justify-between px-3.5 py-2 text-xs font-semibold text-[#212529] dark:text-slate-100 hover:bg-orange-50/70 dark:hover:bg-slate-800/80 hover:text-[#EF7F2E] rounded-lg mx-1.5 transition-colors {{ $overflowItemActive ? 'active bg-orange-50/80 dark:bg-slate-800/80 !text-[#EF7F2E] font-bold' : '' }}"
                                            >
                                                <span>{{ $navItem->title }}</span>
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </nav>

                <!-- Right Actions: Donate CTA & Mobile Hamburger -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    @if ($mainCtaItem)
                        <!-- CTA Button (Dynamic, matches Figma design) -->
                        <a
                            href="{{ $formatNavUrl($mainCtaItem->formatted_url) }}"
                            target="{{ $mainCtaItem->target ?? '_self' }}"
                            class="inline-flex items-center gap-1 sm:gap-1.5 {{ ($mainCtaItem->button_style === 'orange') ? 'bg-[#EF7F2E] hover:bg-[#D96B1D]' : 'bg-[#16a34a] hover:bg-[#15803d]' }} text-white font-semibold text-[11px] min-[380px]:text-xs xl:text-[13px] 2xl:text-sm px-2.5 min-[380px]:px-3.5 xl:px-4 2xl:px-5 py-1.5 sm:py-2 xl:py-2.5 rounded-lg shadow-xs hover:shadow transition-all whitespace-nowrap shrink-0"
                        >
                            <span>{{ $mainCtaItem->title }}</span>
                            <svg class="hidden min-[360px]:inline-block w-3 h-3 sm:w-3.5 sm:h-3.5 2xl:w-4 2xl:h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </a>
                    @endif

                    <!-- Hamburger Toggle Button for Mobile / Small Devices (xl:hidden) -->
                    <button
                        type="button"
                        id="mobile-menu-toggle"
                        @click="mobileMenuOpen = true"
                        class="xl:hidden w-8 h-8 min-[380px]:w-9 min-[380px]:h-9 sm:w-10 sm:h-10 flex items-center justify-center text-[#212529] dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg focus:outline-none transition-colors border border-slate-200 dark:border-slate-700 shrink-0"
                        aria-label="Open Mobile Menu"
                    >
                        <svg class="w-4 h-4 min-[380px]:w-5 min-[380px]:h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Slide-In Off-Canvas Drawer (Slides in from Left) -->
    <div
        id="mobile-menu-wrapper"
        x-show="mobileMenuOpen"
        x-cloak
        class="fixed inset-0 z-50 xl:hidden"
        role="dialog"
        aria-modal="true"
    >
        <!-- Backdrop Blur Overlay -->
        <div
            id="mobile-backdrop"
            x-show="mobileMenuOpen"
            x-transition:enter="transition-opacity ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="mobileMenuOpen = false"
            class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm"
        ></div>

        <!-- Left-Side Sliding Off-Canvas Menu Panel -->
        <div
            id="mobile-drawer"
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 w-80 max-w-[85vw] bg-white dark:bg-slate-900 shadow-2xl flex flex-col justify-between overflow-y-auto z-50 border-r border-slate-200 dark:border-slate-800"
        >
            <!-- Drawer Header: Brand & Close Button -->
            <div class="p-4 sm:p-5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <img
                        src="{{ $siteSettings?->logo_url ?? asset('images/logo.png') }}"
                        alt="{{ $siteSettings?->logo_alt ?? ($siteSettings?->school_name ?? 'Mehnaz Fatima Foundation Logo') }}"
                        class="w-9 h-9 rounded-full object-contain shrink-0 drop-shadow-xs"
                    >
                    <div class="min-w-0">
                        <div class="font-bold text-[#EF7F2E] text-sm leading-tight truncate">
                            {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}
                        </div>
                        <div class="text-[9.5px] text-slate-500 dark:text-slate-400 truncate">
                            {{ $siteSettings?->school_tagline ?? 'Quality education & inclusive services' }}
                        </div>
                    </div>
                </div>
                <button
                    type="button"
                    id="mobile-menu-close"
                    @click="mobileMenuOpen = false"
                    class="p-1.5 text-slate-500 hover:text-slate-800 dark:hover:text-white rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors shrink-0 ml-2"
                    aria-label="Close menu"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Drawer Nav Links & Accordions -->
            <div class="p-4 sm:p-5 space-y-1.5 flex-grow overflow-y-auto text-sm font-medium">
                @foreach ($mainNavItems as $navItem)
                    @php
                        $hasSub = is_callable([$navItem, 'hasChildren'])
                            ? $navItem->hasChildren()
                            : (!empty($navItem->children) && count($navItem->children) > 0);
                        $mobileKey = 'mob-' . ($navItem->id ?? \Illuminate\Support\Str::slug($navItem->title));
                        $parentActive = $isItemActive($navItem);
                        $parentHash = $getHash($navItem->formatted_url ?? ($navItem->url ?? ''));
                    @endphp

                    @if ($hasSub)
                        <div class="border-b border-slate-100 dark:border-slate-800/80 pb-1">
                            <button
                                type="button"
                                @click="toggleMobileDropdown('{{ $mobileKey }}')"
                                class="w-full flex items-center justify-between py-2.5 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-[#212529] dark:text-slate-200 hover:text-[#EF7F2E] hover:no-underline no-underline transition-colors {{ $parentActive ? 'active !text-[#EF7F2E] font-bold bg-orange-50/50 dark:bg-slate-800' : '' }}"
                                :class="{ 'active !text-[#EF7F2E] font-bold bg-orange-50/50 dark:bg-slate-800': isNavActive('{{ $parentHash }}', {{ $parentActive ? 'true' : 'false' }}) }"
                                @if ($parentActive) aria-current="page" @endif
                            >
                                <span class="font-semibold">{{ $navItem->title }}</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180 text-[#EF7F2E]': mobileDropdown === '{{ $mobileKey }}' || isNavActive('{{ $parentHash }}', {{ $parentActive ? 'true' : 'false' }})}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="mobileDropdown === '{{ $mobileKey }}' || isNavActive('{{ $parentHash }}', {{ $parentActive ? 'true' : 'false' }})" x-cloak class="flex flex-col gap-y-0.5 ml-2 pl-1 py-1 my-1">
                                @foreach ($navItem->children as $child)
                                    @php
                                        $childActive = $isUrlActive($child->formatted_url ?? ($child->url ?? ''), $child);
                                        $childHash = $getHash($child->formatted_url ?? ($child->url ?? ''));
                                        $childIconPath = \App\Models\MenuItem::iconSvgPath($child->icon ?? null);
                                    @endphp
                                    <a
                                        href="{{ $formatNavUrl($child->formatted_url) }}"
                                        target="{{ $child->target ?? '_self' }}"
                                        @click="mobileMenuOpen = false"
                                        class="group relative flex items-center gap-x-2.5 rounded-lg py-1.5 px-2 text-xs font-medium text-[#212529] dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-[#EF7F2E] dark:hover:text-[#EF7F2E] hover:no-underline no-underline transition duration-75 {{ $childActive ? 'active !text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800' : '' }}"
                                        :class="{ 'active !text-[#EF7F2E] font-bold bg-orange-50/70 dark:bg-slate-800': isNavActive('{{ $childHash }}', {{ $childActive ? 'true' : 'false' }}) }"
                                        @if ($childActive) aria-current="page" @endif
                                    >
                                        <span
                                            class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-orange-50/90 text-[#EF7F2E] dark:bg-slate-800 dark:text-orange-400 group-hover:bg-[#EF7F2E] group-hover:text-white transition-colors {{ $childActive ? '!bg-[#EF7F2E] !text-white' : '' }}"
                                            :class="{ '!bg-[#EF7F2E] !text-white': isNavActive('{{ $childHash }}', {{ $childActive ? 'true' : 'false' }}) }"
                                            aria-hidden="true"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                {!! $childIconPath !!}
                                            </svg>
                                        </span>
                                        <div class="flex flex-col min-w-0">
                                            <span
                                                class="child-title truncate font-semibold text-[#212529] dark:text-white group-hover:text-[#EF7F2E] hover:no-underline no-underline {{ $childActive ? '!text-[#EF7F2E]' : '' }}"
                                                :class="{ '!text-[#EF7F2E]': isNavActive('{{ $childHash }}', {{ $childActive ? 'true' : 'false' }}) }"
                                            >
                                                {{ $child->title }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        @php
                            $itemActive = $isItemActive($navItem);
                            $itemHash = $getHash($navItem->formatted_url ?? ($navItem->url ?? ''));
                        @endphp
                        <a
                            href="{{ $formatNavUrl($navItem->formatted_url) }}"
                            target="{{ $navItem->target ?? '_self' }}"
                            @click="mobileMenuOpen = false"
                            class="block py-2.5 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 text-[#212529] dark:text-slate-200 hover:text-[#EF7F2E] hover:no-underline no-underline font-semibold {{ $itemActive ? 'active !text-[#EF7F2E] font-bold bg-orange-50/50 dark:bg-slate-800' : '' }}"
                            :class="{ 'active !text-[#EF7F2E] font-bold bg-orange-50/50 dark:bg-slate-800': isNavActive('{{ $itemHash }}', {{ $itemActive ? 'true' : 'false' }}) }"
                            @if ($itemActive) aria-current="page" @endif
                        >
                            {{ $navItem->title }}
                        </a>
                    @endif
                @endforeach

                @if ($topbarItems->isNotEmpty())
                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-1">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 pb-1">Quick Links</div>
                        @foreach ($topbarItems as $item)
                            @php
                                $itemActive = $isItemActive($item);
                                $itemHash = $getHash($item->formatted_url ?? ($item->url ?? ''));
                            @endphp
                            <a
                                href="{{ $formatNavUrl($item->formatted_url) }}"
                                target="{{ $item->target ?? '_self' }}"
                                @click="mobileMenuOpen = false"
                                class="topbar-link block py-1.5 px-3 text-xs text-[#212529] dark:text-slate-200 font-bold hover:text-[#2AAC59] hover:no-underline no-underline transition-colors {{ $itemActive ? 'active !text-[#2AAC59]' : '' }}"
                                :class="{ 'active !text-[#2AAC59]': isNavActive('{{ $itemHash }}', {{ $itemActive ? 'true' : 'false' }}) }"
                                @if ($itemActive) aria-current="page" @endif
                            >
                                {{ $item->title }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @if (!empty($siteSettings?->social_links))
                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 pb-0.5">Connect With Us</div>
                        <div class="flex items-center gap-2 px-3 text-[#EF7F2E]">
                            @foreach ($siteSettings->social_links as $social)
                                @if ($social['is_active'] ?? true)
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="{{ $social['label'] ?? ucfirst($social['platform'] ?? 'Link') }}"
                                        class="mobile-drawer-social-link text-[#EF7F2E] hover:text-[#2AAC59] p-2 rounded-lg bg-orange-50/50 dark:bg-slate-800/60 transition-colors !no-underline flex items-center justify-center"
                                        aria-label="{{ $social['label'] ?? 'Social Link' }}"
                                    >
                                        @php
                                            $platform = strtolower($social['platform'] ?? '');
                                        @endphp
                                        @if ($platform === 'facebook')
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                        @elseif ($platform === 'instagram')
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441 1.44-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                        @elseif ($platform === 'linkedin')
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                        @elseif ($platform === 'youtube')
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                                        @elseif ($platform === 'twitter')
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                                        @elseif ($platform === 'whatsapp')
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @if ($mainCtaItem)
                <!-- Drawer Bottom Action: Donate Button -->
                <div class="p-4 sm:p-5 border-t border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/50 space-y-3 shrink-0">
                    <a
                        href="{{ $formatNavUrl($mainCtaItem->formatted_url) }}"
                        target="{{ $mainCtaItem->target ?? '_self' }}"
                        @click="mobileMenuOpen = false"
                        class="w-full flex items-center justify-center gap-2 {{ ($mainCtaItem->button_style === 'orange') ? 'bg-[#EF7F2E] hover:bg-[#D96B1D]' : 'bg-[#16a34a] hover:bg-[#15803d]' }} text-white font-bold text-sm py-3 px-4 rounded-xl shadow-md text-center transition"
                    >
                        <span>{{ $mainCtaItem->title }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
