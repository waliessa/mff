<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonorFeedbackRequest;
use App\Models\DonationAccount;
use App\Models\DonationSetting;
use App\Models\DonorFeedback;
use App\Models\SiteSetting;
use App\Services\TurnstileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DonationController extends Controller
{
    public function __construct(public TurnstileService $turnstile) {}

    /**
     * Display the public donation page.
     */
    public function index(): View
    {
        $settings = DonationSetting::current();

        $accounts = DonationAccount::query()
            ->active()
            ->ordered()
            ->get();

        $donorFeedbacks = rescue(
            fn () => DonorFeedback::query()
                ->approved()
                ->recent()
                ->take(12)
                ->get(),
            collect(),
            false
        );

        $siteSettings = rescue(
            fn () => SiteSetting::current(),
            null,
            false
        );

        return view('donate', compact('settings', 'accounts', 'donorFeedbacks', 'siteSettings'));
    }

    /**
     * Store donor feedback and Donor Scroll dedication.
     */
    public function storeFeedback(StoreDonorFeedbackRequest $request): RedirectResponse
    {
        $siteSettings = rescue(
            fn () => SiteSetting::current(),
            null,
            false
        );

        if ($this->turnstile->shouldVerify(siteSettings: $siteSettings)) {
            $result = $this->turnstile->verify(
                token: $request->input('cf-turnstile-response'),
                ip: $request->ip(),
                secretKey: $siteSettings?->effective_turnstile_secret_key,
            );

            if (! $result['success']) {
                return redirect()
                    ->to(route('donate').'#donor-feedback')
                    ->withInput()
                    ->withErrors(['cf-turnstile-response' => $result['message']]);
            }
        }

        $validated = $request->validated();
        $tributeType = $validated['tribute_type'] ?? null;

        DonorFeedback::create([
            'donor_name' => $validated['donor_name'] ?? null,
            'donor_email' => $validated['donor_email'] ?? null,
            'donation_amount' => $validated['donation_amount'] ?? null,
            'currency' => $validated['currency'] ?? 'PKR',
            'note' => $validated['note'],
            'post_amount' => (bool) ($validated['post_amount'] ?? true),
            'post_name' => (bool) ($validated['post_name'] ?? true),
            'tribute_type' => $tributeType,
            'honoree_name' => $tributeType !== null ? ($validated['honoree_name'] ?? null) : null,
            'honoree_relationship' => $tributeType !== null ? ($validated['honoree_relationship'] ?? null) : null,
            'is_approved' => false,
            'is_read' => false,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()
            ->to(route('donate').'#donor-feedback')
            ->with('feedback_success', 'Thank you for sharing your note and generosity! Your message has been received and will appear on the Donor Scroll once reviewed by our team.');
    }
}
