<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\HistoryMilestone;
use Illuminate\Auth\Access\HandlesAuthorization;

class HistoryMilestonePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:HistoryMilestone');
    }

    public function view(AuthUser $authUser, HistoryMilestone $historyMilestone): bool
    {
        return $authUser->can('View:HistoryMilestone');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:HistoryMilestone');
    }

    public function update(AuthUser $authUser, HistoryMilestone $historyMilestone): bool
    {
        return $authUser->can('Update:HistoryMilestone');
    }

    public function delete(AuthUser $authUser, HistoryMilestone $historyMilestone): bool
    {
        return $authUser->can('Delete:HistoryMilestone');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:HistoryMilestone');
    }

    public function restore(AuthUser $authUser, HistoryMilestone $historyMilestone): bool
    {
        return $authUser->can('Restore:HistoryMilestone');
    }

    public function forceDelete(AuthUser $authUser, HistoryMilestone $historyMilestone): bool
    {
        return $authUser->can('ForceDelete:HistoryMilestone');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:HistoryMilestone');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:HistoryMilestone');
    }

    public function replicate(AuthUser $authUser, HistoryMilestone $historyMilestone): bool
    {
        return $authUser->can('Replicate:HistoryMilestone');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:HistoryMilestone');
    }

}