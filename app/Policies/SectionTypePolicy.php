<?php

namespace App\Policies;

use App\Models\SectionType;
use App\Models\User;

class SectionTypePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, SectionType $sectionType): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, SectionType $sectionType): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, SectionType $sectionType): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, SectionType $sectionType): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, SectionType $sectionType): bool
    {
        return $user->role === 'admin';
    }
}