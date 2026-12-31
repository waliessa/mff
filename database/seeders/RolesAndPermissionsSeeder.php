<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define granular permissions
        $permissions = [
            // Admin Panel Access
            'access_admin_panel',

            // User Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',

            // Role Management
            'view_roles',
            'create_roles',
            'edit_roles',
            'delete_roles',

            // Permission Management
            'view_permissions',
            'create_permissions',
            'edit_permissions',
            'delete_permissions',

            // Record Management
            'view_records',
            'create_records',
            'edit_records',
            'delete_records',

            // Settings Management
            'manage_settings',

            // Trainings & Professional Development Management
            'ViewAny:Training',
            'View:Training',
            'Create:Training',
            'Update:Training',
            'Delete:Training',
            'DeleteAny:Training',
            'Restore:Training',
            'ForceDelete:Training',
            'ForceDeleteAny:Training',
            'RestoreAny:Training',
            'Replicate:Training',
            'Reorder:Training',
            'View:ManageTrainingPage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // 2. Define default roles and their permissions
        $rolePermissions = [
            'Super Admin' => $permissions,
            'Admin' => [
                'access_admin_panel',
                'view_users',
                'create_users',
                'edit_users',
                'delete_users',
                'view_roles',
                'create_roles',
                'edit_roles',
                'delete_roles',
                'view_permissions',
                'view_records',
                'create_records',
                'edit_records',
                'delete_records',
                'manage_settings',
                'ViewAny:Training',
                'View:Training',
                'Create:Training',
                'Update:Training',
                'Delete:Training',
                'DeleteAny:Training',
                'Restore:Training',
                'ForceDelete:Training',
                'ForceDeleteAny:Training',
                'RestoreAny:Training',
                'Replicate:Training',
                'Reorder:Training',
                'View:ManageTrainingPage',
            ],
            'Manager' => [
                'access_admin_panel',
                'view_users',
                'edit_users',
                'view_roles',
                'view_records',
                'create_records',
                'edit_records',
                'delete_records',
                'ViewAny:Training',
                'View:Training',
                'Create:Training',
                'Update:Training',
                'Delete:Training',
                'View:ManageTrainingPage',
            ],
            'Editor' => [
                'access_admin_panel',
                'view_records',
                'create_records',
                'edit_records',
                'ViewAny:Training',
                'View:Training',
                'Create:Training',
                'Update:Training',
            ],
            'User' => [
                'view_records',
            ],
        ];

        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }

        // 3. Create default Super Admin user if not present
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (! $admin->hasRole('Super Admin')) {
            $admin->assignRole('Super Admin');
        }
    }
}
