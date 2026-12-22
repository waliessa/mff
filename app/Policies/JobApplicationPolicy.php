<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\JobApplication;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class JobApplicationPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:JobApplication') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, JobApplication $jobApplication): bool
    {
        return $authUser->can('View:JobApplication') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:JobApplication') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, JobApplication $jobApplication): bool
    {
        return $authUser->can('Update:JobApplication') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, JobApplication $jobApplication): bool
    {
        return $authUser->can('Delete:JobApplication') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:JobApplication') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, JobApplication $jobApplication): bool
    {
        return $authUser->can('Restore:JobApplication') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, JobApplication $jobApplication): bool
    {
        return $authUser->can('ForceDelete:JobApplication') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
