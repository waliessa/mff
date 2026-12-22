<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Alumni;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class AlumniPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Alumni') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, Alumni $alumni): bool
    {
        return $authUser->can('View:Alumni') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Alumni') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, Alumni $alumni): bool
    {
        return $authUser->can('Update:Alumni') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, Alumni $alumni): bool
    {
        return $authUser->can('Delete:Alumni') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Alumni') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, Alumni $alumni): bool
    {
        return $authUser->can('Restore:Alumni') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, Alumni $alumni): bool
    {
        return $authUser->can('ForceDelete:Alumni') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
