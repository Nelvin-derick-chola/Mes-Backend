<?php

use App\Http\Controllers\Api\V1\TeamCategoryController;
use App\Http\Controllers\Api\V1\TeamMemberController;
use App\Http\Controllers\Api\V1\ServiceCategoryController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\TestimonialController;
use App\Http\Controllers\Api\V1\AdminAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes use numeric IDs (no UUIDs)
| File uploads use POST with _method=PUT for updates
|
*/

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Mercury Express API',
        'version' => '1.0.0',
        'documentation' => '/api/v1',
    ]);
});

Route::prefix('v1')->group(function () {
    
    // ==================== PUBLIC ROUTES (READ ONLY) ====================
    
    // Team Categories
    Route::get('team-categories', [TeamCategoryController::class, 'index']);
    Route::get('team-categories/all', [TeamCategoryController::class, 'all']);
    Route::get('team-categories/{id}', [TeamCategoryController::class, 'show'])->where('id', '[0-9]+');
    
    // Team Members
    Route::get('team-members', [TeamMemberController::class, 'index']);
    Route::get('team-members/featured', [TeamMemberController::class, 'featured']);
    Route::get('team-members/category/{categoryId}', [TeamMemberController::class, 'byCategory'])->where('categoryId', '[0-9]+');
    Route::get('team-members/{id}', [TeamMemberController::class, 'show'])->where('id', '[0-9]+');
    
    // Service Categories
    Route::get('service-categories', [ServiceCategoryController::class, 'index']);
    Route::get('service-categories/all', [ServiceCategoryController::class, 'all']);
    Route::get('service-categories/homepage', [ServiceCategoryController::class, 'homepage']);
    Route::get('service-categories/{id}', [ServiceCategoryController::class, 'show'])->where('id', '[0-9]+');
    
    // Services
    Route::get('services', [ServiceController::class, 'index']);
    Route::get('services/featured', [ServiceController::class, 'featured']);
    Route::get('services/homepage', [ServiceController::class, 'homepage']);
    Route::get('services/category/{categoryId}', [ServiceController::class, 'byCategory'])->where('categoryId', '[0-9]+');
    Route::get('services/{id}', [ServiceController::class, 'show'])->where('id', '[0-9]+');
    
    // Testimonials
    Route::get('testimonials', [TestimonialController::class, 'index']);
    Route::get('testimonials/featured', [TestimonialController::class, 'featured']);
    Route::get('testimonials/homepage', [TestimonialController::class, 'homepage']);
    Route::get('testimonials/top-rated', [TestimonialController::class, 'topRated']);
    Route::get('testimonials/stats', [TestimonialController::class, 'stats']);
    Route::get('testimonials/{id}', [TestimonialController::class, 'show'])->where('id', '[0-9]+');
    
    // ==================== ADMIN AUTH (PUBLIC) ====================
    Route::post('admin/login', [AdminAuthController::class, 'login']);
    
    // ==================== PROTECTED ADMIN ROUTES ====================
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // Admin Auth
        Route::post('admin/logout', [AdminAuthController::class, 'logout']);
        Route::post('admin/logout-all', [AdminAuthController::class, 'logoutAll']);
        Route::get('admin/profile', [AdminAuthController::class, 'profile']);
        Route::put('admin/profile', [AdminAuthController::class, 'updateProfile']);
        
        // ==================== TEAM CATEGORIES ====================
        Route::post('team-categories', [TeamCategoryController::class, 'store']);
        Route::put('team-categories/{id}', [TeamCategoryController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('team-categories/{id}', [TeamCategoryController::class, 'destroy'])->where('id', '[0-9]+');
        Route::patch('team-categories/{id}/toggle-active', [TeamCategoryController::class, 'toggleActive'])->where('id', '[0-9]+');
        
        // ==================== TEAM MEMBERS ====================
        Route::post('team-members', [TeamMemberController::class, 'store']);
        Route::post('team-members/{id}', [TeamMemberController::class, 'update'])->where('id', '[0-9]+'); // POST for file uploads with _method=PUT
        Route::delete('team-members/{id}', [TeamMemberController::class, 'destroy'])->where('id', '[0-9]+');
        Route::patch('team-members/{id}/toggle-active', [TeamMemberController::class, 'toggleActive'])->where('id', '[0-9]+');
        Route::patch('team-members/{id}/toggle-featured', [TeamMemberController::class, 'toggleFeatured'])->where('id', '[0-9]+');
        
        // ==================== SERVICE CATEGORIES ====================
        Route::post('service-categories', [ServiceCategoryController::class, 'store']);
        Route::post('service-categories/{id}', [ServiceCategoryController::class, 'update'])->where('id', '[0-9]+'); // POST for file uploads with _method=PUT
        Route::delete('service-categories/{id}', [ServiceCategoryController::class, 'destroy'])->where('id', '[0-9]+');
        Route::patch('service-categories/{id}/toggle-active', [ServiceCategoryController::class, 'toggleActive'])->where('id', '[0-9]+');
        Route::patch('service-categories/{id}/toggle-homepage', [ServiceCategoryController::class, 'toggleHomepage'])->where('id', '[0-9]+');
        
        // ==================== SERVICES ====================
        Route::post('services', [ServiceController::class, 'store']);
        Route::post('services/{id}', [ServiceController::class, 'update'])->where('id', '[0-9]+'); // POST for file uploads with _method=PUT
        Route::delete('services/{id}', [ServiceController::class, 'destroy'])->where('id', '[0-9]+');
        Route::patch('services/{id}/toggle-active', [ServiceController::class, 'toggleActive'])->where('id', '[0-9]+');
        Route::patch('services/{id}/toggle-featured', [ServiceController::class, 'toggleFeatured'])->where('id', '[0-9]+');
        
        // ==================== TESTIMONIALS ====================
        Route::post('testimonials', [TestimonialController::class, 'store']);
        Route::put('testimonials/{id}', [TestimonialController::class, 'update'])->where('id', '[0-9]+');
        Route::delete('testimonials/{id}', [TestimonialController::class, 'destroy'])->where('id', '[0-9]+');
        Route::patch('testimonials/{id}/toggle-active', [TestimonialController::class, 'toggleActive'])->where('id', '[0-9]+');
        Route::patch('testimonials/{id}/toggle-featured', [TestimonialController::class, 'toggleFeatured'])->where('id', '[0-9]+');
        Route::patch('testimonials/{id}/verify', [TestimonialController::class, 'verify'])->where('id', '[0-9]+');
        
    });
});

