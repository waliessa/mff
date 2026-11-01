<?php

use App\Filament\Resources\NewsletterSubscribers\Pages\ListNewsletterSubscribers;
use App\Models\NewsletterSubscriber;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    $this->admin = User::where('email', 'admin@example.com')->first();
});

test('homepage renders newsletter section as the last section', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('id="newsletter"', false);
    $response->assertSee('Stay Updated on Our Impact');
    $response->assertSee('placeholder="Enter your email"', false);
    $response->assertSee('Subscribe');
});

test('user can subscribe to newsletter with valid email', function () {
    $response = $this->post(route('newsletter.subscribe'), [
        'email' => 'inclusive-future@example.org',
    ]);

    $response->assertRedirect('/#newsletter');
    $response->assertSessionHas('newsletter_success');

    $this->assertDatabaseHas('newsletter_subscribers', [
        'email' => 'inclusive-future@example.org',
        'is_active' => true,
    ]);
});

test('subscription fails with invalid email format', function () {
    $response = $this->post(route('newsletter.subscribe'), [
        'email' => 'not-an-email',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertDatabaseEmpty('newsletter_subscribers');
});

test('subscribing existing email does not throw database error', function () {
    NewsletterSubscriber::create([
        'email' => 'repeat-supporter@example.org',
        'is_active' => true,
    ]);

    $response = $this->post(route('newsletter.subscribe'), [
        'email' => 'repeat-supporter@example.org',
    ]);

    $response->assertRedirect('/#newsletter');
    $response->assertSessionHas('newsletter_success');
    expect(NewsletterSubscriber::count())->toBe(1);
});

test('turnstile verification blocks invalid token when turnstile is enabled', function () {
    $settings = SiteSetting::first() ?? new SiteSetting;
    $settings->turnstile_enabled = true;
    $settings->turnstile_site_key = '0x4AAAAAAATestSiteKey';
    $settings->turnstile_secret_key = '0x4AAAAAAATestSecretKey';
    $settings->save();
    cache()->forget('site_settings');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false], 200),
    ]);

    $response = $this->post(route('newsletter.subscribe'), [
        'email' => 'bot-user@example.com',
        'cf-turnstile-response' => 'fake-failed-token',
    ]);

    $response->assertSessionHasErrors(['cf-turnstile-response']);
    $this->assertDatabaseEmpty('newsletter_subscribers');
});

test('turnstile verification succeeds with valid token when turnstile is enabled', function () {
    $settings = SiteSetting::first() ?? new SiteSetting;
    $settings->turnstile_enabled = true;
    $settings->turnstile_site_key = '0x4AAAAAAATestSiteKey';
    $settings->turnstile_secret_key = '0x4AAAAAAATestSecretKey';
    $settings->save();
    cache()->forget('site_settings');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
    ]);

    $response = $this->post(route('newsletter.subscribe'), [
        'email' => 'verified-human@example.com',
        'cf-turnstile-response' => 'valid-human-token',
    ]);

    $response->assertRedirect('/#newsletter');
    $response->assertSessionHas('newsletter_success');

    $this->assertDatabaseHas('newsletter_subscribers', [
        'email' => 'verified-human@example.com',
    ]);
});

test('admin can access filament subscribers list page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListNewsletterSubscribers::class)
        ->assertSuccessful();
});

test('admin can configure newsletter and turnstile settings via action', function () {
    $this->actingAs($this->admin);

    Livewire::test(ListNewsletterSubscribers::class)
        ->callAction('configure_section', [
            'newsletter_title' => 'Get Inclusive Education News',
            'newsletter_subtitle' => 'Join our global monthly dispatch.',
            'newsletter_button_label' => 'Join Community',
            'newsletter_is_active' => true,
            'turnstile_enabled' => true,
            'turnstile_site_key' => '0x4AAAAAAASiteKey123',
            'turnstile_secret_key' => '0x4AAAAAAASecretKey123',
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('site_settings', [
        'newsletter_title' => 'Get Inclusive Education News',
        'newsletter_button_label' => 'Join Community',
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAASiteKey123',
    ]);
});
