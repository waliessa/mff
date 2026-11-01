<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AnnualReport;
use Illuminate\Auth\Access\HandlesAuthorization;

class AnnualReportPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AnnualReport');
    }

    public function view(AuthUser $authUser, AnnualReport $annualReport): bool
    {
        return $authUser->can('View:AnnualReport');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AnnualReport');
    }

    public function update(AuthUser $authUser, AnnualReport $annualReport): bool
    {
        return $authUser->can('Update:AnnualReport');
    }

    public function delete(AuthUser $authUser, AnnualReport $annualReport): bool
    {
        return $authUser->can('Delete:AnnualReport');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:AnnualReport');
    }

    public function restore(AuthUser $authUser, AnnualReport $annualReport): bool
    {
        return $authUser->can('Restore:AnnualReport');
    }

    public function forceDelete(AuthUser $authUser, AnnualReport $annualReport): bool
    {
        return $authUser->can('ForceDelete:AnnualReport');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:AnnualReport');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:AnnualReport');
    }

    public function replicate(AuthUser $authUser, AnnualReport $annualReport): bool
    {
        return $authUser->can('Replicate:AnnualReport');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:AnnualReport');
    }

}