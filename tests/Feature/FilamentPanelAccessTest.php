<?php

use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('unauthenticated guests are redirected to admin login', function () {
    $response = $this->get('/admin');

    $response->assertRedirect('/admin/login');
});

test('admin login page responds with 200 and renders split layout', function () {
    $response = $this->get('/admin/login');

    $response->assertOk()
        ->assertSee('Fatima Foundation')
        ->assertSee('Sign in to your account')
        ->assertSee('images/auth-bg.jpg')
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
        ->assertRedirect('/admin');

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

    $response = $this->actingAs($user)->get('/admin');

    $response->assertOk();
});

test('manager with access_admin_panel permission can access admin dashboard', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('Manager');

    $response = $this->actingAs($user)->get('/admin');

    $response->assertOk();
});

test('regular user without panel permission is denied access', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('User');

    $response = $this->actingAs($user)->get('/admin');

    $response->assertForbidden();
});

test('deactivated user cannot access admin panel even with super admin role', function () {
    $user = User::factory()->create([
        'is_active' => false,
    ]);
    $user->assignRole('Super Admin');

    $response = $this->actingAs($user)->get('/admin');

    $response->assertForbidden();
});

test('user with only User role cannot access users or roles resources', function () {
    $user = User::factory()->create([
        'is_active' => true,
    ]);
    $user->assignRole('User');
    $user->givePermissionTo('access_admin_panel');

    // Can access dashboard
    $this->actingAs($user)->get('/admin')->assertOk();

    // Cannot access User management
    $this->actingAs($user)->get('/admin/users')->assertForbidden();

    // Cannot access Role management
    $this->actingAs($user)->get('/admin/roles')->assertForbidden();

    // Cannot access Permission management
    $this->actingAs($user)->get('/admin/permissions')->assertForbidden();
});
