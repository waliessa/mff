@props(['story'])

@php
    $name = is_array($story) ? ($story['name'] ?? '') : ($story->name ?? '');
    $title = is_array($story) ? ($story['title'] ?? 'Success Stories') : ($story->title ?? 'Success Stories');
    $description = is_array($story) ? ($story['description'] ?? '') : ($story->description ?? '');
    $accentColor = is_array($story) ? ($story['accent_color'] ?? '#F59E0B') : ($story->accent_color ?? '#F59E0B');
    $imageUrl = is_array($story)
        ? ($story['image_url'] ?? 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80')
        : ($story->image_url ?? 'https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=800&q=80');
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col lg:flex-row items-center justify-center gap-10 lg:gap-16 py-8 px-4']) }}>
    <!-- Left: Portrait Photo with Offset Decorative Card -->
    <div class="flex flex-col items-center shrink-0">
        <div class="relative">
            <!-- Decorative Offset Backdrop Card -->
            <div
                class="absolute -top-4 -left-4 sm:-top-5 sm:-left-5 w-full h-full rounded-2xl pointer-events-none transition-colors"
                style="background-color: {{ $accentColor }};"
            ></div>

            <!-- Student / Achiever Photograph -->
            <div class="relative z-10 w-64 sm:w-72 md:w-80 h-64 sm:h-72 md:h-80 rounded-2xl overflow-hidden shadow-md bg-slate-100 dark:bg-slate-800">
                <img
                    src="{{ $imageUrl }}"
                    alt="{{ $name }}"
                    class="w-full h-full object-cover object-center"
                    loading="lazy"
                >
            </div>
        </div>

        <!-- Name Centered Below Photo -->
        <h4 class="mt-4 sm:mt-5 text-lg sm:text-xl font-bold text-slate-900 dark:text-white text-center tracking-tight">
            {{ $name }}
        </h4>
    </div>

    <!-- Right: Title & Narrative Description -->
    <div class="max-w-xl text-left">
        <h3 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-slate-900 dark:text-white tracking-tight leading-tight mb-4">
            {{ $title }}
        </h3>
        @php
            $hasRichHtml = $description !== strip_tags((string) $description);
        @endphp
        @if ($hasRichHtml)
            <div class="page-rich-content text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-normal">
                {!! $description !!}
            </div>
        @else
            <p class="text-sm sm:text-base text-slate-700 dark:text-slate-300 leading-relaxed font-normal whitespace-pre-line mb-0">
                {{ $description }}
            </p>
        @endif
    </div>
</div>
