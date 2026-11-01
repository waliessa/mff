<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AboutPillar;
use Illuminate\Auth\Access\HandlesAuthorization;

class AboutPillarPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AboutPillar');
    }

    public function view(AuthUser $authUser, AboutPillar $aboutPillar): bool
    {
        return $authUser->can('View:AboutPillar');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AboutPillar');
    }

    public function update(AuthUser $authUser, AboutPillar $aboutPillar): bool
    {
        return $authUser->can('Update:AboutPillar');
    }

    public function delete(AuthUser $authUser, AboutPillar $aboutPillar): bool
    {
        return $authUser->can('Delete:AboutPillar');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:AboutPillar');
    }

    public function restore(AuthUser $authUser, AboutPillar $aboutPillar): bool
    {
        return $authUser->can('Restore:AboutPillar');
    }

    public function forceDelete(AuthUser $authUser, AboutPillar $aboutPillar): bool
    {
        return $authUser->can('ForceDelete:AboutPillar');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AboutPillar');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AboutPillar');
    }

    public function replicate(AuthUser $authUser, AboutPillar $aboutPillar): bool
    {
        return $authUser->can('Replicate:AboutPillar');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AboutPillar');
    }

}