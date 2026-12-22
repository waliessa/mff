@props(['icon' => 'education', 'class' => 'w-7 h-7'])

@php
    $iconName = strtolower($icon ?? 'education');
@endphp

@if ($iconName === 'rehabilitation' || str_contains($iconName, 'wheelchair') || str_contains($iconName, 'inclusive'))
    <!-- Inclusive / Rehabilitation Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <circle cx="12" cy="4.5" r="2.5" stroke-width="2" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7.5v6M7 10h10M9 20l3-6.5 3 6.5" />
    </svg>
@elseif ($iconName === 'heart' || str_contains($iconName, 'care'))
    <!-- Heart & Care Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
    </svg>
@elseif ($iconName === 'montessori' || str_contains($iconName, 'child') || str_contains($iconName, 'early'))
    <!-- Early Childhood & Montessori Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <circle cx="12" cy="5" r="2.5" stroke-width="2" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c-3 0-5.5 2-5.5 5.5v1h11v-1c0-3.5-2.5-5.5-5.5-5.5z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.5 13.5c-.8.8-1.5 2-1.5 3.5M15.5 13.5c.8.8 1.5 2 1.5 3.5" />
    </svg>
@elseif ($iconName === 'pbl' || str_contains($iconName, 'book'))
    <!-- Book & Project Based Learning Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
@elseif ($iconName === 'sports' || str_contains($iconName, 'physical'))
    <!-- Health & Sports Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <circle cx="12" cy="4" r="2" stroke-width="2" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 9l5-2 4 4 5-3M10 13l-2 8M14 11l2 3 3 7" />
    </svg>
@elseif ($iconName === 'community' || str_contains($iconName, 'group'))
    <!-- Community & People Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
    </svg>
@else
    <!-- Academic Cap Default Icon -->
    <svg class="{{ $class }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7" />
    </svg>
@endif
