<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\OrganogramNode;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrganogramNodePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:OrganogramNode');
    }

    public function view(AuthUser $authUser, OrganogramNode $organogramNode): bool
    {
        return $authUser->can('View:OrganogramNode');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:OrganogramNode');
    }

    public function update(AuthUser $authUser, OrganogramNode $organogramNode): bool
    {
        return $authUser->can('Update:OrganogramNode');
    }

    public function delete(AuthUser $authUser, OrganogramNode $organogramNode): bool
    {
        return $authUser->can('Delete:OrganogramNode');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:OrganogramNode');
    }

    public function restore(AuthUser $authUser, OrganogramNode $organogramNode): bool
    {
        return $authUser->can('Restore:OrganogramNode');
    }

    public function forceDelete(AuthUser $authUser, OrganogramNode $organogramNode): bool
    {
        return $authUser->can('ForceDelete:OrganogramNode');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:OrganogramNode');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:OrganogramNode');
    }

    public function replicate(AuthUser $authUser, OrganogramNode $organogramNode): bool
    {
        return $authUser->can('Replicate:OrganogramNode');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:OrganogramNode');
    }

}