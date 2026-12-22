<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\DonationAccount;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class DonationAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:DonationAccount') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, DonationAccount $donationAccount): bool
    {
        return $authUser->can('View:DonationAccount') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:DonationAccount') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, DonationAccount $donationAccount): bool
    {
        return $authUser->can('Update:DonationAccount') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, DonationAccount $donationAccount): bool
    {
        return $authUser->can('Delete:DonationAccount') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:DonationAccount') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, DonationAccount $donationAccount): bool
    {
        return $authUser->can('Restore:DonationAccount') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, DonationAccount $donationAccount): bool
    {
        return $authUser->can('ForceDelete:DonationAccount') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:DonationAccount') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:DonationAccount') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:DonationAccount') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }
}
