<?php

use App\Http\Controllers\Api\V1\ContactController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────────────────────
// PUBLIC ROUTES (No authentication required)
// ──────────────────────────────────────────────────────────────

Route::post('contact', [ContactController::class, 'send'])
    ->middleware('throttle:contact'); // Rate limited (3/min per IP)

// ──────────────────────────────────────────────────────────────
// ADMIN ROUTES (Authentication required)
// ──────────────────────────────────────────────────────────────

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('contacts', [ContactController::class, 'index']);
    Route::get('contacts/{contact}', [ContactController::class, 'show']);
    Route::patch('contacts/{contact}/mark-as-read', [ContactController::class, 'markAsRead']);
    Route::patch('contacts/{contact}/mark-as-replied', [ContactController::class, 'markAsReplied']);
    Route::patch('contacts/{contact}/archive', [ContactController::class, 'archive']);
    Route::post('contacts/{contact}/notes', [ContactController::class, 'addNote']);
    Route::delete('contacts/{contact}', [ContactController::class, 'destroy']);
});