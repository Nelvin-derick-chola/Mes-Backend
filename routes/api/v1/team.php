<?php

use App\Http\Controllers\Api\V1\TeamCategoryController;
use App\Http\Controllers\Api\V1\TeamMemberController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────
// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────

// --- Team Members ---
//Specific routes MUST come before wildcards
Route::get('team-members', [TeamMemberController::class, 'all']);
Route::get('team-members/featured', [TeamMemberController::class, 'featured']);                 
Route::get('team-members/category/{categoryId}', [TeamMemberController::class, 'byCategory']); 
Route::get('team-members/{team_member}', [TeamMemberController::class, 'show']);             

// --- Team Categories ---
Route::get('team-categories', [TeamCategoryController::class, 'all']);
Route::get('team-categories/homepage', [TeamCategoryController::class, 'homepage']);           
Route::get('team-categories/{team_category}', [TeamCategoryController::class, 'show']);      

// ──────────────────────────────────────────────────────────────
// ADMIN ROUTES (Authentication required)
// ──────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    // --- Team Members ---
    Route::get('team-members', [TeamMemberController::class, 'index']);
    Route::post('team-members', [TeamMemberController::class, 'store']);
    Route::get('team-members/{team_member}', [TeamMemberController::class, 'show']);
    Route::put('team-members/{team_member}', [TeamMemberController::class, 'update']);
    Route::delete('team-members/{team_member}', [TeamMemberController::class, 'destroy']);
    Route::patch('team-members/{team_member}/toggle-active', [TeamMemberController::class, 'toggleActive']);
    Route::patch('team-members/{team_member}/toggle-featured', [TeamMemberController::class, 'toggleFeatured']);

    // --- Team Categories ---
    Route::get('team-categories', [TeamCategoryController::class, 'index']);
    Route::post('team-categories', [TeamCategoryController::class, 'store']);
    Route::get('team-categories/{team_category}', [TeamCategoryController::class, 'show']);
    Route::put('team-categories/{team_category}', [TeamCategoryController::class, 'update']);
    Route::delete('team-categories/{team_category}', [TeamCategoryController::class, 'destroy']);
    Route::patch('team-categories/{team_category}/toggle-active', [TeamCategoryController::class, 'toggleActive']);
    Route::patch('team-categories/{team_category}/toggle-homepage', [TeamCategoryController::class, 'toggleHomepage']);
});