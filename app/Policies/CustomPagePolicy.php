<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CustomPage;
use Illuminate\Auth\Access\HandlesAuthorization;

class CustomPagePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CustomPage');
    }

    public function view(AuthUser $authUser, CustomPage $customPage): bool
    {
        return $authUser->can('View:CustomPage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CustomPage');
    }

    public function update(AuthUser $authUser, CustomPage $customPage): bool
    {
        return $authUser->can('Update:CustomPage');
    }

    public function delete(AuthUser $authUser, CustomPage $customPage): bool
    {
        return $authUser->can('Delete:CustomPage');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CustomPage');
    }

    public function restore(AuthUser $authUser, CustomPage $customPage): bool
    {
        return $authUser->can('Restore:CustomPage');
    }

    public function forceDelete(AuthUser $authUser, CustomPage $customPage): bool
    {
        return $authUser->can('ForceDelete:CustomPage');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CustomPage');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CustomPage');
    }

    public function replicate(AuthUser $authUser, CustomPage $customPage): bool
    {
        return $authUser->can('Replicate:CustomPage');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CustomPage');
    }

}