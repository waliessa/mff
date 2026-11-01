<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LatestInsight;
use Illuminate\Auth\Access\HandlesAuthorization;

class LatestInsightPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LatestInsight');
    }

    public function view(AuthUser $authUser, LatestInsight $latestInsight): bool
    {
        return $authUser->can('View:LatestInsight');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LatestInsight');
    }

    public function update(AuthUser $authUser, LatestInsight $latestInsight): bool
    {
        return $authUser->can('Update:LatestInsight');
    }

    public function delete(AuthUser $authUser, LatestInsight $latestInsight): bool
    {
        return $authUser->can('Delete:LatestInsight');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LatestInsight');
    }

    public function restore(AuthUser $authUser, LatestInsight $latestInsight): bool
    {
        return $authUser->can('Restore:LatestInsight');
    }

    public function forceDelete(AuthUser $authUser, LatestInsight $latestInsight): bool
    {
        return $authUser->can('ForceDelete:LatestInsight');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:LatestInsight');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:LatestInsight');
    }

    public function replicate(AuthUser $authUser, LatestInsight $latestInsight): bool
    {
        return $authUser->can('Replicate:LatestInsight');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:LatestInsight');
    }

}