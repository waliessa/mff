<?php

use App\Models\VolunteerApplication;
use App\Models\VolunteerSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->artisan('db:seed', ['--class' => 'VolunteerSeeder']);
});

test('volunteer page renders successfully with 200 status code', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('Make a difference volunteer with us');
    $response->assertSee('Join our community of changemakers');
});

test('legacy volunteer urls redirect to volunteer page', function () {
    $responseA = $this->get('/get-involved/volunteer');
    $responseA->assertRedirect('/volunteer');

    $responseB = $this->get('/volunteer-with-us');
    $responseB->assertRedirect('/volunteer');
});

test('volunteer page renders breadcrumb banner with Home, Get involved, and Volunteer', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('Home');
    $response->assertSee('Get involved');
    $response->assertSee('Volunteer');
    $response->assertSee('text-[#EF7F2E]', false);
    $response->assertSee('text-white', false);
});

test('volunteer page renders purpose and impact section with 3 impact cards', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('PURPOSE & IMPACT');
    $response->assertSee('Why Volunteer (Purpose & Impact)');
    $response->assertSee('Empower Children with Special Needs');
    $response->assertSee('Support Inclusive Education');
    $response->assertSee('Engage in Community awareness');
});

test('volunteer page renders how it works 3-step process', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('How It Works');
    $response->assertSee('Fill the volunteer form');
    $response->assertSee('Attend Orientation / Training');
    $response->assertSee('Get your role Assignment');
});

test('volunteer page renders volunteer roles from database', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('VOLUNTEER ROLES / AREAS');
    $response->assertSee('Classroom support');
    $response->assertSee('Rehabilitation Assistance');
    $response->assertSee('Community Outreach');
    $response->assertSee('Event & Fundraising Support');
});

test('volunteer page renders requirements and benefits checklist cards', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('REQUIREMENTS & BENEFITS');
    $response->assertSee('Requirements');
    $response->assertSee('Benefits');
    $response->assertSee('Interest in education or child development.');
    $response->assertSee('Certificate of participation.');
    $response->assertSee('Experience in inclusive education.');
});

test('volunteer application form submits successfully and creates database record', function () {
    $formData = [
        'full_name' => 'Sara Khan',
        'email' => 'sara.khan@example.com',
        'phone' => '+92 312 9876543',
        'city' => 'Gilgit City',
        'preferred_role' => 'Classroom support',
        'availability' => 'Weekday mornings',
        'hours_per_week' => '6-10 hours / week',
        'motivation' => 'I would love to help inclusive classrooms and support children with special needs.',
    ];

    $response = $this->from('/volunteer')->post('/volunteer/apply', $formData);

    $response->assertRedirect('/volunteer#apply');
    $response->assertSessionHas('volunteer_success');

    $this->assertDatabaseHas('volunteer_applications', [
        'full_name' => 'Sara Khan',
        'email' => 'sara.khan@example.com',
        'phone' => '+92 312 9876543',
        'city' => 'Gilgit City',
        'preferred_role' => 'Classroom support',
        'status' => 'pending',
    ]);
});

test('volunteer application form rejects invalid submissions with missing required fields', function () {
    $response = $this->from('/volunteer')->post('/volunteer/apply', [
        'full_name' => '',
        'email' => 'invalid-email',
        'phone' => '',
    ]);

    $response->assertSessionHasErrors(['full_name', 'email', 'phone']);
    $this->assertEquals(0, VolunteerApplication::count());
});

test('volunteer page respects section active toggles', function () {
    $settings = VolunteerSetting::current();
    $settings->update([
        'why_is_active' => false,
        'process_is_active' => false,
        'roles_is_active' => false,
        'req_is_active' => false,
    ]);

    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertDontSee('Why Volunteer (Purpose & Impact)');
    $response->assertDontSee('Attend Orientation / Training');
    $response->assertDontSee('VOLUNTEER ROLES / AREAS');
    $response->assertDontSee('REQUIREMENTS & BENEFITS');
    // Application form remains visible
    $response->assertSee('Become a Volunteer');
});

test('volunteer page renders custom hero background image when configured', function () {
    $settings = VolunteerSetting::current();
    $settings->update([
        'hero_bg_image' => 'volunteer/hero/custom-hero-banner.jpg',
    ]);

    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('custom-hero-banner.jpg');
});

test('volunteer page renders custom how it works background image when configured', function () {
    $settings = VolunteerSetting::current();
    $settings->update([
        'process_bg_image' => 'volunteer/process/custom-process-bg.jpg',
    ]);

    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('custom-process-bg.jpg');
});

test('volunteer page renders how it works illustrations matching custom design', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('step-1-form.png');
    $response->assertSee('step-2-training.png');
    $response->assertSee('step-3-assignment.png');
    $response->assertSee('stroke="#2AAC59"', false);
});

test('volunteer page contains application modal with alpine controls', function () {
    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('applyModalOpen', false);
    $response->assertSee('openApplyModal', false);
    $response->assertSee('aria-modal="true"', false);
    $response->assertSee('Become a Volunteer');
    $response->assertSee('Submit Volunteer Application');
});

test('volunteer page renders cloudflare turnstile widget when enabled in volunteer settings', function () {
    $settings = VolunteerSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAA_VOLUNTEER_KEY',
        'turnstile_secret_key' => '0x4AAAAAAA_VOLUNTEER_SECRET',
    ]);

    $response = $this->get('/volunteer');

    $response->assertOk();
    $response->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js');
    $response->assertSee('0x4AAAAAAA_VOLUNTEER_KEY');
    $response->assertSee('cf-turnstile');
});

test('volunteer application rejects submission without turnstile response when turnstile is enabled', function () {
    $settings = VolunteerSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAA_VOLUNTEER_KEY',
        'turnstile_secret_key' => '0x4AAAAAAA_VOLUNTEER_SECRET',
    ]);

    $response = $this->from('/volunteer')->post('/volunteer/apply', [
        'full_name' => 'Ahmad Khan',
        'email' => 'ahmad@example.com',
        'phone' => '+92 300 1112233',
    ]);

    $response->assertSessionHasErrors('turnstile');
    $this->assertEquals(0, VolunteerApplication::count());
});
