<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function __construct(public TurnstileService $turnstile) {}

    /**
     * Handle incoming newsletter subscription request.
     */
    public function subscribe(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();
        $shouldVerifyTurnstile = $this->turnstile->shouldVerify(siteSettings: $settings);

        $rules = [
            'email' => ['required', 'string', 'email:filter', 'max:255'],
        ];

        if ($shouldVerifyTurnstile) {
            $rules['cf-turnstile-response'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'cf-turnstile-response.required' => 'Please complete the Turnstile verification check.',
        ]);

        if ($shouldVerifyTurnstile) {
            $result = $this->turnstile->verify(
                token: $request->input('cf-turnstile-response'),
                ip: $request->ip(),
                secretKey: $settings->effective_turnstile_secret_key,
            );

            if (! $result['success']) {
                return back()
                    ->withInput()
                    ->withErrors(['cf-turnstile-response' => $result['message']]);
            }
        }

        NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($validated['email']))],
            [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'is_active' => true,
                'subscribed_at' => now(),
            ]
        );

        $previous = url()->previous();
        $targetUrl = rtrim($previous, '/').'/#newsletter';

        return redirect()->to($targetUrl)
            ->with('newsletter_success', 'Thank you for subscribing! You will now receive our latest updates and impact stories.');
    }
}
