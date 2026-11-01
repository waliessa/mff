<?php

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);
});

test('super admin has unrestricted gate access via Gate::before', function () {
    $superAdmin = User::factory()->create(['is_active' => true]);
    $superAdmin->assignRole('Super Admin');

    expect(Gate::forUser($superAdmin)->allows('view_users'))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('create_users'))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('delete_users'))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('manage_settings'))->toBeTrue()
        ->and(Gate::forUser($superAdmin)->allows('non_existent_ability'))->toBeTrue();
});

test('regular user only possesses assigned permissions', function () {
    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole('User');

    expect(Gate::forUser($user)->allows('view_records'))->toBeTrue()
        ->and(Gate::forUser($user)->allows('create_records'))->toBeFalse()
        ->and(Gate::forUser($user)->allows('delete_users'))->toBeFalse()
        ->and(Gate::forUser($user)->allows('access_admin_panel'))->toBeFalse();
});

test('manager role possesses correct subset of permissions', function () {
    $manager = User::factory()->create(['is_active' => true]);
    $manager->assignRole('Manager');

    expect(Gate::forUser($manager)->allows('access_admin_panel'))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('view_users'))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('edit_users'))->toBeTrue()
        ->and(Gate::forUser($manager)->allows('create_users'))->toBeFalse()
        ->and(Gate::forUser($manager)->allows('delete_users'))->toBeFalse();
});

test('multiple roles can be assigned to a single user and combine their permissions', function () {
    $staff = User::factory()->create(['is_active' => true]);
    $staff->assignRole(['Manager', 'Editor']);

    expect($staff->hasRole('Manager'))->toBeTrue()
        ->and($staff->hasRole('Editor'))->toBeTrue()
        ->and(Gate::forUser($staff)->allows('view_users'))->toBeTrue()
        ->and(Gate::forUser($staff)->allows('create_records'))->toBeTrue();
});

test('users cannot delete their own account', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Admin');

    expect(Gate::forUser($admin)->allows('delete', $admin))->toBeFalse();
});

test('non super admin users cannot delete or edit a super admin account', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Admin');

    $superAdmin = User::factory()->create(['is_active' => true]);
    $superAdmin->assignRole('Super Admin');

    expect(Gate::forUser($admin)->allows('update', $superAdmin))->toBeFalse()
        ->and(Gate::forUser($admin)->allows('delete', $superAdmin))->toBeFalse();
});

test('super admin role cannot be deleted', function () {
    $superAdminRole = Role::findByName('Super Admin', 'web');
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Admin');

    expect(Gate::forUser($admin)->allows('delete', $superAdminRole))->toBeFalse();
});

test('custom roles can be created, updated, and deleted by authorized users', function () {
    $admin = User::factory()->create(['is_active' => true]);
    $admin->assignRole('Admin');

    expect(Gate::forUser($admin)->allows('create', Role::class))->toBeTrue();

    $customRole = Role::create(['name' => 'Support Agent', 'guard_name' => 'web']);
    expect(Gate::forUser($admin)->allows('update', $customRole))->toBeTrue()
        ->and(Gate::forUser($admin)->allows('delete', $customRole))->toBeTrue();
});
