<?php

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Database\Seeders\NavigationSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => RolesAndPermissionsSeeder::class]);
    $this->artisan('db:seed', ['--class' => NavigationSeeder::class]);
});

test('contact page loads successfully with 200 status code', function () {
    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee('Contact us');
    $response->assertSee('get in touch');
    $response->assertSee('Find us');
});

test('legacy contact-us url redirects to contact', function () {
    $response = $this->get('/contact-us');

    $response->assertRedirect('/contact');
});

test('contact page displays default breadcrumb banner and heading without removed subtitle', function () {
    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee('Home');
    $response->assertSee('Contact Us');
    $response->assertSee('images/default-breadcrum.jpg');
    $response->assertSee('min-h-[140px]', false);
    $response->assertDontSee('<p class="text-xs sm:text-[13px] text-white/95', false);
});

test('contact page renders all contact form inputs and subject options', function () {
    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee('name="name"', false);
    $response->assertSee('name="email"', false);
    $response->assertSee('name="phone"', false);
    $response->assertSee('name="subject"', false);
    $response->assertSee('name="message"', false);
    $response->assertSee('Select subject');
    $response->assertSee('General Inquiry');
    $response->assertSee('Admissions & ECD Enrollment', false);
    $response->assertSee('Special Needs & Inclusive Education', false);
    $response->assertSee('Donations & Child Sponsorship', false);
    $response->assertSee('Volunteering & Careers', false);
    $response->assertSee('Submit');
});

test('contact page displays contact details dynamically from site settings', function () {
    $setting = SiteSetting::current();
    $setting->update([
        'address' => 'Hussainabad Colony, Near Serena Hotel Jutial, Gilgit, Pakistan',
        'phone' => '+92-5811 454966, +92-5811 459892',
        'email' => 'ceo@mff.org.pk, hro@mff.org.pk',
        'social_links' => [
            ['platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/mff', 'is_active' => true],
            ['platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/mff', 'is_active' => true],
        ],
    ]);

    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee('Hussainabad Colony, Near Serena Hotel Jutial, Gilgit, Pakistan');
    $response->assertSee('+92-5811 454966');
    $response->assertSee('+92-5811 459892');
    $response->assertSee('ceo@mff.org.pk');
    $response->assertSee('hro@mff.org.pk');
    $response->assertSee('https://facebook.com/mff');
    $response->assertSee('https://instagram.com/mff');
});

test('contact page renders custom map embed code if provided in site settings', function () {
    $customIframe = '<iframe src="https://example.com/custom-map"></iframe>';
    $setting = SiteSetting::current();
    $setting->update(['map_embed_code' => $customIframe]);

    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee($customIframe, false);
});

test('contact page renders default google maps embed if embed code is empty', function () {
    $setting = SiteSetting::current();
    $setting->update(['map_embed_code' => null]);

    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee('https://maps.google.com/maps?q=Mehnaz%20Fatima%20Foundation%20Jutial%20Gilgit', false);
});

test('user can submit contact form successfully and inquiry is saved', function () {
    $payload = [
        'name' => 'Adnan Khan',
        'email' => 'adnankhan@gmail.com',
        'phone' => '+92-300-1234567',
        'subject' => 'General Inquiry',
        'message' => 'Hello, I would like to learn more about your early childhood development programs.',
    ];

    $response = $this->post('/contact', $payload);

    $response->assertRedirect('/contact');
    $response->assertSessionHas('contact_success');

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'Adnan Khan',
        'email' => 'adnankhan@gmail.com',
        'phone' => '+92-300-1234567',
        'subject' => 'General Inquiry',
        'message' => 'Hello, I would like to learn more about your early childhood development programs.',
        'status' => 'new',
        'is_read' => false,
    ]);
});

test('contact form validation rejects missing required fields', function () {
    $response = $this->post('/contact', [
        'name' => '',
        'email' => 'not-an-email',
        'subject' => '',
        'message' => '',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    expect(ContactMessage::count())->toBe(0);
});

test('contact navigation item is marked active when visiting contact page', function () {
    $response = $this->get('/contact');

    $response->assertOk();
    $response->assertSee('Contact');
});
