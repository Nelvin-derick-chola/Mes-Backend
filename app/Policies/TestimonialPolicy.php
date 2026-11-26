<?php

namespace App\Policies;

use App\Models\Testimonial;
use App\Models\User;

class TestimonialPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, Testimonial $testimonial): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, Testimonial $testimonial): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, Testimonial $testimonial): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Testimonial $testimonial): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Testimonial $testimonial): bool
    {
        return $user->role === 'admin';
    }
}

