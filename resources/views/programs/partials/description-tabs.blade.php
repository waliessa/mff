@php
    $validItems = collect($items ?? [])
        ->filter(fn ($item): bool => is_array($item) && (filled($item['title'] ?? null) || filled($item['content'] ?? null)))
        ->values();
    $groupKey = $groupId ?? 'default';
@endphp

@if ($validItems->isNotEmpty())
    <div x-data="{ openIndex: null }" class="space-y-3 pt-2 text-left">
        @foreach ($validItems as $descIndex => $item)
            @php
                $itemTitle = (string) ($item['title'] ?? 'Details');
                $itemContent = (string) ($item['content'] ?? '');
                $isHtmlContent = Str::contains($itemContent, ['<p', '<ul', '<ol', '<div', '<h', '<br', '<strong', '<em', '<li', '<table', '<blockquote', '<details', '<pre', '<hr', '<span']);
                $triggerId = "program-detail-{$groupKey}-tab-trigger-{$descIndex}";
                $panelId = "program-detail-{$groupKey}-tab-panel-{$descIndex}";
            @endphp

            <div
                class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden transition-colors"
                :class="{ 'border-[#EF7F2E]/60 dark:border-[#EF7F2E]/50 shadow-sm': openIndex === {{ $descIndex }} }"
            >
                <button
                    id="{{ $triggerId }}"
                    type="button"
                    @click="openIndex = openIndex === {{ $descIndex }} ? null : {{ $descIndex }}"
                    :aria-expanded="(openIndex === {{ $descIndex }}).toString()"
                    aria-controls="{{ $panelId }}"
                    class="w-full flex items-center justify-between gap-4 px-5 py-3.5 text-left hover:bg-slate-50/80 dark:hover:bg-slate-800/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#EF7F2E] transition-colors cursor-pointer"
                >
                    <span class="flex items-center gap-3 min-w-0">
                        <span
                            class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-[11px] font-bold shrink-0 transition-colors"
                            :class="openIndex === {{ $descIndex }} ? 'bg-[#EF7F2E] text-white' : 'bg-[#EF7F2E]/10 text-[#EF7F2E] dark:bg-[#EF7F2E]/20'"
                        >
                            {{ $descIndex + 1 }}
                        </span>
                        <span class="text-sm sm:text-[15px] font-semibold text-slate-900 dark:text-white leading-snug">
                            {{ $itemTitle }}
                        </span>
                    </span>

                    <svg
                        class="w-4.5 h-4.5 text-slate-400 dark:text-slate-500 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180 text-[#EF7F2E] dark:text-[#EF7F2E]': openIndex === {{ $descIndex }} }"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div
                    id="{{ $panelId }}"
                    role="region"
                    aria-labelledby="{{ $triggerId }}"
                    x-show="openIndex === {{ $descIndex }}"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="border-t border-slate-100 dark:border-slate-800/80"
                >
                    <div class="px-5 py-4 program-rich-content">
                        {!! $isHtmlContent ? $itemContent : nl2br(e($itemContent)) !!}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
