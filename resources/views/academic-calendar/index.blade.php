@php
    $siteSettings = $siteSettings ?? rescue(fn () => \App\Models\SiteSetting::current(), null, false);
    $heroBgImage = $siteSettings?->about_hero_bg_image_url ?? asset('images/about/about-hero-bg.png');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth bg-white dark:bg-slate-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Academic Calendar 2026–2027 — {{ $siteSettings?->school_name ?? 'Mehnaz Fatima Foundation' }}</title>
    <meta name="description" content="View the official academic calendar of Mehnaz Fatima Foundation, including term dates, examinations, public holidays, sports galas, and school events.">

    <!-- Fonts & Favicon -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ $siteSettings?->favicon_url ?? asset('images/logo.png') }}">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            header, footer, .no-print, .calendar-controls { display: none !important; }
            body { background: white !important; color: black !important; }
            .print-section { display: block !important; width: 100% !important; }
        }
    </style>
</head>
<body class="min-h-full flex flex-col font-sans bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-[#EF7F2E] selection:text-white"
    x-data="academicCalendar({
        events: {{ Js::from($eventsPayload) }},
        initialYear: 2026,
        initialMonth: 9 // 0-indexed: 9 = October
    })"
    @keydown.escape.window="closeModal()"
>
    <!-- Header -->
    @include('partials.header')

    <!-- Main Content Area -->
    <main class="flex-1">
        <!-- ================= SECTION 1: HERO & BREADCRUMB BANNER ================= -->
        <section class="relative bg-slate-900 text-white overflow-hidden py-5 sm:py-6 lg:py-7 border-b border-slate-800 no-print">
            <img
                src="{{ $heroBgImage }}"
                alt="Academic Calendar Banner"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/70 via-slate-900/45 to-slate-950/20 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#ffffff0a_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none opacity-20"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <!-- Breadcrumb Text Box with Soft Black/Gray Gradient Background -->
                    <div class="max-w-2xl bg-gradient-to-r from-black/80 via-slate-900/50 to-transparent rounded-xl px-4 sm:px-5 py-3 sm:py-4 space-y-2 text-left">
                        <!-- Breadcrumb Navigation & Session Badge (Inline) -->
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
                                <span class="text-[#EF7F2E] font-semibold drop-shadow-xs">Academic Calendar</span>
                            </nav>

                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[11px] font-bold uppercase tracking-wider bg-[#EF7F2E]/20 text-[#EF7F2E] border border-[#EF7F2E]/30 drop-shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#EF7F2E]"></span>
                                <span>Session 2026–2027</span>
                            </span>
                        </div>

                        <h1 class="text-lg sm:text-xl lg:text-2xl font-extrabold text-white tracking-tight leading-snug drop-shadow-sm">
                            Academic Calendar &amp; Important Dates
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed font-normal drop-shadow-xs max-w-xl">
                            Key term schedules, assessment windows, school holidays, sports events, and parent-teacher consultations across Gilgit-Baltistan.
                        </p>
                    </div>

                    <!-- Quick Action Buttons -->
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <button
                            type="button"
                            @click="window.print()"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white/10 hover:bg-white/20 text-white backdrop-blur-md border border-white/20 transition cursor-pointer"
                            title="Print this calendar"
                        >
                            <svg class="w-3.5 h-3.5 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            <span>Print Calendar</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SECTION 2: CALENDAR APPLICATION (THEME BG) ================= -->
        <section class="py-8 sm:py-12 bg-slate-50 dark:bg-slate-950 transition-colors border-b border-slate-200/80 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                <!-- CONTROLS & FILTER BAR -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/90 dark:border-slate-800 shadow-2xs space-y-4 no-print">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <!-- View Selector Tabs -->
                        <div class="inline-flex p-1 rounded-xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/60 self-start">
                            <button
                                type="button"
                                @click="activeView = 'calendar'"
                                :class="activeView === 'calendar' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                            >
                                <svg class="w-4 h-4 text-[#EF7F2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Monthly Grid</span>
                            </button>

                            <button
                                type="button"
                                @click="activeView = 'list'"
                                :class="activeView === 'list' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                            >
                                <svg class="w-4 h-4 text-[#2AAC59]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                </svg>
                                <span>Full Schedule</span>
                            </button>

                            <button
                                type="button"
                                @click="activeView = 'terms'"
                                :class="activeView === 'terms' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                            >
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Terms Overview</span>
                            </button>
                        </div>

                        <!-- Search & Quick Navigation -->
                        <div class="flex flex-wrap items-center gap-2.5">
                            <!-- Search Bar -->
                            <div class="relative w-full sm:w-64">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </span>
                                <input
                                    type="text"
                                    x-model="searchQuery"
                                    placeholder="Search events, exams..."
                                    class="w-full pl-9 pr-3 py-1.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#EF7F2E]"
                                >
                            </div>

                            <!-- Marked Milestones Filter Toggle -->
                            <button
                                type="button"
                                @click="filterOnlyHighlighted = !filterOnlyHighlighted"
                                :class="filterOnlyHighlighted ? 'bg-amber-100 text-amber-900 border-amber-300 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-700 font-bold' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs border transition cursor-pointer"
                                title="Show only marked milestones"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-500 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                </svg>
                                <span>Marked Only</span>
                            </button>
                        </div>
                    </div>

                    <!-- Category Pills Horizontal Scroll -->
                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-thin">
                        <button
                            type="button"
                            @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700'"
                            class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap transition cursor-pointer"
                        >
                            All Events ({{ $allEvents->count() }})
                        </button>

                        @foreach ($categories as $catKey => $catLabel)
                            @php
                                $count = $categoryCounts->get($catKey, 0);
                            @endphp
                            <button
                                type="button"
                                @click="selectedCategory = '{{ $catKey }}'"
                                :class="selectedCategory === '{{ $catKey }}' ? 'bg-[#EF7F2E] text-white shadow-xs' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700'"
                                class="px-3 py-1 rounded-full text-xs font-medium whitespace-nowrap transition cursor-pointer"
                            >
                                {{ $catLabel }} ({{ $count }})
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- VIEW 1: MONTHLY CALENDAR GRID -->
                <div x-show="activeView === 'calendar'" x-transition:enter="transition ease-out duration-200">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                        <!-- Left: Main Calendar Grid (8 cols) -->
                        <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-2xs overflow-hidden">
                            <!-- Calendar Month Bar -->
                            <div class="p-4 sm:p-5 flex items-center justify-between border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white tracking-tight" x-text="monthYearTitle"></h2>
                                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium hidden sm:inline" x-text="academicTermLabel"></span>
                                </div>

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="prevMonth()"
                                        class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition cursor-pointer"
                                        aria-label="Previous Month"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        @click="jumpToToday()"
                                        class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 transition cursor-pointer"
                                    >
                                        Today
                                    </button>

                                    <button
                                        type="button"
                                        @click="nextMonth()"
                                        class="w-8 h-8 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition cursor-pointer"
                                        aria-label="Next Month"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Calendar Table Days Header (Sun - Sat) -->
                            <div class="grid grid-cols-7 border-b border-slate-200/80 dark:border-slate-800 bg-slate-100/60 dark:bg-slate-800/40 text-center text-xs font-bold text-slate-600 dark:text-slate-400 py-2.5">
                                <div>Sun</div>
                                <div>Mon</div>
                                <div>Tue</div>
                                <div>Wed</div>
                                <div>Thu</div>
                                <div>Fri</div>
                                <div>Sat</div>
                            </div>

                            <!-- 7-Column Grid Matrix -->
                            <div class="grid grid-cols-7 divide-x divide-y divide-slate-100 dark:divide-slate-800/60 bg-white dark:bg-slate-900">
                                <template x-for="(cell, index) in calendarCells" :key="index">
                                    <div
                                        class="min-h-[85px] sm:min-h-[105px] p-1.5 sm:p-2 flex flex-col justify-between transition-colors relative cursor-pointer group"
                                        :class="{
                                            'bg-slate-50/40 dark:bg-slate-950/20 text-slate-400 dark:text-slate-600': !cell.currentMonth,
                                            'bg-orange-50/40 dark:bg-orange-950/20 ring-2 ring-inset ring-[#EF7F2E]': isSelectedDay(cell.dateStr),
                                            'hover:bg-slate-50 dark:hover:bg-slate-800/50': cell.currentMonth && !isSelectedDay(cell.dateStr)
                                        }"
                                        @click="selectDay(cell.dateStr)"
                                    >
                                        <!-- Day Number Top Row -->
                                        <div class="flex items-center justify-between">
                                            <span
                                                class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold"
                                                :class="{
                                                    'bg-[#EF7F2E] text-white font-bold shadow-xs': isToday(cell.dateStr),
                                                    'text-slate-800 dark:text-slate-200': cell.currentMonth && !isToday(cell.dateStr),
                                                    'text-slate-400': !cell.currentMonth
                                                }"
                                                x-text="cell.day"
                                            ></span>

                                            <!-- Marked / Star Indicator if any milestone on this date -->
                                            <template x-if="cell.hasMilestone">
                                                <span class="inline-flex text-amber-500 text-xs" title="Marked Milestone Event">
                                                    ★
                                                </span>
                                            </template>
                                        </div>

                                        <!-- Day Events Container -->
                                        <div class="space-y-1 mt-1 flex-1 overflow-hidden">
                                            <template x-for="event in cell.events.slice(0, 2)" :key="event.id">
                                                <div
                                                    @click.stop="openModal(event)"
                                                    class="px-1.5 py-0.5 rounded-md text-[11px] font-medium truncate flex items-center gap-1 transition shadow-2xs hover:opacity-90"
                                                    :style="'background-color: ' + event.color + '22; color: ' + event.color + '; border-left: 2.5px solid ' + event.color"
                                                    :title="event.title + ' (' + event.category_label + ')'"
                                                >
                                                    <span class="truncate" x-text="event.title"></span>
                                                </div>
                                            </template>

                                            <!-- Overflow Count -->
                                            <template x-if="cell.events.length > 2">
                                                <div class="text-[10px] text-slate-500 dark:text-slate-400 font-semibold pl-1">
                                                    +<span x-text="cell.events.length - 2"></span> more
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Right: Day Inspector & Upcoming Sidebar (4 cols) -->
                        <div class="lg:col-span-4 space-y-5">
                            <!-- Selected Day Panel -->
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/90 dark:border-slate-800 shadow-2xs space-y-3.5">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <div>
                                        <div class="text-xs font-bold uppercase tracking-wider text-[#EF7F2E]">Selected Date</div>
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white" x-text="formattedSelectedDate"></h3>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                        <span x-text="selectedDayEvents.length"></span> Event(s)
                                    </span>
                                </div>

                                <div class="space-y-2.5 max-h-[360px] overflow-y-auto pr-1">
                                    <template x-if="selectedDayEvents.length === 0">
                                        <div class="text-center py-8 text-xs text-slate-500 dark:text-slate-400">
                                            <svg class="w-8 h-8 mx-auto mb-2 text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            No events scheduled for this day.
                                        </div>
                                    </template>

                                    <template x-for="event in selectedDayEvents" :key="event.id">
                                        <div
                                            @click="openModal(event)"
                                            class="p-3 rounded-xl border border-slate-200/80 dark:border-slate-700/80 hover:border-[#EF7F2E] dark:hover:border-[#EF7F2E] transition-all cursor-pointer bg-slate-50/60 dark:bg-slate-800/40 space-y-1.5"
                                        >
                                            <div class="flex items-center justify-between gap-2">
                                                <span
                                                    class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white"
                                                    :style="'background-color: ' + event.color"
                                                    x-text="event.badge_label"
                                                ></span>

                                                <template x-if="event.is_highlighted">
                                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-amber-600 dark:text-amber-400">
                                                        <span>★ Milestone</span>
                                                    </span>
                                                </template>
                                            </div>

                                            <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug line-clamp-2" x-text="event.title"></h4>

                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-2">
                                                <span x-text="event.formatted_timing || 'All Day'"></span>
                                                <template x-if="event.location">
                                                    <span>• <span x-text="event.location"></span></span>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Calendar Legend / Color Coding Guide -->
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 sm:p-5 border border-slate-200/90 dark:border-slate-800 shadow-2xs space-y-3">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white">
                                    Calendar Markings &amp; Legend
                                </h3>
                                <div class="grid grid-cols-2 gap-2 text-xs text-slate-600 dark:text-slate-400">
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-[#2AAC59]"></span>
                                        <span>Public Holiday</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-[#E11D48]"></span>
                                        <span>Examinations</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-[#EF7F2E]"></span>
                                        <span>Academic Term</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-[#2563EB]"></span>
                                        <span>Sports &amp; Gala</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-[#9333EA]"></span>
                                        <span>Celebrations</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="w-3 h-3 rounded-full bg-[#D97706]"></span>
                                        <span>Admissions</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- VIEW 2: FULL SCHEDULE LIST -->
                <div x-show="activeView === 'list'" x-transition:enter="transition ease-out duration-200" class="space-y-6">
                    <template x-if="filteredEvents.length === 0">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl p-12 text-center border border-slate-200/90 dark:border-slate-800 text-slate-500">
                            No calendar events matched your search or category filter.
                        </div>
                    </template>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        <template x-for="event in filteredEvents" :key="event.id">
                            <article
                                @click="openModal(event)"
                                class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200/90 dark:border-slate-800 p-4 shadow-2xs hover:shadow-md hover:border-[#EF7F2E] dark:hover:border-slate-700 transition flex flex-col justify-between cursor-pointer space-y-3"
                            >
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider text-white"
                                            :style="'background-color: ' + event.color"
                                            x-text="event.badge_label"
                                        ></span>

                                        <template x-if="event.is_highlighted">
                                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-600 dark:text-amber-400">
                                                ★ Milestone
                                            </span>
                                        </template>
                                    </div>

                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-snug line-clamp-2" x-text="event.title"></h3>

                                    <div class="text-xs text-slate-600 dark:text-slate-300 font-medium flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span x-text="event.formatted_date_range"></span>
                                    </div>

                                    <template x-if="event.description">
                                        <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed pt-1" x-text="event.description"></p>
                                    </template>
                                </div>

                                <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                                    <span class="text-slate-400 truncate max-w-[150px]" x-text="event.location || event.target_audience || 'All Campuses'"></span>
                                    <span class="text-[#EF7F2E] font-semibold flex items-center gap-1">
                                        Details &rarr;
                                    </span>
                                </div>
                            </article>
                        </template>
                    </div>
                </div>

                <!-- VIEW 3: ACADEMIC TERMS OVERVIEW -->
                <div x-show="activeView === 'terms'" x-transition:enter="transition ease-out duration-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($termOverview as $term)
                            <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/90 dark:border-slate-800 shadow-2xs space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider text-white" style="background-color: {{ $term['color'] }}">
                                        {{ $term['badge'] }}
                                    </span>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $term['term'] }}</h3>
                                <div class="text-xs font-semibold text-[#EF7F2E]">{{ $term['dates'] }}</div>
                                <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{{ $term['description'] }}</p>
                                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-1.5">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Key Focus Areas:</div>
                                    @foreach ($term['focal_points'] as $focal)
                                        <div class="text-xs text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                                            <span class="w-1 h-1 rounded-full bg-[#EF7F2E]"></span>
                                            <span>{{ $focal }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= SECTION 3: ACADEMIC POLICIES & NOTICES ================= -->
        <section class="py-10 sm:py-14 bg-white dark:bg-slate-950 transition-colors border-t border-slate-200/70 dark:border-slate-800">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <!-- Section Header -->
                <div class="text-center max-w-2xl mx-auto space-y-1.5">
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                        Academic Policies &amp; Important Instructions
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl mx-auto">
                        Please review the essential guidelines for attendance, assessment policies, and holiday schedules.
                    </p>
                </div>

                <!-- 3 Feature Columns -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <!-- Policy 1 -->
                    <div class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                        <div class="w-9 h-9 rounded-xl bg-orange-100 dark:bg-orange-950/60 text-[#EF7F2E] flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Attendance Requirement</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                            A minimum of 80% regular attendance is required for students in both regular and inclusive streams to sit for end-of-term examinations.
                        </p>
                    </div>

                    <!-- Policy 2 -->
                    <div class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-[#2AAC59] flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Examination Accommodations</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                            Students with individualized education plans (IEPs) are provided assistive technology, readers, scribes, and extended time during assessments.
                        </p>
                    </div>

                    <!-- Policy 3 -->
                    <div class="bg-slate-50 dark:bg-slate-900 rounded-2xl p-5 border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                        <div class="w-9 h-9 rounded-xl bg-blue-100 dark:bg-blue-950/60 text-blue-600 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">Moon Sighting &amp; Holidays</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">
                            Religious and lunar holidays (Eid, Ashura) are subject to official government notifications and central moon-sighting committee announcements.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= EVENT DETAILS MODAL (ALPINE.JS) ================= -->
    <div
        x-show="modalOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:py-12 flex items-center justify-center no-print"
        role="dialog"
        aria-modal="true"
        style="display: none;"
    >
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm" @click="closeModal()"></div>

        <div
            x-show="modalOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
            class="relative w-full max-w-lg bg-white dark:bg-slate-900 rounded-3xl shadow-2xl border border-slate-200/90 dark:border-slate-800 overflow-hidden z-10 p-6 sm:p-7 space-y-4 text-left"
            @click.stop
        >
            <button
                type="button"
                @click="closeModal()"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-500 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white flex items-center justify-center transition cursor-pointer"
                aria-label="Close"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <template x-if="activeEvent">
                <div class="space-y-4">
                    <div class="flex items-center gap-2">
                        <span
                            class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider text-white"
                            :style="'background-color: ' + activeEvent.color"
                            x-text="activeEvent.badge_label"
                        ></span>
                        <template x-if="activeEvent.is_highlighted">
                            <span class="text-xs font-semibold text-amber-600 dark:text-amber-400">★ Marked Milestone</span>
                        </template>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 dark:text-white tracking-tight leading-snug" x-text="activeEvent.title"></h3>

                    <div class="bg-slate-50 dark:bg-slate-800/60 rounded-xl p-3.5 space-y-2 text-xs">
                        <div class="flex items-center gap-2 text-slate-700 dark:text-slate-200">
                            <svg class="w-4 h-4 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="font-semibold" x-text="activeEvent.formatted_date_range"></span>
                        </div>

                        <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                            <svg class="w-4 h-4 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span x-text="activeEvent.formatted_timing || 'All Day'"></span>
                        </div>

                        <template x-if="activeEvent.location">
                            <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                                <svg class="w-4 h-4 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span x-text="activeEvent.location"></span>
                            </div>
                        </template>

                        <template x-if="activeEvent.target_audience">
                            <div class="flex items-center gap-2 text-slate-600 dark:text-slate-400">
                                <svg class="w-4 h-4 text-[#EF7F2E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span>Audience: <strong class="text-slate-800 dark:text-slate-200" x-text="activeEvent.target_audience"></strong></span>
                            </div>
                        </template>
                    </div>

                    <div class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed" x-text="activeEvent.description || 'No additional notes provided for this calendar event.'"></div>

                    <!-- Download Attachment button -->
                    <template x-if="activeEvent.has_attachment && activeEvent.attachment_url">
                        <div class="pt-2">
                            <a
                                :href="activeEvent.attachment_url"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-[#2AAC59] hover:bg-[#187A3C] text-white transition !no-underline shadow-xs"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>Download Circular / Date Sheet</span>
                            </a>
                        </div>
                    </template>
                </div>
            </template>
        </div>
    </div>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Alpine.js Calendar Component Script -->
    <script>
        function academicCalendar(config) {
            return {
                events: config.events || [],
                year: config.initialYear || 2026,
                month: config.initialMonth || 9, // 0 = Jan, 9 = Oct
                activeView: 'calendar', // 'calendar' | 'list' | 'terms'
                selectedCategory: 'all',
                searchQuery: '',
                filterOnlyHighlighted: false,
                selectedDate: '2026-10-19',
                modalOpen: false,
                activeEvent: null,

                monthNames: [
                    'January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'
                ],

                get monthYearTitle() {
                    return this.monthNames[this.month] + ' ' + this.year;
                },

                get academicTermLabel() {
                    if (this.month >= 7 && this.month <= 11) {
                        return '• Fall Term';
                    }
                    if (this.month >= 0 && this.month <= 5) {
                        return '• Spring Term';
                    }
                    return '• Summer Break';
                },

                get formattedSelectedDate() {
                    if (!this.selectedDate) return 'Select a date';
                    const parts = this.selectedDate.split('-');
                    if (parts.length !== 3) return this.selectedDate;
                    const d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
                    return d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
                },

                get filteredEvents() {
                    return this.events.filter(e => {
                        // Category filter
                        if (this.selectedCategory !== 'all' && e.category !== this.selectedCategory) {
                            return false;
                        }
                        // Highlighted filter
                        if (this.filterOnlyHighlighted && !e.is_highlighted) {
                            return false;
                        }
                        // Search filter
                        if (this.searchQuery.trim() !== '') {
                            const q = this.searchQuery.toLowerCase();
                            const matchTitle = e.title && e.title.toLowerCase().includes(q);
                            const matchDesc = e.description && e.description.toLowerCase().includes(q);
                            const matchLoc = e.location && e.location.toLowerCase().includes(q);
                            if (!matchTitle && !matchDesc && !matchLoc) {
                                return false;
                            }
                        }
                        return true;
                    });
                },

                get calendarCells() {
                    const firstDayIndex = new Date(this.year, this.month, 1).getDay(); // 0 = Sun
                    const daysInCurrentMonth = new Date(this.year, this.month + 1, 0).getDate();
                    const daysInPrevMonth = new Date(this.year, this.month, 0).getDate();

                    const cells = [];

                    // Previous month padded days
                    for (let i = firstDayIndex - 1; i >= 0; i--) {
                        const dayNum = daysInPrevMonth - i;
                        const prevMonthDate = new Date(this.year, this.month - 1, dayNum);
                        const dateStr = this.formatDateString(prevMonthDate);
                        cells.push({
                            day: dayNum,
                            currentMonth: false,
                            dateStr: dateStr,
                            events: this.getEventsForDateString(dateStr),
                            hasMilestone: this.hasMilestoneOnDate(dateStr)
                        });
                    }

                    // Current month days
                    for (let day = 1; day <= daysInCurrentMonth; day++) {
                        const currentDate = new Date(this.year, this.month, day);
                        const dateStr = this.formatDateString(currentDate);
                        cells.push({
                            day: day,
                            currentMonth: true,
                            dateStr: dateStr,
                            events: this.getEventsForDateString(dateStr),
                            hasMilestone: this.hasMilestoneOnDate(dateStr)
                        });
                    }

                    // Next month trailing days to complete 35 or 42 grid cells
                    const remaining = (7 - (cells.length % 7)) % 7;
                    for (let day = 1; day <= remaining; day++) {
                        const nextMonthDate = new Date(this.year, this.month + 1, day);
                        const dateStr = this.formatDateString(nextMonthDate);
                        cells.push({
                            day: day,
                            currentMonth: false,
                            dateStr: dateStr,
                            events: this.getEventsForDateString(dateStr),
                            hasMilestone: this.hasMilestoneOnDate(dateStr)
                        });
                    }

                    return cells;
                },

                get selectedDayEvents() {
                    if (!this.selectedDate) return [];
                    return this.getEventsForDateString(this.selectedDate);
                },

                formatDateString(d) {
                    const y = d.getFullYear();
                    const m = String(d.getMonth() + 1).padStart(2, '0');
                    const day = String(d.getDate()).padStart(2, '0');
                    return `${y}-${m}-${day}`;
                },

                getEventsForDateString(dateStr) {
                    return this.filteredEvents.filter(e => {
                        if (!e.end_date) {
                            return e.start_date === dateStr;
                        }
                        return dateStr >= e.start_date && dateStr <= e.end_date;
                    });
                },

                hasMilestoneOnDate(dateStr) {
                    return this.getEventsForDateString(dateStr).some(e => e.is_highlighted);
                },

                isToday(dateStr) {
                    const todayStr = this.formatDateString(new Date());
                    return dateStr === todayStr;
                },

                isSelectedDay(dateStr) {
                    return this.selectedDate === dateStr;
                },

                selectDay(dateStr) {
                    this.selectedDate = dateStr;
                },

                prevMonth() {
                    if (this.month === 0) {
                        this.month = 11;
                        this.year--;
                    } else {
                        this.month--;
                    }
                },

                nextMonth() {
                    if (this.month === 11) {
                        this.month = 0;
                        this.year++;
                    } else {
                        this.month++;
                    }
                },

                jumpToToday() {
                    const now = new Date();
                    this.year = now.getFullYear();
                    this.month = now.getMonth();
                    this.selectedDate = this.formatDateString(now);
                },

                openModal(event) {
                    this.activeEvent = event;
                    this.modalOpen = true;
                    document.body.classList.add('overflow-hidden');
                },

                closeModal() {
                    this.modalOpen = false;
                    document.body.classList.remove('overflow-hidden');
                    setTimeout(() => { this.activeEvent = null; }, 250);
                }
            };
        }
    </script>
</body>
</html>
