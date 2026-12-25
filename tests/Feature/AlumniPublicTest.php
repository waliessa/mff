<?php

use App\Models\Alumni;
use App\Models\AlumniSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

test('public alumni page returns 200 and renders alumni cards with and without photos', function () {
    $alumniWithPhoto = Alumni::factory()->create([
        'name' => 'Dr. Shagoofa',
        'photo' => 'images/alumni/dr-shagoofa.jpg',
        'profession' => 'Dentist (BDS, IMDC)',
        'institution' => 'Rehman Hospital Islamabad',
        'batch' => 'MFF Alumna',
        'story' => 'My name is Shagoofa and I am a doctor by profession. It was an excellent experience for me to study at Mehnaz Fatima Foundation.',
        'is_featured' => true,
        'is_active' => true,
        'sort_order' => 1,
    ]);

    $alumniWithoutPhoto = Alumni::factory()->create([
        'name' => 'Sara Noor',
        'photo' => null,
        'profession' => 'Student',
        'institution' => 'AKHSS Hunza',
        'batch' => 'MFF Alumna',
        'story' => 'As a student of Mehnaz Fatima school I will never forget the love and care of my great teachers.',
        'is_featured' => false,
        'is_active' => true,
        'sort_order' => 2,
    ]);

    $response = $this->get(route('alumni.index'));

    $response->assertSuccessful()
        ->assertSee('Dr. Shagoofa')
        ->assertSee('Dentist (BDS, IMDC)')
        ->assertSee('Rehman Hospital Islamabad')
        ->assertSee('Sara Noor')
        ->assertSee('AKHSS Hunza')
        ->assertSee('Are You an MFF Alumnus?')
        ->assertSee('Register as Alumnus')
        ->assertSee('Alumni Stories &amp; Milestones', false);
});

test('inactive alumni are excluded from the public alumni page', function () {
    $active = Alumni::factory()->create([
        'name' => 'Active Alumnus',
        'is_active' => true,
    ]);

    $inactive = Alumni::factory()->create([
        'name' => 'Hidden Draft Alumnus',
        'is_active' => false,
    ]);

    $response = $this->get(route('alumni.index'));

    $response->assertSuccessful()
        ->assertSee('Active Alumnus')
        ->assertDontSee('Hidden Draft Alumnus');
});

test('custom breadcrumb image in alumni settings is rendered in hero banner', function () {
    $settings = AlumniSetting::current();
    $settings->update([
        'breadcrumb_image' => 'settings/custom-alumni-banner.jpg',
        'hero_title' => 'Distinguished MFF Alumni Network',
        'hero_breadcrumb_label' => 'Our Proud Alumni',
    ]);

    $response = $this->get(route('alumni.index'));

    $response->assertSuccessful()
        ->assertSee('Distinguished MFF Alumni Network')
        ->assertSee('Our Proud Alumni')
        ->assertSee('custom-alumni-banner.jpg');
});

test('legacy alumni urls redirect to canonical alumni page', function () {
    $this->get('/alumni-stories')->assertRedirect('/alumni');
    $this->get('/alumnis')->assertRedirect('/alumni');
    $this->get('/our-alumni')->assertRedirect('/alumni');
});

test('alumni registration page returns 200 and renders all form fields', function () {
    $response = $this->get(route('alumni.register'));

    $response->assertSuccessful()
        ->assertSee('Alumni Registration')
        ->assertSee('Would you like to volunteer with us?')
        ->assertSee('Name')
        ->assertSee('Age')
        ->assertSee('Gender')
        ->assertSee('Region')
        ->assertSee('Language')
        ->assertSee('Current Occupation')
        ->assertSee('Year of Graduation')
        ->assertSee('Current City')
        ->assertSee('Phone Number')
        ->assertSee('Email Address')
        ->assertSee('Rehabilitation')
        ->assertSee('Volunteer with MFF?')
        ->assertSee('Do you want your success story to be published on the website?')
        ->assertSee('Register');
});

