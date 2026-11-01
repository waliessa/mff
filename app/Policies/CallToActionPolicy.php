<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\CallToAction;
use Illuminate\Auth\Access\HandlesAuthorization;

class CallToActionPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:CallToAction');
    }

    public function view(AuthUser $authUser, CallToAction $callToAction): bool
    {
        return $authUser->can('View:CallToAction');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:CallToAction');
    }

    public function update(AuthUser $authUser, CallToAction $callToAction): bool
    {
        return $authUser->can('Update:CallToAction');
    }

    public function delete(AuthUser $authUser, CallToAction $callToAction): bool
    {
        return $authUser->can('Delete:CallToAction');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:CallToAction');
    }

    public function restore(AuthUser $authUser, CallToAction $callToAction): bool
    {
        return $authUser->can('Restore:CallToAction');
    }

    public function forceDelete(AuthUser $authUser, CallToAction $callToAction): bool
    {
        return $authUser->can('ForceDelete:CallToAction');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:CallToAction');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:CallToAction');
    }

    public function replicate(AuthUser $authUser, CallToAction $callToAction): bool
    {
        return $authUser->can('Replicate:CallToAction');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:CallToAction');
    }

}