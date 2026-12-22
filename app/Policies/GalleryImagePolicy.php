<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\GalleryImage;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class GalleryImagePolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GalleryImage') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, GalleryImage $galleryImage): bool
    {
        return $authUser->can('View:GalleryImage') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GalleryImage') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, GalleryImage $galleryImage): bool
    {
        return $authUser->can('Update:GalleryImage') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, GalleryImage $galleryImage): bool
    {
        return $authUser->can('Delete:GalleryImage') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:GalleryImage') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, GalleryImage $galleryImage): bool
    {
        return $authUser->can('Restore:GalleryImage') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, GalleryImage $galleryImage): bool
    {
        return $authUser->can('ForceDelete:GalleryImage') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
