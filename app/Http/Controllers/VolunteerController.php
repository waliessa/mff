<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\VolunteerApplication;
use App\Models\VolunteerRole;
use App\Models\VolunteerSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class VolunteerController extends Controller
{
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

        return view('volunteer', compact('settings', 'roles', 'siteSettings'));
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

        // Cloudflare Turnstile verification if active
        $isTurnstileEnabled = (bool) ($volunteerSettings?->turnstile_enabled ?? $siteSettings?->turnstile_enabled ?? false);
        $turnstileSecret = $volunteerSettings?->effective_turnstile_secret_key ?: ($siteSettings?->turnstile_secret_key ?: null);

        if ($isTurnstileEnabled && filled($turnstileSecret)) {
            $turnstileResponse = $request->input('cf-turnstile-response');

            if (blank($turnstileResponse)) {
                return back()
                    ->withInput()
                    ->withErrors(['turnstile' => 'Please complete the Cloudflare security verification.']);
            }

            try {
                $verification = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $turnstileSecret,
                    'response' => $turnstileResponse,
                    'remoteip' => $request->ip(),
                ]);

                if (! $verification->json('success')) {
                    return back()
                        ->withInput()
                        ->withErrors(['turnstile' => 'Security verification failed. Please try again.']);
                }
            } catch (\Throwable) {
                // Fail open or closed based on requirement; log error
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
