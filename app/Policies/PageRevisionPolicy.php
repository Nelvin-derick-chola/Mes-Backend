<?php

namespace App\Policies;

use App\Models\PageRevision;
use App\Models\User;

class PageRevisionPolicy
{
    /**
     * Determine whether the user can view any revisions.
     *
     * @param User $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view a specific revision.
     *
     * @param User $user
     * @param PageRevision $pageRevision
     * @return bool
     */
    public function view(User $user, PageRevision $pageRevision): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can create revisions.
     * (Revisions are typically created automatically, but we include this for completeness.)
     *
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update a revision.
     * (Revisions are immutable once created, but we include this for completeness.)
     *
     * @param User $user
     * @param PageRevision $pageRevision
     * @return bool
     */
    public function update(User $user, PageRevision $pageRevision): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete a revision.
     *
     * @param User $user
     * @param PageRevision $pageRevision
     * @return bool
     */
    public function delete(User $user, PageRevision $pageRevision): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore a revision.
     * (Restoring is handled via the PageRevisionService)
     *
     * @param User $user
     * @param PageRevision $pageRevision
     * @return bool
     */
    public function restore(User $user, PageRevision $pageRevision): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete a revision.
     *
     * @param User $user
     * @param PageRevision $pageRevision
     * @return bool
     */
    public function forceDelete(User $user, PageRevision $pageRevision): bool
    {
        return $user->role === 'admin';
    }
}