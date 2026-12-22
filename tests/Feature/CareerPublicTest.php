<?php

use App\Models\CareerSetting;
use App\Models\JobListing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('public careers page returns 200 and renders current open vacancies and archive tab', function () {
    $openJob = JobListing::factory()->create([
        'title' => 'Speech & Hearing Specialist',
        'department' => 'Rehabilitation & Therapies',
        'status' => 'open',
        'is_active' => true,
        'closing_date' => now()->addDays(15),
    ]);

    $closedJob = JobListing::factory()->expired()->create([
        'title' => 'Past Financial Auditor',
        'department' => 'Finance & Accounts',
        'status' => 'closed',
        'is_active' => true,
    ]);

    $response = $this->get(route('careers.index'));

    $response->assertSuccessful()
        ->assertSee('Careers &amp; Vacancies at MFF', false)
        ->assertSee('Speech')
        ->assertSee('Hearing Specialist')
        ->assertSee('Past Financial Auditor')
        ->assertSee('Current Openings')
        ->assertSee('Past Vacancies Archive');
});

test('public job detail page renders job specs and apply form for open job', function () {
    $job = JobListing::factory()->create([
        'title' => 'Pediatric Occupational Therapist',
        'slug' => 'pediatric-occupational-therapist',
        'department' => 'Rehabilitation & Therapies',
        'status' => 'open',
        'is_active' => true,
        'closing_date' => now()->addDays(20),
    ]);

    $response = $this->get(route('careers.show', $job->slug));

    $response->assertSuccessful()
        ->assertSee('Pediatric Occupational Therapist')
        ->assertSee('Rehabilitation &amp; Therapies', false)
        ->assertSee('Apply for this Position')
        ->assertSee('Submit Job Application')
        ->assertDontSee('This job vacancy is archived');
});

test('public job detail page renders archive banner and disables apply form for expired job', function () {
    $expiredJob = JobListing::factory()->expired()->create([
        'title' => 'Senior Inclusive Education Lead',
        'slug' => 'senior-inclusive-education-lead',
        'status' => 'closed',
        'is_active' => true,
        'closing_date' => now()->subDays(5),
    ]);

    $response = $this->get(route('careers.show', $expiredJob->slug));

    $response->assertSuccessful()
        ->assertSee('Senior Inclusive Education Lead')
        ->assertSee('This job vacancy is archived', false)
        ->assertSee('Applications Closed')
        ->assertDontSee('Submit Job Application');
});

test('applicant can submit job application for open position', function () {
    Storage::fake('public');

    $job = JobListing::factory()->create([
        'title' => 'Early Childhood Development Facilitator',
        'status' => 'open',
        'is_active' => true,
        'closing_date' => now()->addDays(10),
    ]);

    $fakeResume = UploadedFile::fake()->create('hina-resume.pdf', 500, 'application/pdf');

    $response = $this->post(route('careers.apply', $job->slug), [
        'applicant_name' => 'Hina Zehra',
        'email' => 'hina.zehra@example.com',
        'phone' => '+92 345 9876543',
        'city' => 'Gilgit',
        'current_position' => 'ECD Assistant',
        'experience_years' => '2 Years',
        'cover_letter' => 'I have deep commitment to child-centered inclusive education.',
        'resume' => $fakeResume,
    ]);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('job_applications', [
        'job_listing_id' => $job->id,
        'applicant_name' => 'Hina Zehra',
        'email' => 'hina.zehra@example.com',
        'city' => 'Gilgit',
        'status' => 'pending',
    ]);
});

test('submitting application to expired job is blocked', function () {
    Storage::fake('public');

    $expiredJob = JobListing::factory()->expired()->create([
        'status' => 'closed',
        'closing_date' => now()->subDays(10),
    ]);

    $fakeResume = UploadedFile::fake()->create('cv.pdf', 300, 'application/pdf');

    $response = $this->post(route('careers.apply', $expiredJob->slug), [
        'applicant_name' => 'Late Candidate',
        'email' => 'late@example.com',
        'phone' => '+92 300 1112233',
        'resume' => $fakeResume,
    ]);

    $response->assertSessionHasErrors(['job']);
});

test('turnstile verification enforces security check when enabled on career settings', function () {
    Storage::fake('public');

    $setting = CareerSetting::current();
    $setting->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAATestKey',
        'turnstile_secret_key' => '0x4AAAAAAATestSecret',
    ]);

    $job = JobListing::factory()->create([
        'status' => 'open',
        'closing_date' => now()->addDays(20),
    ]);

    $fakeResume = UploadedFile::fake()->create('cv.pdf', 300, 'application/pdf');

    // Missing token fails
    $responseNoToken = $this->post(route('careers.apply', $job->slug), [
        'applicant_name' => 'Bot Candidate',
        'email' => 'bot@example.com',
        'phone' => '+92 300 0000000',
        'resume' => $fakeResume,
    ]);
    $responseNoToken->assertSessionHasErrors(['turnstile']);

    // Valid token succeeds
    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
    ]);

    $responseValid = $this->post(route('careers.apply', $job->slug), [
        'applicant_name' => 'Human Candidate',
        'email' => 'human@example.com',
        'phone' => '+92 300 1234567',
        'resume' => $fakeResume,
        'cf-turnstile-response' => 'valid-human-token',
    ]);

    $responseValid->assertSessionHasNoErrors();
    $responseValid->assertSessionHas('success');
});

test('career redirects navigate to canonical careers url', function () {
    $this->get('/jobs')->assertRedirect('/careers');
    $this->get('/career')->assertRedirect('/careers');
    $this->get('/vacancies')->assertRedirect('/careers');
    $this->get('/careers-archive')->assertRedirect('/careers?tab=archived');
});
