<?php

namespace App\Policies;

use App\Models\SectionItem;
use App\Models\User;

class SectionItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, SectionItem $sectionItem): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, SectionItem $sectionItem): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, SectionItem $sectionItem): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, SectionItem $sectionItem): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, SectionItem $sectionItem): bool
    {
        return $user->role === 'admin';
    }

    public function reorder(User $user): bool
   {
        return $user->role === 'admin';
   }
}