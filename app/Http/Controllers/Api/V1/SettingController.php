<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingRequest;
use App\Http\Requests\Setting\BulkUpdateSettingRequest;
use App\Http\Resources\SettingResource;
use App\Services\SettingService;
use App\Models\Setting;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private SettingService $settingService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all public settings (public endpoint).
     */
    public function publicIndex(): JsonResponse
    {
        $settings = $this->settingService->getPublic();

        return $this->success(
            $settings,
            'Public settings retrieved successfully'
        );
    }

    /**
     * Get a single public setting by key (public endpoint).
     */
    public function publicShow(string $key): JsonResponse
    {
        $setting = $this->settingService->getByKey($key);

        // 🔥 Only return if it's public
        if (!$setting || !$setting->is_public) {
            return $this->error('Setting not found', [], 404);
        }

        return $this->success(
            new SettingResource($setting),
            'Setting retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all settings (admin endpoint).
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Setting::class);

        $settings = $this->settingService->all();

        return $this->success(
            $settings,
            'Settings retrieved successfully'
        );
    }

    /**
     * Get a single setting by key (admin endpoint).
     */
    public function show(string $key): JsonResponse
    {
        $this->authorize('viewAny', Setting::class);

        $setting = $this->settingService->getByKey($key);

        if (!$setting) {
            return $this->error('Setting not found', [], 404);
        }

        return $this->success(
            new SettingResource($setting),
            'Setting retrieved successfully'
        );
    }

    /**
     * Update a single setting by key.
     */
    public function update(UpdateSettingRequest $request, string $key): JsonResponse
    {
        $this->authorize('update', Setting::class);

        $setting = $this->settingService->update(
            $key,
            $request->validated()['value'],
            $request->validated()['group'] ?? 'general'
        );

        return $this->success(
            new SettingResource($setting),
            'Setting updated successfully'
        );
    }

    /**
     * Bulk update multiple settings.
     */
    public function bulkUpdate(BulkUpdateSettingRequest $request): JsonResponse
    {
        $this->authorize('update', Setting::class);

        $this->settingService->bulkUpdate($request->validated()['settings']);

        return $this->success(null, 'Settings updated successfully');
    }
}