<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\VolunteerApplication;
use Illuminate\Auth\Access\HandlesAuthorization;

class VolunteerApplicationPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:VolunteerApplication');
    }

    public function view(AuthUser $authUser, VolunteerApplication $volunteerApplication): bool
    {
        return $authUser->can('View:VolunteerApplication');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:VolunteerApplication');
    }

    public function update(AuthUser $authUser, VolunteerApplication $volunteerApplication): bool
    {
        return $authUser->can('Update:VolunteerApplication');
    }

    public function delete(AuthUser $authUser, VolunteerApplication $volunteerApplication): bool
    {
        return $authUser->can('Delete:VolunteerApplication');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:VolunteerApplication');
    }

    public function restore(AuthUser $authUser, VolunteerApplication $volunteerApplication): bool
    {
        return $authUser->can('Restore:VolunteerApplication');
    }

    public function forceDelete(AuthUser $authUser, VolunteerApplication $volunteerApplication): bool
    {
        return $authUser->can('ForceDelete:VolunteerApplication');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:VolunteerApplication');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:VolunteerApplication');
    }

    public function replicate(AuthUser $authUser, VolunteerApplication $volunteerApplication): bool
    {
        return $authUser->can('Replicate:VolunteerApplication');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:VolunteerApplication');
    }

}