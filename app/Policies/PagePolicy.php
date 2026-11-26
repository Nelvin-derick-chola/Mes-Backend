<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    // Admin only: view any page (index)
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Admin only: view a single page
    public function view(User $user, Page $page): bool
    {
        return $user->role === 'admin';
    }

    // Admin only: create a page
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Admin only: update a page
    public function update(User $user, Page $page): bool
    {
        return $user->role === 'admin';
    }

    // Admin only: delete a page
    public function delete(User $user, Page $page): bool
    {
        return $user->role === 'admin';
    }

    // Admin only: restore a deleted page (if using soft deletes)
    public function restore(User $user, Page $page): bool
    {
        return $user->role === 'admin';
    }

    // Admin only: force delete a page
    public function forceDelete(User $user, Page $page): bool
    {
        return $user->role === 'admin';
    }
}