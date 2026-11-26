<?php

use App\Http\Controllers\Api\V1\ServiceCategoryController;
use App\Http\Controllers\Api\V1\ServiceController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────
// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────

// ── Service Categories (Public) ──
Route::get('service-categories', [ServiceCategoryController::class, 'all']);
Route::get('service-categories/homepage', [ServiceCategoryController::class, 'homepage']);
Route::get('service-categories/{service_category}', [ServiceCategoryController::class, 'show']);

// ── Services (Public) ──
Route::get('services', [ServiceController::class, 'all']);
Route::get('services/featured', [ServiceController::class, 'featured']);
Route::get('services/homepage', [ServiceController::class, 'homepage']);
Route::get('services/category/{categoryUuid}', [ServiceController::class, 'byCategory']);
Route::get('services/{service}', [ServiceController::class, 'show']);

// ──────────────────────────────────────────────────────────────
// ADMIN ROUTES (Authentication required)
// ──────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // ── Service Categories (CRUD) ──
    Route::get('service-categories', [ServiceCategoryController::class, 'index']);
    Route::post('service-categories', [ServiceCategoryController::class, 'store']);
    Route::get('service-categories/{service_category}', [ServiceCategoryController::class, 'show']);
    Route::put('service-categories/{service_category}', [ServiceCategoryController::class, 'update']);
    Route::delete('service-categories/{service_category}', [ServiceCategoryController::class, 'destroy']);
    Route::patch('service-categories/{service_category}/toggle-active', [ServiceCategoryController::class, 'toggleActive']);
    Route::patch('service-categories/{service_category}/toggle-homepage', [ServiceCategoryController::class, 'toggleHomepage']);

    // ── Services (CRUD) ──
    Route::get('services', [ServiceController::class, 'index']);
    Route::post('services', [ServiceController::class, 'store']);
    Route::get('services/{service}', [ServiceController::class, 'show']);
    Route::put('services/{service}', [ServiceController::class, 'update']);
    Route::delete('services/{service}', [ServiceController::class, 'destroy']);
    Route::patch('services/{service}/toggle-active', [ServiceController::class, 'toggleActive']);
    Route::patch('services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured']);
});