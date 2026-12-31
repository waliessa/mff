<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\DonorFeedback;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class DonorFeedbackPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DonorFeedback') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, DonorFeedback $donorFeedback): bool
    {
        return $authUser->can('View:DonorFeedback') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DonorFeedback') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, DonorFeedback $donorFeedback): bool
    {
        return $authUser->can('Update:DonorFeedback') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, DonorFeedback $donorFeedback): bool
    {
        return $authUser->can('Delete:DonorFeedback') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:DonorFeedback') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, DonorFeedback $donorFeedback): bool
    {
        return $authUser->can('Restore:DonorFeedback') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, DonorFeedback $donorFeedback): bool
    {
        return $authUser->can('ForceDelete:DonorFeedback') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DonorFeedback') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DonorFeedback') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DonorFeedback') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }
}
