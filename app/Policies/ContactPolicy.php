<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'super_admin']);
    }

    public function view(User $user, Contact $contact): bool
    {
        return in_array($user->role, ['admin', 'super_admin']);
    }

    public function create(User $user): bool
    {
        return true; // Public endpoint
    }

    public function update(User $user, Contact $contact): bool
    {
        return in_array($user->role, ['admin', 'super_admin']);
    }

    public function delete(User $user, Contact $contact): bool
    {
        return $user->role === 'super_admin';
    }

    public function restore(User $user, Contact $contact): bool
    {
        return $user->role === 'super_admin';
    }

    public function forceDelete(User $user, Contact $contact): bool
    {
        return $user->role === 'super_admin';
    }
}