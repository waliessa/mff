<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Services\TurnstileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(public TurnstileService $turnstile) {}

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

        // Cloudflare Turnstile verification (automatically skipped on local)
        if ($this->turnstile->shouldVerify(siteSettings: $siteSettings)) {
            $result = $this->turnstile->verify(
                token: $request->input('cf-turnstile-response'),
                ip: $request->ip(),
                secretKey: $siteSettings?->effective_turnstile_secret_key,
            );

            if (! $result['success']) {
                return back()
                    ->withInput()
                    ->withErrors(['cf-turnstile-response' => $result['message']]);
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
