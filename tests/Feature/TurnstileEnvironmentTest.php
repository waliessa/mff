<?php

use App\Models\AlumniSetting;
use App\Models\CareerSetting;
use App\Models\CustomPage;
use App\Models\JobListing;
use App\Models\SiteSetting;
use App\Models\VolunteerSetting;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function enableTurnstileEverywhere(): void
{
    config([
        'services.turnstile.enabled' => true,
        'services.turnstile.site_key' => '0x4AAAAAA_ENV_SITE_KEY',
        'services.turnstile.secret_key' => '0x4AAAAAA_ENV_SECRET_KEY',
        'services.turnstile.skip_local' => true,
    ]);

    SiteSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_SITE_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_SECRET_KEY',
    ]);
    cache()->forget('site_settings');

    AlumniSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_ALUMNI_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_ALUMNI_SECRET',
    ]);

    CareerSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_CAREER_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_CAREER_SECRET',
    ]);

    VolunteerSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_VOLUNTEER_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_VOLUNTEER_SECRET',
    ]);
}

test('local environment skips turnstile widgets and backend verification across all forms', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Storage::fake('public');
    enableTurnstileEverywhere();

    app()->detectEnvironment(fn () => 'local');

    $job = JobListing::factory()->create([
        'status' => 'open',
        'closing_date' => now()->addDays(15),
    ]);

    $customPage = CustomPage::factory()->create([
        'slug' => 'turnstile-local-page',
        'is_published' => true,
        'appended_components' => ['contact_form', 'newsletter'],
    ]);

    // None of the public form pages should render Turnstile script or widget in local
    foreach (['/', '/contact', '/volunteer', '/alumni', '/alumni/register', route('careers.show', $job->slug), '/pages/turnstile-local-page'] as $uri) {
        $this->get($uri)
            ->assertOk()
            ->assertDontSee('https://challenges.cloudflare.com/turnstile/v0/api.js', false)
            ->assertDontSee('class="cf-turnstile"', false);
    }

    Http::fake();

    // 1. Contact form submits without token in local
    $this->post(route('contact.submit'), [
        'name' => 'Local Tester',
        'email' => 'local@example.com',
        'subject' => 'Local Inquiry',
        'message' => 'Testing contact submission locally without Turnstile.',
    ])->assertSessionHasNoErrors()->assertSessionHas('contact_success');

    // 2. Newsletter subscribe submits without token in local
    $this->post(route('newsletter.subscribe'), [
        'email' => 'newsletter-local@example.com',
    ])->assertSessionHasNoErrors()->assertSessionHas('newsletter_success');

    // 3. Volunteer form submits without token in local
    $this->post(route('volunteer.apply'), [
        'full_name' => 'Local Volunteer',
        'email' => 'volunteer-local@example.com',
        'phone' => '+92 300 1234567',
    ])->assertSessionHasNoErrors()->assertSessionHas('volunteer_success');

    // 4. Alumni registration submits without token in local
    $this->post(route('alumni.register.submit'), [
        'name' => 'Local Alumni',
        'age' => '24',
        'gender' => 'Female',
        'region' => 'Gilgit',
        'language' => 'Shina',
        'current_occupation' => 'Engineer',
        'graduation_year' => '2019',
        'current_city' => 'Gilgit',
        'phone' => '+92 300 9876543',
        'email' => 'alumni-local@example.com',
        'volunteer_with_mff' => 'Yes',
        'publish_story_consent' => 'No',
    ])->assertSessionHasNoErrors()->assertSessionHas('success');

    // 5. Career application submits without token in local
    $this->post(route('careers.apply', $job->slug), [
        'applicant_name' => 'Local Candidate',
        'email' => 'candidate-local@example.com',
        'phone' => '+92 312 1112233',
        'resume' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
    ])->assertSessionHasNoErrors()->assertSessionHas('success');

    Http::assertNothingSent();
});

