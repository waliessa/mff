<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class UserPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('view_users') || $authUser->can('ViewAny:User');
    }

    public function view(AuthUser $authUser, ?User $model = null): bool
    {
        return $authUser->can('view_users') || $authUser->can('View:User');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('create_users') || $authUser->can('Create:User');
    }

    public function update(AuthUser $authUser, ?User $model = null): bool
    {
        if ($model && $model->hasRole('Super Admin') && ! $authUser->hasRole('Super Admin')) {
            return false;
        }

        return $authUser->can('edit_users') || $authUser->can('Update:User');
    }

    public function delete(AuthUser $authUser, ?User $model = null): bool
    {
        if ($model && $authUser->id === $model->id) {
            return false;
        }

        if ($model && $model->hasRole('Super Admin')) {
            return false;
        }

        return $authUser->can('delete_users') || $authUser->can('Delete:User');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:User');
    }

    public function restore(AuthUser $authUser): bool
    {
        return $authUser->can('Restore:User');
    }

    public function forceDelete(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDelete:User');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:User');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:User');
    }

    public function replicate(AuthUser $authUser): bool
    {
        return $authUser->can('Replicate:User');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:User');
    }
}
