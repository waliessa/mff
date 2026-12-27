<?php

use App\Filament\Pages\ManageSettings;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->admin = User::factory()->create([
        'email' => 'admin@mehnazfatima.org',
        'is_active' => true,
    ]);
    $this->admin->assignRole('Super Admin');
});

test('site settings singleton provides default values', function () {
    $settings = SiteSetting::current();

    expect($settings)->toBeInstanceOf(SiteSetting::class)
        ->and($settings->school_name)->toBe('Mehnaz Fatima Foundation')
        ->and($settings->phone)->toBe('+92 (5811) 455-200')
        ->and($settings->email)->toBe('info@mehnazfatima.org')
        ->and($settings->impact_title)->toBe('Our Impact')
        ->and($settings->impact_metrics)->toBeArray()
        ->and(count($settings->impact_metrics))->toBe(6)
        ->and($settings->turnstile_enabled)->toBeFalse();
});

test('admin can access website settings page and see setting tabs', function () {
    $this->actingAs($this->admin);

    $response = $this->get('/cms_admin_access/settings');

    $response->assertOk()
        ->assertSee('Manage Settings')
        ->assertSee('General')
        ->assertSee('Contact')
        ->assertSee('Social')
        ->assertSee('Integrations')
        ->assertSee('Name of School')
        ->assertSee('Save Settings');
});

test('admin can update settings via livewire manage settings page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageSettings::class)
        ->fillForm([
            'school_name' => 'Mehnaz Fatima Educational Foundation',
            'school_tagline' => 'Nurturing Potential & Inclusion',
            'phone' => '+92 5811 960937',
            'email' => 'csc@kiu.edu.pk',
            'address' => 'China Study Centre, Karakoram International University, Gilgit 15100',
            'office_hours' => 'Mon – Fri 8:00 AM – 4:00 PM',
            'turnstile_enabled' => true,
            'turnstile_site_key' => '0x4AAAAAAATestKey',
            'turnstile_secret_key' => '0x4AAAAAAATestSecret',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('site_settings', [
        'school_name' => 'Mehnaz Fatima Educational Foundation',
        'phone' => '+92 5811 960937',
        'email' => 'csc@kiu.edu.pk',
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAAATestKey',
    ]);

    expect(SiteSetting::current()->school_name)->toBe('Mehnaz Fatima Educational Foundation')
        ->and(SiteSetting::current()->phone)->toBe('+92 5811 960937');
});

test('frontend displays dynamic settings from site_settings', function () {
    $settings = SiteSetting::current();
    $settings->update([
        'school_name' => 'Custom Academy of Gilgit',
        'school_tagline' => 'Excellence in Special Needs Education',
        'phone' => '+92 5811 999888',
        'email' => 'hello@customacademy.org',
        'address' => 'Custom Address in Gilgit, 15100',
        'office_hours' => 'Mon – Sat 9:00 AM – 2:00 PM',
        'impact_title' => 'Real Community Impact',
        'impact_metrics' => [
            ['title' => 'Classrooms Built', 'value' => '42', 'description' => 'Inclusive safe spaces', 'icon' => 'building', 'color' => 'orange', 'is_active' => true],
        ],
    ]);

    $response = $this->get('/');

    $response->assertOk()
        ->assertSee('Custom Academy of Gilgit')
        ->assertSee('Excellence in Special Needs Education')
        ->assertSee('+92 5811 999888')
        ->assertSee('hello@customacademy.org')
        ->assertSee('Custom Address in Gilgit, 15100')
        ->assertSee('Mon – Sat 9:00 AM – 2:00 PM')
        ->assertSee('Real Community Impact')
        ->assertSee('Classrooms Built')
        ->assertSee('42')
        ->assertSee('Inclusive safe spaces');
});

test('favicon url returns uploaded favicon url or falls back gracefully', function () {
    $settings = SiteSetting::current();

    // Default fallback
    $settings->update(['favicon' => null, 'logo' => null]);
    expect($settings->favicon_url)->toBe(asset('images/logo.png'));

    // Custom favicon
    $settings->update(['favicon' => 'settings/custom-favicon.png']);
    expect($settings->favicon_url)->toContain('settings/custom-favicon.png');
});

test('admin can see favicon upload field in website settings page', function () {
    $this->actingAs($this->admin);

    Livewire::test(ManageSettings::class)
        ->assertSuccessful()
        ->assertSee('Browser Favicon');
});

test('frontend pages render dynamic favicon from site settings', function () {
    $settings = SiteSetting::current();
    $settings->update(['favicon' => 'settings/brand-icon.ico']);

    $this->get('/')
        ->assertOk()
        ->assertSee('settings/brand-icon.ico');

    $this->get('/contact')
        ->assertOk()
        ->assertSee('settings/brand-icon.ico');
});
