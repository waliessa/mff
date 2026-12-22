<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\GalleryCategory;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class GalleryCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:GalleryCategory') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function view(AuthUser $authUser, GalleryCategory $galleryCategory): bool
    {
        return $authUser->can('View:GalleryCategory') || $authUser->can('view_records') || $authUser->can('access_admin_panel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:GalleryCategory') || $authUser->can('create_records') || $authUser->can('access_admin_panel');
    }

    public function update(AuthUser $authUser, GalleryCategory $galleryCategory): bool
    {
        return $authUser->can('Update:GalleryCategory') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function delete(AuthUser $authUser, GalleryCategory $galleryCategory): bool
    {
        return $authUser->can('Delete:GalleryCategory') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:GalleryCategory') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }

    public function restore(AuthUser $authUser, GalleryCategory $galleryCategory): bool
    {
        return $authUser->can('Restore:GalleryCategory') || $authUser->can('edit_records') || $authUser->can('access_admin_panel');
    }

    public function forceDelete(AuthUser $authUser, GalleryCategory $galleryCategory): bool
    {
        return $authUser->can('ForceDelete:GalleryCategory') || $authUser->can('delete_records') || $authUser->can('access_admin_panel');
    }
}