test('production environment enables turnstile across all forms using env config', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Storage::fake('public');

    app()->detectEnvironment(fn () => 'production');

    config([
        'services.turnstile.enabled' => true,
        'services.turnstile.site_key' => '0x4AAAAAA_LIVE_SITE_KEY',
        'services.turnstile.secret_key' => '0x4AAAAAA_LIVE_SECRET_KEY',
        'services.turnstile.skip_local' => true,
    ]);

    $job = JobListing::factory()->create([
        'status' => 'open',
        'closing_date' => now()->addDays(15),
    ]);

    CustomPage::factory()->create([
        'slug' => 'turnstile-live-page',
        'is_published' => true,
        'appended_components' => ['contact_form', 'newsletter'],
    ]);

    // All 7 routes covering all 8 forms render Turnstile widget & script in production on a live domain
    foreach (['/', '/contact', '/volunteer', '/alumni', '/alumni/register', route('careers.show', $job->slug), '/pages/turnstile-live-page'] as $uri) {
        $liveUrl = str_starts_with($uri, 'http')
            ? preg_replace('#^https?://[^/]+#', 'https://mff.org.pk', $uri)
            : 'https://mff.org.pk'.$uri;

        $this->get($liveUrl)
            ->assertOk()
            ->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js', false)
            ->assertSee('class="cf-turnstile"', false)
            ->assertSee('0x4AAAAAA_LIVE_SITE_KEY', false);
    }

    // Missing token is blocked on all 5 form POST endpoints in production on a live domain
    $livePost = fn (string $routeUrl, array $data) => $this->post(
        preg_replace('#^https?://[^/]+#', 'https://mff.org.pk', $routeUrl),
        $data
    );

    $livePost(route('contact.submit'), [
        'name' => 'Live User',
        'email' => 'live@example.com',
        'subject' => 'Live Subject',
        'message' => 'Missing Turnstile token.',
    ])->assertSessionHasErrors(['cf-turnstile-response']);

    $livePost(route('newsletter.subscribe'), [
        'email' => 'live-sub@example.com',
    ])->assertSessionHasErrors(['cf-turnstile-response']);

    $livePost(route('volunteer.apply'), [
        'full_name' => 'Live Volunteer',
        'email' => 'live-vol@example.com',
        'phone' => '+92 300 0000000',
    ])->assertSessionHasErrors(['turnstile']);

    $livePost(route('alumni.register.submit'), [
        'name' => 'Live Alumni',
        'age' => '25',
        'gender' => 'Male',
        'region' => 'Hunza',
        'language' => 'Burushaski',
        'current_occupation' => 'Teacher',
        'graduation_year' => '2018',
        'current_city' => 'Gilgit',
        'phone' => '+92 300 0000000',
        'email' => 'live-alumni@example.com',
        'volunteer_with_mff' => 'No',
        'publish_story_consent' => 'No',
    ])->assertSessionHasErrors(['turnstile']);

    $livePost(route('careers.apply', $job->slug), [
        'applicant_name' => 'Live Candidate',
        'email' => 'live-cand@example.com',
        'phone' => '+92 300 0000000',
        'resume' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
    ])->assertSessionHasErrors(['turnstile']);

    // Valid token verified via Cloudflare succeeds in production
    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
    ]);

    $livePost(route('contact.submit'), [
        'name' => 'Verified User',
        'email' => 'verified@example.com',
        'subject' => 'Verified Inquiry',
        'message' => 'Verified via Cloudflare Turnstile.',
        'cf-turnstile-response' => 'valid-live-token',
    ])->assertSessionHasNoErrors()->assertSessionHas('contact_success');
});

test('enabling turnstile in website settings cascades to all forms on live domain and skips on local dot-test domain', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);
    Storage::fake('public');

    // Configure ONLY in Website Settings (SiteSetting) — no env config, no per-module toggles
    config([
        'services.turnstile.enabled' => false,
        'services.turnstile.site_key' => null,
        'services.turnstile.secret_key' => null,
        'services.turnstile.skip_local' => true,
    ]);

    SiteSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => ' 0x4AAAAAA_WEBSITE_SETTINGS_KEY ',
        'turnstile_secret_key' => ' 0x4AAAAAA_WEBSITE_SETTINGS_SECRET ',
    ]);
    cache()->forget('site_settings');

    $job = JobListing::factory()->create([
        'status' => 'open',
        'closing_date' => now()->addDays(15),
    ]);

    app()->detectEnvironment(fn () => 'production');

    // Even if APP_ENV were production locally on mff.test, local .test host skips Turnstile
    $this->get('http://mff.test/')
        ->assertOk()
        ->assertDontSee('class="cf-turnstile"', false);

    // On real live domain, Website Settings alone activates Turnstile across all forms with trimmed key
    foreach (['/', '/contact', '/volunteer', '/alumni', '/alumni/register', route('careers.show', $job->slug)] as $uri) {
        $liveUrl = str_starts_with($uri, 'http')
            ? preg_replace('#^https?://[^/]+#', 'https://mff.org.pk', $uri)
            : 'https://mff.org.pk'.$uri;

        $this->get($liveUrl)
            ->assertOk()
            ->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js', false)
            ->assertSee('data-sitekey="0x4AAAAAA_WEBSITE_SETTINGS_KEY"', false);
    }
});
