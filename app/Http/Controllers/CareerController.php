<?php

namespace App\Http\Controllers;

use App\Models\CareerSetting;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CareerController extends Controller
{
    /**
     * Display the public careers and vacancies directory.
     */
    public function index(Request $request): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);
        $careerSetting = CareerSetting::current();

        $openJobs = JobListing::query()
            ->open()
            ->ordered()
            ->get();

        $archivedJobs = JobListing::query()
            ->closedOrArchived()
            ->ordered()
            ->get();

        $departments = JobListing::query()
            ->where('is_active', true)
            ->distinct()
            ->pluck('department')
            ->filter()
            ->values();

        $activeTab = $request->query('tab', 'open');
        if (! in_array($activeTab, ['open', 'archived'], true)) {
            $activeTab = 'open';
        }

        // If no open jobs exist and archives are available, default to archive or open
        if ($openJobs->isEmpty() && $archivedJobs->isNotEmpty() && ! $request->has('tab')) {
            $activeTab = 'open';
        }

        return view('careers.index', compact(
            'careerSetting',
            'openJobs',
            'archivedJobs',
            'departments',
            'siteSettings',
            'activeTab'
        ));
    }

    /**
     * Display a specific job vacancy or archived listing.
     */
    public function show(Request $request, JobListing $job): View
    {
        $siteSettings = rescue(fn () => SiteSetting::current(), null, false);
        $careerSetting = CareerSetting::current();

        $otherOpenJobs = JobListing::query()
            ->open()
            ->where('id', '!=', $job->id)
            ->ordered()
            ->take(3)
            ->get();

        $isTurnstileActive = (bool) ($careerSetting->is_turnstile_active);
        $turnstileSiteKey = $careerSetting->effective_turnstile_site_key;

        return view('careers.show', compact(
            'job',
            'careerSetting',
            'siteSettings',
            'otherOpenJobs',
            'isTurnstileActive',
            'turnstileSiteKey'
        ));
    }

    /**
     * Submit an application for an open job vacancy.
     */
    public function apply(Request $request, JobListing $job): RedirectResponse
    {
        if ($job->isClosed()) {
            return back()
                ->withInput()
                ->withErrors(['job' => 'Applications for this position are closed because the deadline has passed.']);
        }

        $careerSetting = CareerSetting::current();

        // Cloudflare Turnstile Verification if active
        if ($careerSetting->is_turnstile_active) {
            $turnstileResponse = $request->input('cf-turnstile-response');

            if (blank($turnstileResponse)) {
                return back()
                    ->withInput()
                    ->withErrors(['turnstile' => 'Please complete the Cloudflare security verification.']);
            }

            try {
                $verification = Http::asForm()->timeout(5)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $careerSetting->effective_turnstile_secret_key,
                    'response' => $turnstileResponse,
                    'remoteip' => $request->ip(),
                ]);

                if (! $verification->json('success')) {
                    return back()
                        ->withInput()
                        ->withErrors(['turnstile' => 'Security verification failed. Please try again.']);
                }
            } catch (\Throwable) {
                // If API call fails unexpectedly, proceed or log
            }
        }

        $validated = $request->validate([
            'applicant_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:filter', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'current_position' => ['nullable', 'string', 'max:150'],
            'experience_years' => ['nullable', 'string', 'max:50'],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $resumePath = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'job_listing_id' => $job->id,
            'applicant_name' => $validated['applicant_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'] ?? null,
            'current_position' => $validated['current_position'] ?? null,
            'experience_years' => $validated['experience_years'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'resume_path' => $resumePath,
            'status' => 'pending',
        ]);

        return back()->with('success', "Your application for '{$job->title}' has been submitted successfully! Our HR team will review your qualifications and contact shortlisted candidates.");
    }
}
