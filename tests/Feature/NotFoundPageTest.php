<?php

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('non-existent route returns 404 status and renders custom branded error page', function () {
    $response = $this->get('/this-page-does-not-exist-at-all-404');

    $response->assertStatus(404)
        ->assertSee('404')
        ->assertSee('Page Not Found')
        ->assertSee("Oops! We Can't Find That Page", false)
        ->assertSee('Lost Your Way Around Our Campus?')
        ->assertSee('Back to Homepage')
        ->assertSee('Support Our Cause')
        ->assertSee('Contact Office')
        ->assertSee('Inclusive Education &amp; Programs', false)
        ->assertSee('Annual Reports &amp; Financials', false)
        ->assertSee('Downloads &amp; Forms', false)
        ->assertSee('Campus &amp; Therapy Facilities', false)
        ->assertSee('Direct Helpline')
        ->assertSee('Mehnaz Fatima Foundation Logo');
});

test('404 page dynamically reflects custom site settings', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'school_name' => 'Mehnaz Fatima Special School',
        'phone' => '+92-5811-999888',
        'email' => 'support@mff-test.org',
    ]);

    $response = $this->get('/another-missing-path-xyz');

    $response->assertStatus(404)
        ->assertSee('Mehnaz Fatima Special School')
        ->assertSee('+92-5811-999888');
});
