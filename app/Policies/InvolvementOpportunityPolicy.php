<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\InvolvementOpportunity;
use Illuminate\Auth\Access\HandlesAuthorization;

class InvolvementOpportunityPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:InvolvementOpportunity');
    }

    public function view(AuthUser $authUser, InvolvementOpportunity $involvementOpportunity): bool
    {
        return $authUser->can('View:InvolvementOpportunity');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:InvolvementOpportunity');
    }

    public function update(AuthUser $authUser, InvolvementOpportunity $involvementOpportunity): bool
    {
        return $authUser->can('Update:InvolvementOpportunity');
    }

    public function delete(AuthUser $authUser, InvolvementOpportunity $involvementOpportunity): bool
    {
        return $authUser->can('Delete:InvolvementOpportunity');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:InvolvementOpportunity');
    }

    public function restore(AuthUser $authUser, InvolvementOpportunity $involvementOpportunity): bool
    {
        return $authUser->can('Restore:InvolvementOpportunity');
    }

    public function forceDelete(AuthUser $authUser, InvolvementOpportunity $involvementOpportunity): bool
    {
        return $authUser->can('ForceDelete:InvolvementOpportunity');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:InvolvementOpportunity');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:InvolvementOpportunity');
    }

    public function replicate(AuthUser $authUser, InvolvementOpportunity $involvementOpportunity): bool
    {
        return $authUser->can('Replicate:InvolvementOpportunity');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:InvolvementOpportunity');
    }

}