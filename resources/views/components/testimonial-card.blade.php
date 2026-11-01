@props(['testimonial'])

@php
    $name = is_array($testimonial) ? ($testimonial['name'] ?? '') : ($testimonial->name ?? '');
    $role = is_array($testimonial) ? ($testimonial['role'] ?? '') : ($testimonial->role ?? '');
    $content = is_array($testimonial) ? ($testimonial['content'] ?? '') : ($testimonial->content ?? '');
    $avatarUrl = is_array($testimonial)
        ? ($testimonial['avatar_url'] ?? 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=EF7F2E&color=ffffff&bold=true')
        : ($testimonial->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=EF7F2E&color=ffffff&bold=true');
@endphp

<div {{ $attributes->merge(['class' => 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-6 sm:p-7 shadow-xs flex flex-col justify-between transition-all duration-200 hover:shadow-md']) }}>
    <!-- Quote Narrative -->
    <p class="text-sm sm:text-[15px] italic text-slate-800 dark:text-slate-200 leading-relaxed font-medium mb-6">
        &ldquo; {{ $content }} &rdquo;
    </p>

    <!-- Author & Relationship Info -->
    <div class="flex items-center gap-3.5 pt-2">
        <img
            src="{{ $avatarUrl }}"
            alt="{{ $name }}"
            class="w-11 h-11 rounded-full object-cover shrink-0 border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800"
            loading="lazy"
        >
        <div>
            <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white leading-tight">
                {{ $name }}
            </h4>
            @if (filled($role))
                <p class="text-xs sm:text-[13px] text-slate-500 dark:text-slate-400 font-medium mt-0.5">
                    {{ $role }}
                </p>
            @endif
        </div>
    </div>
</div>
