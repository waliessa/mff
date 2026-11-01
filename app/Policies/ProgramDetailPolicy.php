<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ProgramDetail;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProgramDetailPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ProgramDetail');
    }

    public function view(AuthUser $authUser, ProgramDetail $programDetail): bool
    {
        return $authUser->can('View:ProgramDetail');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ProgramDetail');
    }

    public function update(AuthUser $authUser, ProgramDetail $programDetail): bool
    {
        return $authUser->can('Update:ProgramDetail');
    }

    public function delete(AuthUser $authUser, ProgramDetail $programDetail): bool
    {
        return $authUser->can('Delete:ProgramDetail');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:ProgramDetail');
    }

    public function restore(AuthUser $authUser, ProgramDetail $programDetail): bool
    {
        return $authUser->can('Restore:ProgramDetail');
    }

    public function forceDelete(AuthUser $authUser, ProgramDetail $programDetail): bool
    {
        return $authUser->can('ForceDelete:ProgramDetail');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:ProgramDetail');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:ProgramDetail');
    }

    public function replicate(AuthUser $authUser, ProgramDetail $programDetail): bool
    {
        return $authUser->can('Replicate:ProgramDetail');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:ProgramDetail');
    }

}