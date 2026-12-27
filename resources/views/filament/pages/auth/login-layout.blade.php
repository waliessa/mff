@props([
    'livewire' => null,
    'maxContentWidth' => null,
])

@php
    use App\Services\TurnstileService;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $renderHookScopes = $livewire?->getRenderHookScopes();
    $shouldLoadTurnstile = app(TurnstileService::class)->shouldRenderWidget();
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    @push('styles')
        @vite(['resources/css/app.css'])
    @endpush

    @if ($shouldLoadTurnstile)
        @push('scripts')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" async defer></script>
        @endpush
    @endif

    {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

    {{ $slot }}

    {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}

    {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
</x-filament-panels::layout.base>
