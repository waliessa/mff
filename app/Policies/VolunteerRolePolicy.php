<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\VolunteerRole;
use Illuminate\Auth\Access\HandlesAuthorization;

class VolunteerRolePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:VolunteerRole');
    }

    public function view(AuthUser $authUser, VolunteerRole $volunteerRole): bool
    {
        return $authUser->can('View:VolunteerRole');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:VolunteerRole');
    }

    public function update(AuthUser $authUser, VolunteerRole $volunteerRole): bool
    {
        return $authUser->can('Update:VolunteerRole');
    }

    public function delete(AuthUser $authUser, VolunteerRole $volunteerRole): bool
    {
        return $authUser->can('Delete:VolunteerRole');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:VolunteerRole');
    }

    public function restore(AuthUser $authUser, VolunteerRole $volunteerRole): bool
    {
        return $authUser->can('Restore:VolunteerRole');
    }

    public function forceDelete(AuthUser $authUser, VolunteerRole $volunteerRole): bool
    {
        return $authUser->can('ForceDelete:VolunteerRole');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:VolunteerRole');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:VolunteerRole');
    }

    public function replicate(AuthUser $authUser, VolunteerRole $volunteerRole): bool
    {
        return $authUser->can('Replicate:VolunteerRole');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:VolunteerRole');
    }

}