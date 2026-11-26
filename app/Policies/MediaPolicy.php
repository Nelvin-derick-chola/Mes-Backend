<?php

namespace App\Policies;

use App\Models\Media;
use App\Models\User;

class MediaPolicy
{
    /**
     * Determine whether the user can view any media.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true);
    }

    /**
     * Determine whether the user can view a specific media item.
     */
    public function view(User $user, Media $media): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true);
    }

    /**
     * Determine whether the user can upload media.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true);
    }

    /**
     * Determine whether the user can update media.
     */
    public function update(User $user, Media $media): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true);
    }

    /**
     * Determine whether the user can delete media.
     * Only super_admins can delete files permanently.
     */
    public function delete(User $user, Media $media): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true);
    }

    /**
     * Determine whether the user can restore soft-deleted media.
     */
    public function restore(User $user, Media $media): bool
    {
        return $user->role === 'super_admin';
    }

    /**
     * Determine whether the user can permanently delete media.
     */
    public function forceDelete(User $user, Media $media): bool
    {
        return $user->role === 'super_admin';
    }
}