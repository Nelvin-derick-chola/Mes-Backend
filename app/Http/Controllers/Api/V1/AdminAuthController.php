<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\AdminAuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private AdminAuthService $adminAuthService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC (No authentication required)
    // ──────────────────────────────────────────────────────────────

    //Admin login.
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->adminAuthService->login(
            $request->validated()['email'],
            $request->validated()['password']
        );

        return $this->success([
            'token' => $result['token'],
            'user' => new UserResource($result['user']),
        ], 'Login successful');
    }

    // ──────────────────────────────────────────────────────────────
    // PROTECTED (Authentication required)
    // ──────────────────────────────────────────────────────────────

    //Logout from the current device.
    public function logout(Request $request): JsonResponse
    {
        $this->adminAuthService->logout($request->user());

        return $this->success(null, 'Logged out successfully');
    }

    //Logout from all devices.
    public function logoutAll(Request $request): JsonResponse
    {
        $this->adminAuthService->logoutAll($request->user());

        return $this->success(null, 'Logged out from all devices successfully');
    }

    //Get the authenticated admin's profile.
    public function profile(Request $request): JsonResponse
    {
        return $this->success(
            new UserResource($request->user()),
            'Profile retrieved successfully'
        );
    }

    //Update the authenticated admin's profile.
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->adminAuthService->updateProfile(
            $request->user(),
            $request->validated()
        );

        return $this->success(
            new UserResource($user),
            'Profile updated successfully'
        );
    }
}