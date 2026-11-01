<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function index(): View
    {
        $siteSettings = rescue(
            fn () => SiteSetting::current(),
            null,
            false
        );

        return view('contact', compact('siteSettings'));
    }

    /**
     * Handle incoming contact form submission.
     */
    public function submit(Request $request): RedirectResponse
    {
        $siteSettings = rescue(
            fn () => SiteSetting::current(),
            null,
            false
        );

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email:filter', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ];

        // Cloudflare Turnstile verification if enabled
        if ($siteSettings?->turnstile_enabled && filled($siteSettings?->turnstile_secret_key)) {
            $token = $request->input('cf-turnstile-response');

            if (blank($token)) {
                return back()
                    ->withInput()
                    ->withErrors(['cf-turnstile-response' => 'Please complete the Cloudflare security verification check.']);
            }

            if (! (app()->environment('testing') && $token === 'test-bypass-token')) {
                try {
                    $verification = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                        'secret' => $siteSettings->turnstile_secret_key,
                        'response' => $token,
                        'remoteip' => $request->ip(),
                    ]);

                    if (! $verification->json('success')) {
                        return back()
                            ->withInput()
                            ->withErrors(['cf-turnstile-response' => 'Security verification failed. Please try again.']);
                    }
                } catch (\Throwable) {
                    return back()
                        ->withInput()
                        ->withErrors(['cf-turnstile-response' => 'Could not verify security token. Please try again.']);
                }
            }
        }

        $validated = $request->validate($rules, [
            'name.required' => 'Please provide your name.',
            'email.required' => 'Please provide your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please select or enter a subject.',
            'message.required' => 'Please write your message.',
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'is_read' => false,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('contact')
            ->with('contact_success', 'Thank you for contacting Mehnaz Fatima Foundation! Your message has been received. Our team will get back to you shortly.');
    }
}