test('alumni can submit registration form successfully', function () {
    $formData = [
        'name' => 'Ali Khan',
        'age' => '24',
        'gender' => 'Male',
        'region' => 'Gilgit',
        'language' => 'Shina, Urdu',
        'current_occupation' => 'Software Engineer',
        'graduation_year' => '2019',
        'current_city' => 'Islamabad',
        'phone' => '+92 345 1234567',
        'email' => 'ali.khan@example.com',
        'field' => 'Engineering & Technology',
        'volunteer_with_mff' => 'Yes',
        'publish_story_consent' => 'Yes',
        'story' => 'MFF was the foundation of everything I achieved today.',
    ];

    $response = $this->post(route('alumni.register.submit'), $formData);

    $response->assertSessionHasNoErrors();
    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('alumni_registrations', [
        'name' => 'Ali Khan',
        'email' => 'ali.khan@example.com',
        'current_occupation' => 'Software Engineer',
        'volunteer_with_mff' => true,
        'publish_story_consent' => true,
        'status' => 'pending',
    ]);
});

test('turnstile verification blocks invalid or missing token when turnstile is enabled on alumni registration', function () {
    $settings = AlumniSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAATestSiteKey',
        'turnstile_secret_key' => '0x4AAAAAAATestSecretKey',
    ]);

    $formData = [
        'name' => 'Zahra Batool',
        'age' => '22',
        'gender' => 'Female',
        'region' => 'Hunza',
        'language' => 'Burushaski',
        'current_occupation' => 'Doctor',
        'graduation_year' => '2020',
        'current_city' => 'Gilgit',
        'phone' => '+92 300 9876543',
        'email' => 'zahra@example.com',
        'volunteer_with_mff' => 'No',
        'publish_story_consent' => 'No',
    ];

    // Submission without token fails
    $response = $this->post(route('alumni.register.submit'), $formData);
    $response->assertSessionHasErrors(['turnstile']);

    // Submission with failed verification token fails
    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
    ]);

    $responseWithFailedToken = $this->post(route('alumni.register.submit'), array_merge($formData, [
        'cf-turnstile-response' => 'fake-failed-token',
    ]));
    $responseWithFailedToken->assertSessionHasErrors(['turnstile']);
});

test('turnstile verification succeeds with valid token when turnstile is enabled on alumni registration', function () {
    $settings = AlumniSetting::current();
    $settings->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAATestSiteKey',
        'turnstile_secret_key' => '0x4AAAAAAATestSecretKey',
    ]);

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
    ]);

    $formData = [
        'name' => 'Sultan Mehmood',
        'age' => '28',
        'gender' => 'Male',
        'region' => 'Skardu',
        'language' => 'Balti',
        'current_occupation' => 'Lecturer',
        'graduation_year' => '2016',
        'current_city' => 'Skardu',
        'phone' => '+92 312 3456789',
        'email' => 'sultan@example.com',
        'field' => 'Social Sciences & Humanities',
        'volunteer_with_mff' => 'Yes',
        'publish_story_consent' => 'No',
        'cf-turnstile-response' => 'valid-human-token',
    ];

    $response = $this->post(route('alumni.register.submit'), $formData);
    $response->assertSessionHasNoErrors();
    $response->assertRedirect();
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('alumni_registrations', [
        'name' => 'Sultan Mehmood',
        'email' => 'sultan@example.com',
    ]);
});

test('registration aliases redirect to /alumni/register', function () {
    $this->get('/alumni-registration')->assertRedirect('/alumni/register');
    $this->get('/alumni-reg')->assertRedirect('/alumni/register');
});

test('alumni registration page renders custom registration breadcrumb image with fallback to default', function () {
    $settings = AlumniSetting::current();

    $this->get(route('alumni.register'))
        ->assertSuccessful()
        ->assertSee('images/bredcrum.jpg', false);

    $settings->update([
        'registration_breadcrumb_image' => 'https://example.com/custom-alumni-reg-banner.jpg',
    ]);

    expect($settings->fresh()->registration_breadcrumb_image_url)->toBe('https://example.com/custom-alumni-reg-banner.jpg');

    $this->get(route('alumni.register'))
        ->assertSuccessful()
        ->assertSee('https://example.com/custom-alumni-reg-banner.jpg');
});
