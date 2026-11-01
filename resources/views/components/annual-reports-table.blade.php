@props([
    'title' => 'Annual Reports / Governance',
    'subtitle' => 'Promoting transparency and accountability through our annual reports and governance framework.',
    'reports' => null,
])

@php
    $reports = $reports ?? rescue(
        fn () => \App\Models\AnnualReport::query()->active()->ordered()->get(),
        collect(),
        false
    );
@endphp

@if ($reports && $reports->isNotEmpty())
    <section {{ $attributes->merge(['class' => 'py-12 sm:py-16 lg:py-20 bg-slate-50 dark:bg-slate-950']) }}>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-8 sm:mb-10 space-y-1.5">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white tracking-tight">
                    {{ $title }}
                </h2>
                @if ($subtitle)
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 max-w-2xl mx-auto leading-relaxed">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            <!-- Table Container -->
            <div class="w-full overflow-hidden shadow-xs border border-amber-400/30 rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <!-- Table Header (Gold/Amber Bar matching design) -->
                        <thead>
                            <tr class="bg-[#F5A823] text-slate-900">
                                <th scope="col" class="py-3 px-4 sm:px-6 text-xs sm:text-sm font-bold tracking-normal w-24 sm:w-32">
                                    Year
                                </th>
                                <th scope="col" class="py-3 px-4 sm:px-6 text-xs sm:text-sm font-bold tracking-normal">
                                    Report card
                                </th>
                                <th scope="col" class="py-3 px-4 sm:px-6 text-xs sm:text-sm font-bold tracking-normal text-right sm:text-center w-28 sm:w-36">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <!-- Table Body with warm alternating zebra stripes -->
                        <tbody class="divide-y divide-slate-200/50 dark:divide-slate-800">
                            @foreach ($reports as $report)
                                <tr class="{{ $loop->odd ? 'bg-[#EAE6DF] dark:bg-slate-900' : 'bg-[#F6F4F0] dark:bg-slate-900/50' }} transition-colors hover:bg-amber-100/40 dark:hover:bg-slate-800/60">
                                    <!-- Year -->
                                    <td class="py-3.5 px-4 sm:px-6 text-sm font-semibold text-slate-900 dark:text-white align-middle whitespace-nowrap">
                                        {{ $report->year }}
                                    </td>

                                    <!-- Report Card / Title -->
                                    <td class="py-3.5 px-4 sm:px-6 text-sm text-slate-800 dark:text-slate-200 align-middle">
                                        <div class="font-medium text-slate-900 dark:text-white">
                                            {{ $report->title }}
                                        </div>
                                        @if ($report->description)
                                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-2">
                                                {{ $report->description }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Actions (Download & View) -->
                                    <td class="py-4 px-4 sm:px-6 align-middle text-right sm:text-center whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end sm:justify-center gap-3 sm:gap-4">
                                            <!-- Download Action -->
                                            @if ($report->has_file)
                                                <a
                                                    href="{{ $report->download_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="Download Report"
                                                    aria-label="Download {{ $report->year }} Report"
                                                    class="inline-flex items-center justify-center text-slate-800 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#F5A823] transition-colors p-1 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E] rounded-xs"
                                                >
                                                    <svg class="w-5 h-5 shrink-0 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                    </svg>
                                                </a>
                                            @else
                                                <span
                                                    title="Document coming soon"
                                                    aria-label="Document coming soon"
                                                    class="inline-flex items-center justify-center text-slate-400 dark:text-slate-600 cursor-not-allowed p-1"
                                                >
                                                    <svg class="w-5 h-5 shrink-0 stroke-[1.8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                    </svg>
                                                </span>
                                            @endif

                                            <!-- View / Preview Action -->
                                            @if ($report->has_file)
                                                <a
                                                    href="{{ $report->view_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    title="View Report Online"
                                                    aria-label="View {{ $report->year }} Report"
                                                    class="inline-flex items-center justify-center text-slate-800 dark:text-slate-200 hover:text-[#EF7F2E] dark:hover:text-[#F5A823] transition-colors p-1 focus:outline-hidden focus:ring-2 focus:ring-[#EF7F2E] rounded-xs"
                                                >
                                                    <svg class="w-5 h-5 shrink-0 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </a>
                                            @else
                                                <span
                                                    title="Preview not available"
                                                    aria-label="Preview not available"
                                                    class="inline-flex items-center justify-center text-slate-400 dark:text-slate-600 cursor-not-allowed p-1"
                                                >
                                                    <svg class="w-5 h-5 shrink-0 stroke-[1.8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endif
