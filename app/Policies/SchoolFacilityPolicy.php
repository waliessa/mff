<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\SchoolFacility;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class SchoolFacilityPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SchoolFacility') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, SchoolFacility $schoolFacility): bool
    {
        return $authUser->can('View:SchoolFacility') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SchoolFacility') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, SchoolFacility $schoolFacility): bool
    {
        return $authUser->can('Update:SchoolFacility') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, SchoolFacility $schoolFacility): bool
    {
        return $authUser->can('Delete:SchoolFacility') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:SchoolFacility') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, SchoolFacility $schoolFacility): bool
    {
        return $authUser->can('Restore:SchoolFacility') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, SchoolFacility $schoolFacility): bool
    {
        return $authUser->can('ForceDelete:SchoolFacility') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:SchoolFacility') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:SchoolFacility') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function replicate(AuthUser $authUser, SchoolFacility $schoolFacility): bool
    {
        return $authUser->can('Replicate:SchoolFacility') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:SchoolFacility') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }
}
