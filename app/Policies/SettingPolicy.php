<?php

namespace App\Policies;

use App\Models\Setting;
use App\Models\User;

class SettingPolicy
{
    /**
     * Determine whether the user can view any settings.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view a specific setting.
     */
    public function view(User $user, Setting $setting): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can create settings.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update settings.
     * Note: Called with `Setting::class` for policy checks without a specific model.
     */
    public function update(User $user, ?Setting $setting = null): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete settings.
     */
    public function delete(User $user, Setting $setting): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore a setting.
     */
    public function restore(User $user, Setting $setting): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete a setting.
     */
    public function forceDelete(User $user, Setting $setting): bool
    {
        return $user->role === 'admin';
    }
}