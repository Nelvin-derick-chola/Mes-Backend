<?php

use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\PageRevisionController;
use App\Http\Controllers\Api\V1\PageTemplateController;
use Illuminate\Support\Facades\Route;

// Public: view page by slug
Route::get('pages/{slug}', [PageController::class, 'showBySlug']);

// Protected: page management
Route::middleware('auth:sanctum')->prefix('admin/pages')->group(function () {
    Route::get('/', [PageController::class, 'index']);
    Route::post('/', [PageController::class, 'store']);

Route::get('/{page}', [PageController::class, 'show']); 
    Route::put('/{page}', [PageController::class, 'update']);    
    Route::delete('/{page}', [PageController::class, 'destroy']);
    Route::post('/{page}/publish', [PageController::class, 'publish']);

    // Revisions
    Route::get('/{page}/revisions', [PageRevisionController::class, 'index']);
    Route::get('/{page}/revisions/{revision}', [PageRevisionController::class, 'show']);
    Route::post('/{page}/revisions/{revision}/restore', [PageRevisionController::class, 'restore']);
    Route::post('/{page}/revisions/compare/{revision1}/{revision2}', [PageRevisionController::class, 'diff']);
});

// ──────────────────────────────────────────────────────────────
// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────

Route::get('page-templates', [PageTemplateController::class, 'index']);
Route::get('page-templates/{pageTemplate}', [PageTemplateController::class, 'show']);

// ──────────────────────────────────────────────────────────────
// ADMIN ROUTES (Authentication required)
// ──────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('page-templates', [PageTemplateController::class, 'adminIndex']);
    Route::post('page-templates', [PageTemplateController::class, 'store']);
    Route::put('page-templates/{pageTemplate}', [PageTemplateController::class, 'update']);
    Route::delete('page-templates/{pageTemplate}', [PageTemplateController::class, 'destroy']);
    Route::patch('page-templates/{pageTemplate}/toggle-active', [PageTemplateController::class, 'toggleActive']);


});

