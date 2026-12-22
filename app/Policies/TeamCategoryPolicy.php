<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\TeamCategory;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class TeamCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TeamCategory') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, TeamCategory $teamCategory): bool
    {
        return $authUser->can('View:TeamCategory') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TeamCategory') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, TeamCategory $teamCategory): bool
    {
        return $authUser->can('Update:TeamCategory') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, TeamCategory $teamCategory): bool
    {
        return $authUser->can('Delete:TeamCategory') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:TeamCategory') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, TeamCategory $teamCategory): bool
    {
        return $authUser->can('Restore:TeamCategory') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, TeamCategory $teamCategory): bool
    {
        return $authUser->can('ForceDelete:TeamCategory') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
