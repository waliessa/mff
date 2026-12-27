<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use App\Models\VolunteerSetting;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VolunteerController extends Controller
{
    public function __construct(public TurnstileService $turnstile) {}

    public function index(): View
    {
        $settings = rescue(
            fn () => VolunteerSetting::current(),
            null,
            false
        );

        $roles = rescue(
            fn () => VolunteerRole::query()->active()->ordered()->get(),
            collect(),
            false
        );

        $siteSettings = rescue(
            fn () => SiteSetting::current(),
            null,
            false
        );

        $isTurnstileActive = $this->turnstile->shouldRenderWidget(
            customEnabled: $settings?->turnstile_enabled ?? $siteSettings?->turnstile_enabled,
            customSiteKey: $settings?->turnstile_site_key,
            siteSettings: $siteSettings,
        );
        $turnstileSiteKey = $this->turnstile->resolveSiteKey($settings?->turnstile_site_key, $siteSettings);

        return view('volunteer', compact('settings', 'roles', 'siteSettings', 'isTurnstileActive', 'turnstileSiteKey'));
    }

    public function apply(Request $request): RedirectResponse
    {
        $volunteerSettings = rescue(
            fn () => VolunteerSetting::current(),
            null,
            false
        );

        $siteSettings = rescue(
            fn () => SiteSetting::current(),
            null,
            false
        );

        $rules = [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'preferred_role' => ['nullable', 'string', 'max:100'],
            'availability' => ['nullable', 'string', 'max:100'],
            'hours_per_week' => ['nullable', 'string', 'max:100'],
            'motivation' => ['nullable', 'string', 'max:2000'],
        ];

        // Cloudflare Turnstile verification (automatically skipped on local)
        $shouldVerifyTurnstile = $this->turnstile->shouldVerify(
            customEnabled: $volunteerSettings?->turnstile_enabled ?? $siteSettings?->turnstile_enabled,
            customSecretKey: $volunteerSettings?->turnstile_secret_key,
            siteSettings: $siteSettings,
        );

        if ($shouldVerifyTurnstile) {
            $result = $this->turnstile->verify(
                token: $request->input('cf-turnstile-response'),
                ip: $request->ip(),
                secretKey: $this->turnstile->resolveSecretKey($volunteerSettings?->turnstile_secret_key, $siteSettings),
            );

            if (! $result['success']) {
                return back()
                    ->withInput()
                    ->withErrors(['turnstile' => $result['message']]);
            }
        }

        $validated = $request->validate($rules);

        VolunteerApplication::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'preferred_role' => $validated['preferred_role'] ?? null,
            'availability' => $validated['availability'] ?? null,
            'hours_per_week' => $validated['hours_per_week'] ?? null,
            'motivation' => $validated['motivation'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->to(url()->previous().'#apply')
            ->with('volunteer_success', 'Thank you! Your volunteer application has been received. Our team will review your details and reach out for orientation soon.');
    }
}
