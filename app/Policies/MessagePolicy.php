<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Message;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class MessagePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Message') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, Message $message): bool
    {
        return $authUser->can('View:Message') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Message') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, Message $message): bool
    {
        return $authUser->can('Update:Message') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, Message $message): bool
    {
        return $authUser->can('Delete:Message') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Message') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, Message $message): bool
    {
        return $authUser->can('Restore:Message') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, Message $message): bool
    {
        return $authUser->can('ForceDelete:Message') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Message') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Message') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function replicate(AuthUser $authUser, Message $message): bool
    {
        return $authUser->can('Replicate:Message') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Message') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }
}
