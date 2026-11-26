<?php

use App\Http\Controllers\Api\V1\SectionController;
use App\Http\Controllers\Api\V1\SectionItemController;
use App\Http\Controllers\Api\V1\SectionTypeController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────
// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────

// Section Types – public access (for frontend rendering)
Route::get('section-types', [SectionTypeController::class, 'index']);
Route::get('section-types/{sectionType}', [SectionTypeController::class, 'show']);

// ──────────────────────────────────────────────────────────────
// ADMIN ROUTES (Authentication required)
// ──────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // ──────────────────────────────────────────────────────────────
    // Page-specific Section Routes
    // ──────────────────────────────────────────────────────────────

    // ✅ Bind {page} by ID (was {page:slug} — that's why /admin/pages/5/sections 404'd)
    Route::get('pages/{page:id}/sections', [SectionController::class, 'getByPage']);
    Route::post('pages/{page:id}/sections', [SectionController::class, 'store']);

    // Reorder (already binds by ID since no :slug suffix)
    Route::post('pages/{page:id}/sections/reorder', [SectionController::class, 'reorder']);

    // ──────────────────────────────────────────────────────────────
    // Standalone Section Routes
    // ──────────────────────────────────────────────────────────────

    Route::apiResource('sections', SectionController::class);
    Route::post('sections/reorder', [SectionController::class, 'reorder']);
    Route::post('sections/{section}/duplicate', [SectionController::class, 'duplicate']);
    Route::patch('sections/{section}/toggle', [SectionController::class, 'toggleActive']);
    Route::put('sections/{section}/content', [SectionController::class, 'updateContent']);

    // ──────────────────────────────────────────────────────────────
    // Section Items
    // ──────────────────────────────────────────────────────────────

    Route::prefix('sections/{section}/items')->group(function () {
        Route::get('/', [SectionItemController::class, 'index']);
        Route::post('/', [SectionItemController::class, 'store']);
    });

    Route::prefix('items')->group(function () {
        Route::get('/{item}', [SectionItemController::class, 'show']);
        Route::put('/{item}', [SectionItemController::class, 'update']);
        Route::delete('/{item}', [SectionItemController::class, 'destroy']);
        Route::patch('/{sectionItem}/toggle', [SectionItemController::class, 'toggleActive']);
    });

    Route::post('section-items/reorder', [SectionItemController::class, 'reorder']);

    // ──────────────────────────────────────────────────────────────
    // Section Types
    // ──────────────────────────────────────────────────────────────

    Route::apiResource('section-types', SectionTypeController::class);
    Route::patch('section-types/{sectionType}/toggle-active', [SectionTypeController::class, 'toggleActive']);
});