<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\JobListing;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class JobListingPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JobListing') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, JobListing $jobListing): bool
    {
        return $authUser->can('View:JobListing') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JobListing') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, JobListing $jobListing): bool
    {
        return $authUser->can('Update:JobListing') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, JobListing $jobListing): bool
    {
        return $authUser->can('Delete:JobListing') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:JobListing') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, JobListing $jobListing): bool
    {
        return $authUser->can('Restore:JobListing') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, JobListing $jobListing): bool
    {
        return $authUser->can('ForceDelete:JobListing') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
