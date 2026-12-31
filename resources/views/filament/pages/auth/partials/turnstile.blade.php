@php
    $turnstileSiteKey = $this->getTurnstileSiteKey();
@endphp

@if (filled($turnstileSiteKey))
    <div class="pt-1">
        <div
            wire:ignore
            x-data="{
                widgetId: null,
                siteKey: @js($turnstileSiteKey),
                renderWidget() {
                    if (typeof window.turnstile === 'undefined' || ! this.$refs.turnstileContainer) {
                        setTimeout(() => this.renderWidget(), 150);

                        return;
                    }

                    if (this.widgetId !== null) {
                        window.turnstile.reset(this.widgetId);

                        return;
                    }

                    this.widgetId = window.turnstile.render(this.$refs.turnstileContainer, {
                        sitekey: this.siteKey,
                        theme: 'light',
                        callback: (token) => {
                            $wire.set('turnstileToken', token, false);
                        },
                        'expired-callback': () => {
                            $wire.set('turnstileToken', null, false);
                        },
                        'error-callback': () => {
                            $wire.set('turnstileToken', null, false);
                        },
                    });
                },
                resetWidget() {
                    $wire.set('turnstileToken', null, false);
                    if (typeof window.turnstile !== 'undefined' && this.widgetId !== null) {
                        window.turnstile.reset(this.widgetId);
                    }
                },
            }"
            x-init="renderWidget()"
            @reset-turnstile.window="resetWidget()"
        >
            <div x-ref="turnstileContainer" class="cf-turnstile" data-sitekey="{{ $turnstileSiteKey }}"></div>
        </div>

        @error('turnstileToken')
            <p class="mt-1.5 text-xs font-medium text-rose-500">{{ $message }}</p>
        @enderror
    </div>
@endif
