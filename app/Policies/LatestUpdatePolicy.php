<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LatestUpdate;
use Illuminate\Auth\Access\HandlesAuthorization;

class LatestUpdatePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LatestUpdate');
    }

    public function view(AuthUser $authUser, LatestUpdate $latestUpdate): bool
    {
        return $authUser->can('View:LatestUpdate');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LatestUpdate');
    }

    public function update(AuthUser $authUser, LatestUpdate $latestUpdate): bool
    {
        return $authUser->can('Update:LatestUpdate');
    }

    public function delete(AuthUser $authUser, LatestUpdate $latestUpdate): bool
    {
        return $authUser->can('Delete:LatestUpdate');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LatestUpdate');
    }

    public function restore(AuthUser $authUser, LatestUpdate $latestUpdate): bool
    {
        return $authUser->can('Restore:LatestUpdate');
    }

    public function forceDelete(AuthUser $authUser, LatestUpdate $latestUpdate): bool
    {
        return $authUser->can('ForceDelete:LatestUpdate');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:LatestUpdate');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:LatestUpdate');
    }

    public function replicate(AuthUser $authUser, LatestUpdate $latestUpdate): bool
    {
        return $authUser->can('Replicate:LatestUpdate');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:LatestUpdate');
    }

}