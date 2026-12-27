<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\AlumniRegistration;
use App\Models\AlumniSetting;
use App\Models\SiteSetting;
use App\Services\TurnstileService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function __construct(public TurnstileService $turnstile) {}

    /**
     * Display the public Alumni stories & directory page.
     */
    public function index(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);
        $alumniSetting = AlumniSetting::current();

        $alumnis = Alumni::query()
            ->active()
            ->ordered()
            ->get();

        $totalCount = $alumnis->count();
        $institutionsCount = $alumnis->pluck('institution')->filter()->unique()->count();
        $featuredCount = $alumnis->where('is_featured', true)->count();

        return view('alumni.index', compact(
            'alumniSetting',
            'alumnis',
            'siteSettings',
            'totalCount',
            'institutionsCount',
            'featuredCount'
        ));
    }

    /**
     * Display the dedicated Alumni Registration page.
     */
    public function register(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);
        $alumniSetting = AlumniSetting::current();

        $isTurnstileEnabled = $this->turnstile->shouldRenderWidget(
            customEnabled: (bool) $alumniSetting->turnstile_enabled,
            customSiteKey: $alumniSetting->turnstile_site_key,
            siteSettings: $siteSettings,
        );
        $turnstileSiteKey = $alumniSetting->effective_turnstile_site_key;

        return view('alumni.register', compact(
            'alumniSetting',
            'siteSettings',
            'isTurnstileEnabled',
            'turnstileSiteKey'
        ));
    }

    /**
     * Handle submission of the Alumni Registration form.
     */
    public function storeRegistration(Request $request): RedirectResponse
    {
        $alumniSetting = AlumniSetting::current();

        // Cloudflare Turnstile verification (automatically skipped on local)
        if ($this->turnstile->shouldVerify(
            customEnabled: (bool) $alumniSetting->turnstile_enabled,
            customSecretKey: $alumniSetting->turnstile_secret_key,
        )) {
            $result = $this->turnstile->verify(
                token: $request->input('cf-turnstile-response'),
                ip: $request->ip(),
                secretKey: $alumniSetting->effective_turnstile_secret_key,
            );

            if (! $result['success']) {
                return back()
                    ->withInput()
                    ->withErrors(['turnstile' => $result['message']]);
            }
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'string', 'max:10'],
            'gender' => ['required', 'string', 'in:Male,Female,Other'],
            'region' => ['required', 'string', 'max:100'],
            'language' => ['required', 'string', 'max:100'],
            'current_occupation' => ['required', 'string', 'max:255'],
            'graduation_year' => ['required', 'string', 'max:30'],
            'current_city' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email:filter', 'max:150'],
            'field' => ['nullable', 'string', 'max:100'],
            'volunteer_with_mff' => ['required', 'string', 'in:Yes,No,yes,no,1,0'],
            'publish_story_consent' => ['required', 'string', 'in:Yes,No,yes,no,1,0'],
            'story' => ['nullable', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('alumni', 'public');
        }

        AlumniRegistration::create([
            'name' => $validated['name'],
            'age' => $validated['age'],
            'gender' => $validated['gender'],
            'region' => $validated['region'],
            'language' => $validated['language'],
            'current_occupation' => $validated['current_occupation'],
            'graduation_year' => $validated['graduation_year'],
            'current_city' => $validated['current_city'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'field' => $validated['field'] ?? null,
            'volunteer_with_mff' => in_array($validated['volunteer_with_mff'], ['Yes', 'yes', '1', 1, true], true),
            'publish_story_consent' => in_array($validated['publish_story_consent'], ['Yes', 'yes', '1', 1, true], true),
            'story' => $validated['story'] ?? null,
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        $successMsg = $alumniSetting->registration_success_message ?: 'Thank you for registering with the MFF Alumni Network! Your details have been submitted successfully.';

        return back()->with('success', $successMsg);
    }
}
