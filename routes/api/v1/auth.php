<?php

use App\Http\Controllers\Api\V1\AdminAuthController;
use Illuminate\Support\Facades\Route;

// ── Public ──
Route::post('admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:auth');

// ── Protected ──
Route::middleware('auth:sanctum')->group(function () {
    Route::post('admin/logout', [AdminAuthController::class, 'logout']);
    Route::post('admin/logout-all', [AdminAuthController::class, 'logoutAll']);
    Route::get('admin/profile', [AdminAuthController::class, 'profile']);
    Route::put('admin/profile', [AdminAuthController::class, 'updateProfile']);
});