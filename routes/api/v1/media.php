<?php

use App\Http\Controllers\Api\V1\MediaController;
use Illuminate\Support\Facades\Route;

// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────

// Media files themselves are served directly from storage,
// so no public endpoints needed here. If you want to expose
// a public media listing, add it below.

// ADMIN ROUTES (Authentication required)
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // ── Media list & single ──
    Route::get('media', [MediaController::class, 'index']);
    Route::get('media/{media}', [MediaController::class, 'show']);

    // ── Upload ──
    Route::post('media/upload', [MediaController::class, 'upload'])
        ->middleware('throttle:api');

    // ── Attach to a model ──
    Route::post('media/attach', [MediaController::class, 'attach']);

    // ── Update custom properties ──
    Route::patch('media/{media}/properties', [MediaController::class, 'updateProperties']);

    // ── Reorder ──
    Route::post('media/reorder', [MediaController::class, 'reorder']);

    // ── Delete ──
    Route::delete('media/{media}', [MediaController::class, 'destroy']);
});