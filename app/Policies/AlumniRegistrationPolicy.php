<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AlumniRegistration;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class AlumniRegistrationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AlumniRegistration') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, AlumniRegistration $alumniRegistration): bool
    {
        return $authUser->can('View:AlumniRegistration') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AlumniRegistration') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, AlumniRegistration $alumniRegistration): bool
    {
        return $authUser->can('Update:AlumniRegistration') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, AlumniRegistration $alumniRegistration): bool
    {
        return $authUser->can('Delete:AlumniRegistration') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:AlumniRegistration') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, AlumniRegistration $alumniRegistration): bool
    {
        return $authUser->can('Restore:AlumniRegistration') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, AlumniRegistration $alumniRegistration): bool
    {
        return $authUser->can('ForceDelete:AlumniRegistration') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
