<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AchievementAward;
use Illuminate\Auth\Access\HandlesAuthorization;

class AchievementAwardPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AchievementAward');
    }

    public function view(AuthUser $authUser, AchievementAward $achievementAward): bool
    {
        return $authUser->can('View:AchievementAward');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AchievementAward');
    }

    public function update(AuthUser $authUser, AchievementAward $achievementAward): bool
    {
        return $authUser->can('Update:AchievementAward');
    }

    public function delete(AuthUser $authUser, AchievementAward $achievementAward): bool
    {
        return $authUser->can('Delete:AchievementAward');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:AchievementAward');
    }

    public function restore(AuthUser $authUser, AchievementAward $achievementAward): bool
    {
        return $authUser->can('Restore:AchievementAward');
    }

    public function forceDelete(AuthUser $authUser, AchievementAward $achievementAward): bool
    {
        return $authUser->can('ForceDelete:AchievementAward');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AchievementAward');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AchievementAward');
    }

    public function replicate(AuthUser $authUser, AchievementAward $achievementAward): bool
    {
        return $authUser->can('Replicate:AchievementAward');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AchievementAward');
    }

}