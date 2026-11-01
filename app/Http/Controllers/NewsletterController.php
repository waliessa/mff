<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NewsletterController extends Controller
{
    /**
     * Handle incoming newsletter subscription request.
     */
    public function subscribe(Request $request): RedirectResponse
    {
        $settings = SiteSetting::current();

        $rules = [
            'email' => ['required', 'string', 'email:filter', 'max:255'],
        ];

        if ($settings->turnstile_enabled && filled($settings->turnstile_secret_key)) {
            $rules['cf-turnstile-response'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'cf-turnstile-response.required' => 'Please complete the Turnstile verification check.',
        ]);

        if ($settings->turnstile_enabled && filled($settings->turnstile_secret_key)) {
            $token = $request->input('cf-turnstile-response');

            // Allow mock tokens or local testing when applicable
            if (! (app()->environment('testing') && $token === 'test-bypass-token')) {
                try {
                    $verification = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $settings->turnstile_secret_key,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);

                    if (! $verification->json('success')) {
                        return back()
                            ->withInput()
                            ->withErrors(['cf-turnstile-response' => 'Cloudflare Turnstile verification failed. Please try again.']);
                    }
                } catch (\Throwable) {
                    return back()
                        ->withInput()
                        ->withErrors(['cf-turnstile-response' => 'Could not verify Turnstile token. Please try again.']);
                }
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
