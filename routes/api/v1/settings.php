<?php

use App\Http\Controllers\Api\V1\SettingController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────
// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────
// These routes return only settings where `is_public = true`.

// ── Public settings ──
Route::get('settings/public', [SettingController::class, 'publicIndex']);
Route::get('settings/public/{key}', [SettingController::class, 'publicShow']);

// ── Backward compatibility (existing frontend calls) ──
// If your frontend still calls `/settings` and `/settings/{key}` directly,
// these routes will map to the public endpoints.
Route::get('settings', [SettingController::class, 'publicIndex']);
Route::get('settings/{key}', [SettingController::class, 'publicShow']);

// ──────────────────────────────────────────────────────────────
// ADMIN ROUTES (Authentication required)
// ──────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // ── Settings ──
    // Get all settings (admin)
    Route::get('settings', [SettingController::class, 'index']);

    // Bulk update must come BEFORE the wildcard `{key}` route
    Route::post('settings/bulk', [SettingController::class, 'bulkUpdate']);

    // Get a single setting by key (admin)
    Route::get('settings/{key}', [SettingController::class, 'show']);

    // Update a single setting by key (admin)
    Route::put('settings/{key}', [SettingController::class, 'update']);
});