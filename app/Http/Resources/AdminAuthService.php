<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AdminAuthService
{
    //Check if a user is an admin (admin or super_admin).
    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        //Invalid credentials
        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        //Not admin or super_admin
        if (!$this->isAdmin($user)) {
            throw ValidationException::withMessages([
                'email' => ['This account does not have admin privileges.'],
            ]);
        }

        //Account deactivated
        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been deactivated.'],
            ]);
        }

        //Revoke previous tokens (optional, forces single session)
        // $user->tokens()->delete();

        $token = $user->createToken('admin-token')->plainTextToken;

        Log::info('Admin logged in', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => request()->ip(),
        ]);

        return [
            'token' => $token,
            'user' => $user,
        ];
    }

    //Log out the current admin from the current device.
    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();

        Log::info('Admin logged out', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);
    }

    //Log out the admin from all devices.
    public function logoutAll(User $user): void
    {
        $user->tokens()->delete();

        Log::info('Admin logged out from all devices', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);
    }

    //Update the admin's profile.
    public function updateProfile(User $user, array $data): User
    {
        //If changing password, verify current one first
        if (!empty($data['password'])) {
            if (!Hash::check($data['current_password'] ?? '', $user->password)) {
                throw ValidationException::withMessages([
                    'current_password' => ['The provided password is incorrect.'],
                ]);
            }
            $user->password = Hash::make($data['password']);
        }

        //Update the basic fields
        $user->fill(array_filter([
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'] ?? null,
        ], fn($v) => $v !== null));

        $user->save();

        Log::info('Admin profile updated', [
            'user_id' => $user->id,
            'email' => $user->email,
        ]);

        return $user->refresh();
    }

    //Check if a user is an admin (admin or super_admin).
    protected function isAdmin(User $user): bool
    {
        return in_array($user->role, ['admin', 'super_admin'], true);
    }
}