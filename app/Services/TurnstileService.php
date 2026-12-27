<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileService
{
    public const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    /**
     * Determine whether Turnstile should be skipped (local development environment or local domain).
     */
    public function shouldSkip(): bool
    {
        if (! (bool) config('services.turnstile.skip_local', true)) {
            return false;
        }

        if (app()->environment('testing')) {
            return false;
        }

        if (app()->isLocal()) {
            return true;
        }

        $host = strtolower((string) request()?->getHost());

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.local');
    }

    /**
     * Resolve the effective Turnstile site key using custom -> Website Settings -> config fallback.
     */
    public function resolveSiteKey(?string $customSiteKey = null, ?SiteSetting $siteSettings = null): ?string
    {
        if (filled($customSiteKey)) {
            return trim($customSiteKey);
        }

        $site = $siteSettings ?? rescue(fn () => SiteSetting::current(), null, false);

        if (filled($site?->turnstile_site_key)) {
            return trim((string) $site->turnstile_site_key);
        }

        $configured = config('services.turnstile.site_key');

        return filled($configured) ? trim((string) $configured) : null;
    }

    /**
     * Resolve the effective Turnstile secret key using custom -> Website Settings -> config fallback.
     */
    public function resolveSecretKey(?string $customSecretKey = null, ?SiteSetting $siteSettings = null): ?string
    {
        if (filled($customSecretKey)) {
            return trim($customSecretKey);
        }

        $site = $siteSettings ?? rescue(fn () => SiteSetting::current(), null, false);

        if (filled($site?->turnstile_secret_key)) {
            return trim((string) $site->turnstile_secret_key);
        }

        $configured = config('services.turnstile.secret_key');

        return filled($configured) ? trim((string) $configured) : null;
    }

    /**
     * Determine whether Turnstile is enabled via Website Settings, per-module setting, or config.
     */
    public function isEnabled(?bool $customEnabled = null, ?SiteSetting $siteSettings = null): bool
    {
        if ((bool) config('services.turnstile.enabled', false)) {
            return true;
        }

        if ($customEnabled === true) {
            return true;
        }

        $site = $siteSettings ?? rescue(fn () => SiteSetting::current(), null, false);

        return (bool) ($site?->turnstile_enabled ?? false);
    }

    /**
     * Determine whether the frontend Turnstile widget and script should be rendered.
     */
    public function shouldRenderWidget(
        ?bool $customEnabled = null,
        ?string $customSiteKey = null,
        ?SiteSetting $siteSettings = null
    ): bool {
        if ($this->shouldSkip()) {
            return false;
        }

        return $this->isEnabled($customEnabled, $siteSettings)
            && filled($this->resolveSiteKey($customSiteKey, $siteSettings));
    }

    /**
     * Determine whether backend Turnstile token verification should be enforced.
     */
    public function shouldVerify(
        ?bool $customEnabled = null,
        ?string $customSecretKey = null,
        ?SiteSetting $siteSettings = null
    ): bool {
        if ($this->shouldSkip()) {
            return false;
        }

        return $this->isEnabled($customEnabled, $siteSettings)
            && filled($this->resolveSecretKey($customSecretKey, $siteSettings));
    }

    /**
     * Determine whether Turnstile is fully configured and active (both keys present & not skipped).
     */
    public function isActive(
        ?bool $customEnabled = null,
        ?string $customSiteKey = null,
        ?string $customSecretKey = null,
        ?SiteSetting $siteSettings = null
    ): bool {
        if ($this->shouldSkip()) {
            return false;
        }

        return $this->isEnabled($customEnabled, $siteSettings)
            && filled($this->resolveSiteKey($customSiteKey, $siteSettings))
            && filled($this->resolveSecretKey($customSecretKey, $siteSettings));
    }

    /**
     * Verify a Cloudflare Turnstile response token against the siteverify API.
     *
     * @return array{success: bool, message: ?string}
     */
    public function verify(?string $token, ?string $ip = null, ?string $secretKey = null): array
    {
        if ($this->shouldSkip()) {
            return ['success' => true, 'message' => null];
        }

        if (blank($token)) {
            return [
                'success' => false,
                'message' => 'Please complete the Cloudflare security verification.',
            ];
        }

        if (app()->environment('testing') && $token === 'test-bypass-token') {
            return ['success' => true, 'message' => null];
        }

        $effectiveSecret = $this->resolveSecretKey($secretKey);

        if (blank($effectiveSecret)) {
            return ['success' => true, 'message' => null];
        }

        try {
            $verification = Http::asForm()
                ->timeout(5)
                ->post(self::VERIFY_URL, [
                    'secret' => $effectiveSecret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]);

            if (! $verification->json('success')) {
                return [
                    'success' => false,
                    'message' => 'Security verification failed. Please try again.',
                ];
            }

            return ['success' => true, 'message' => null];
        } catch (\Throwable $exception) {
            Log::warning('Cloudflare Turnstile verification request failed.', [
                'error' => $exception->getMessage(),
                'ip' => $ip,
            ]);

            return [
                'success' => false,
                'message' => 'Could not verify security token. Please try again.',
            ];
        }
    }
}
