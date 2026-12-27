<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Filament\Facades\Filament;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('users table has picture column', function () {
    expect(Schema::hasColumn('users', 'picture'))->toBeTrue();
});

test('user model implements HasAvatar contract', function () {
    $user = User::factory()->make();

    expect($user)->toBeInstanceOf(HasAvatar::class);
});

test('user model returns null for filament avatar when picture is not set', function () {
    $user = User::factory()->create(['picture' => null]);

    expect($user->getFilamentAvatarUrl())->toBeNull()
        ->and(Filament::getUserAvatarUrl($user))->toContain('ui-avatars.com')
        ->and($user->avatar_url)->toContain('ui-avatars.com');
});

test('user model returns storage url when picture is set to storage path', function () {
    Storage::fake('public');

    $user = User::factory()->create(['picture' => 'users/avatars/custom-avatar.jpg']);

    $rawUrl = Storage::disk('public')->url('users/avatars/custom-avatar.jpg');
    $fullUrl = url($rawUrl);

    expect($user->getFilamentAvatarUrl())->toBe($rawUrl)
        ->and(Filament::getUserAvatarUrl($user))->toBe($fullUrl)
        ->and($user->avatar_url)->toBe($fullUrl);
});

test('user model handles absolute urls for picture attribute', function () {
    $externalUrl = 'https://example.com/photos/avatar.png';
    $user = User::factory()->create(['picture' => $externalUrl]);

    expect($user->getFilamentAvatarUrl())->toBe($externalUrl)
        ->and(Filament::getUserAvatarUrl($user))->toBe($externalUrl)
        ->and($user->avatar_url)->toBe($externalUrl);
});

test('authenticated user can view profile page with avatar edit component', function () {
    $user = User::factory()->create([
        'is_active' => true,
        'picture' => 'users/avatars/test-profile.jpg',
    ]);
    $user->assignRole('Super Admin');

    $response = $this->actingAs($user)->get('/cms_admin_access/profile');

    $response->assertOk();
});

test('authenticated super admin can view users list page with avatar column', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Super Admin');

    User::factory()->create([
        'name' => 'Avatar Test User',
        'picture' => 'users/avatars/user-pic.jpg',
    ]);

    $response = $this->actingAs($admin)->get('/cms_admin_access/users');

    $response->assertOk()
        ->assertSee('Avatar Test User');
});

test('authenticated super admin can access user create page with picture field', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Super Admin');

    $response = $this->actingAs($admin)->get('/cms_admin_access/users/create');

    $response->assertOk();
});

test('authenticated super admin can access user edit and view pages with smart layout', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Super Admin');

    $user = User::factory()->create([
        'name' => 'Smart Layout User',
        'is_active' => true,
        'picture' => 'users/avatars/smart-user.jpg',
    ]);

    $editResponse = $this->actingAs($admin)->get("/cms_admin_access/users/{$user->id}/edit");
    $editResponse->assertOk()
        ->assertSee('User Details')
        ->assertSee('Profile Picture')
        ->assertSee('Account Status');

    $viewResponse = $this->actingAs($admin)->get("/cms_admin_access/users/{$user->id}");
    $viewResponse->assertOk()
        ->assertSee('User Details')
        ->assertSee('Profile Picture')
        ->assertSee('Account Status');
});

test('welcome page does not expose authenticated user details or dashboard', function () {
    $user = User::factory()->create([
        'name' => 'John Doe',
        'is_active' => true,
        'picture' => 'users/avatars/johndoe.png',
    ]);

    $response = $this->actingAs($user)->get('/');

    $response->assertOk()
        ->assertDontSee('Dashboard')
        ->assertDontSee('John Doe');
});
