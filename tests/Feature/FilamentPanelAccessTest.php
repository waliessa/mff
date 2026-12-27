<?php

use App\Filament\Pages\Auth\Login;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('unauthenticated guests are redirected to admin login', function () {
    $response = $this->get('/cms_admin_access');

    $response->assertRedirect('/cms_admin_access/login');
});

test('admin login page responds with 200 and renders split layout', function () {
    $response = $this->get('/cms_admin_access/login');

    $response->assertOk()
        ->assertSee('Fatima Foundation')
        ->assertSee('Sign in to your account')
        ->assertSee('images/default-image.jpg')
        ->assertSee('Back to website');
});

test('users can authenticate via login page', function () {
    $user = User::factory()->create([
        'email' => 'testadmin@example.com',
        'password' => bcrypt('secret123'),
        'is_active' => true,
    ]);
    $user->assignRole('Super Admin');

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'testadmin@example.com',
            'password' => 'secret123',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertRedirect('/cms_admin_access');

    $this->assertAuthenticatedAs($user);
});

test('deactivated user receives informative error on login attempt', function () {
    $user = User::factory()->create([
        'email' => 'deactivated@example.com',
        'password' => bcrypt('secret123'),
        'is_active' => false,
    ]);
    $user->assignRole('Super Admin');

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'deactivated@example.com',
            'password' => 'secret123',
        ])
        ->call('authenticate')
        ->assertHasFormErrors(['email' => 'This account has been deactivated. Please contact an administrator.']);

    $this->assertGuest();
});

test('super admin can access the admin dashboard', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('Super Admin');

    $response = $this->actingAs($user)->get('/cms_admin_access');

    $response->assertOk();
});

test('manager with access_admin_panel permission can access admin dashboard', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('Manager');

    $response = $this->actingAs($user)->get('/cms_admin_access');

    $response->assertOk();
});

test('regular user without panel permission is denied access', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('User');

    $response = $this->actingAs($user)->get('/cms_admin_access');

    $response->assertForbidden();
});

test('deactivated user cannot access admin panel even with super admin role', function () {
    $user = User::factory()->create([
        'is_active' => false,
    ]);
    $user->assignRole('Super Admin');

    $response = $this->actingAs($user)->get('/cms_admin_access');

    $response->assertForbidden();
});

test('user with only User role cannot access users or roles resources', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('User');
    $user->givePermissionTo('access_admin_panel');

    // Can access dashboard
    $this->actingAs($user)->get('/cms_admin_access')->assertOk();

    // Cannot access User management
    $this->actingAs($user)->get('/cms_admin_access/users')->assertForbidden();

    // Cannot access Role management
    $this->actingAs($user)->get('/cms_admin_access/roles')->assertForbidden();

    // Cannot access Permission management
    $this->actingAs($user)->get('/cms_admin_access/permissions')->assertForbidden();
});

test('admin login renders and enforces turnstile from website settings on live domain', function () {
    SiteSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_ADMIN_SITE_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_ADMIN_SECRET_KEY',
    ]);
    cache()->forget('site_settings');

    $user = User::factory()->create([
        'email' => 'turnstileadmin@example.com',
        'password' => bcrypt('secret123'),
        'is_active' => true,
    ]);
    $user->assignRole('Super Admin');

    // Renders Turnstile script & widget when enabled
    $this->get('https://mff.org.pk/cms_admin_access/login')
        ->assertOk()
        ->assertSee('https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit', false)
        ->assertSee('0x4AAAAAA_ADMIN_SITE_KEY', false);

    // Blocks login without token and dispatches widget reset
    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'turnstileadmin@example.com',
            'password' => 'secret123',
        ])
        ->call('authenticate')
        ->assertHasErrors(['turnstileToken'])
        ->assertDispatched('reset-turnstile');

    $this->assertGuest();

    // First call rejects invalid token, second call accepts valid token
    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
            ->push(['success' => false], 200)
            ->push(['success' => true], 200),
    ]);

    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'turnstileadmin@example.com',
            'password' => 'secret123',
        ])
        ->set('turnstileToken', 'invalid-bot-token')
        ->call('authenticate')
        ->assertHasErrors(['turnstileToken'])
        ->assertDispatched('reset-turnstile');

    $this->assertGuest();

    // Allows login when Cloudflare verifies token
    Livewire::test(Login::class)
        ->fillForm([
            'email' => 'turnstileadmin@example.com',
            'password' => 'secret123',
        ])
        ->set('turnstileToken', 'valid-human-token')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect('/cms_admin_access');

    $this->assertAuthenticatedAs($user);
});

test('admin login skips turnstile on local environment even when enabled in website settings', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);

    SiteSetting::current()->update([
        'turnstile_enabled' => true,
        'turnstile_site_key' => '0x4AAAAAA_ADMIN_SITE_KEY',
        'turnstile_secret_key' => '0x4AAAAAA_ADMIN_SECRET_KEY',
    ]);
    cache()->forget('site_settings');

    app()->detectEnvironment(fn () => 'local');

    $this->get('/cms_admin_access/login')
        ->assertOk()
        ->assertDontSee('https://challenges.cloudflare.com/turnstile/v0/api.js', false)
        ->assertDontSee('0x4AAAAAA_ADMIN_SITE_KEY', false);

    $user = User::factory()->create([
        'email' => 'localadmin@example.com',
        'password' => bcrypt('secret123'),
        'is_active' => true,
    ]);
    $user->assignRole('Super Admin');

    Http::fake();

    Livewire::test(Login::class)
        ->set('data.email', 'localadmin@example.com')
        ->set('data.password', 'secret123')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect('/cms_admin_access');

    Http::assertNothingSent();
    $this->assertAuthenticatedAs($user);
});
