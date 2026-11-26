<?php

use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\SectionController;
use App\Http\Controllers\Api\V1\SectionItemController;
use App\Http\Controllers\Api\V1\SectionTypeController;
use App\Http\Controllers\Api\V1\PageRevisionController;
use App\Http\Controllers\Api\V1\TeamCategoryController;
use App\Http\Controllers\Api\V1\TeamMemberController;
use App\Http\Controllers\Api\V1\ServiceCategoryController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\TestimonialController;
use App\Http\Controllers\Api\V1\AdminAuthController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\ImageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\SettingController;

// Root route
Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Mercury Express API',
        'version' => '1.0.0',
        'documentation' => '/api/v1',
    ]);
});

// API v1 Routes
Route::prefix('v1')->group(function () {
    
    // ==================== PUBLIC AUTH ROUTES ====================
    Route::post('admin/login', [AdminAuthController::class, 'login']);
    
    // ==================== PUBLIC ROUTES ====================
    
    // Service Categories - Public
    Route::get('service-categories', [ServiceCategoryController::class, 'all']);
    Route::get('service-categories/homepage', [ServiceCategoryController::class, 'homepage']);
    Route::get('service-categories/{service_category:uuid}', [ServiceCategoryController::class, 'show']);
    
    // Services - Public
    Route::get('services', [ServiceController::class, 'all']);
    Route::get('services/featured', [ServiceController::class, 'featured']);
    Route::get('services/homepage', [ServiceController::class, 'homepage']);
    Route::get('services/category/{categoryUuid}', [ServiceController::class, 'byCategory']);
    Route::get('services/{service:uuid}', [ServiceController::class, 'show']);
    
    // Testimonials - Public
    Route::get('testimonials/featured', [TestimonialController::class, 'featured']);
    Route::get('testimonials/by-rating', [TestimonialController::class, 'byRating']);
    Route::get('testimonials', [TestimonialController::class, 'all']);
    Route::get('testimonials/stats', [TestimonialController::class, 'stats']);
    Route::get('testimonials/{testimonial:uuid}', [TestimonialController::class, 'show']); 
    Route::post('testimonials/verify', [TestimonialController::class, 'verifyByToken']);
    
    // ✅ Team Members - PUBLIC (read-only)
    Route::get('team-members', [TeamMemberController::class, 'index']);
    Route::get('team-members/{team_member}', [TeamMemberController::class, 'show']);
    
    // ✅ Team Categories - PUBLIC (read-only)
    Route::get('team-categories', [TeamCategoryController::class, 'index']);
    Route::get('team-categories/{team_category}', [TeamCategoryController::class, 'show']);
    
    // ✅ Public pages - by slug
    Route::get('pages/{slug}', [PageController::class, 'showBySlug']);


    //routes for settings - Public
    Route::get('settings', [SettingController::class, 'index']);
    Route::get('settings/{key}', [SettingController::class, 'show']);
    
    // Contact Form
    Route::post('/contact', [ContactController::class, 'send']);
    
    // ==================== PROTECTED ADMIN ROUTES ====================
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // Admin Auth
        Route::post('admin/logout', [AdminAuthController::class, 'logout']);
        Route::get('admin/profile', [AdminAuthController::class, 'profile']);
        
        // ✅ Team Categories - Admin (create, update, delete)
        Route::post('team-categories', [TeamCategoryController::class, 'store']);
        Route::put('team-categories/{team_category}', [TeamCategoryController::class, 'update']);
        Route::delete('team-categories/{team_category}', [TeamCategoryController::class, 'destroy']);
        Route::patch('team-categories/{team_category}/toggle-active', [TeamCategoryController::class, 'toggleActive']);
        
        // ✅ Team Members - Admin (create, update, delete)
        Route::post('team-members', [TeamMemberController::class, 'store']);
        Route::put('team-members/{team_member}', [TeamMemberController::class, 'update']);
        Route::delete('team-members/{team_member}', [TeamMemberController::class, 'destroy']);
        Route::patch('team-members/{team_member}/toggle-active', [TeamMemberController::class, 'toggleActive']);
        Route::patch('team-members/{team_member}/toggle-featured', [TeamMemberController::class, 'toggleFeatured']);
        
        // Service Categories - Admin
        Route::post('service-categories', [ServiceCategoryController::class, 'store']);
        Route::put('service-categories/{service_category}', [ServiceCategoryController::class, 'update']);
        Route::delete('service-categories/{service_category}', [ServiceCategoryController::class, 'destroy']);
        Route::patch('service-categories/{service_category}/toggle-active', [ServiceCategoryController::class, 'toggleActive']);
        Route::patch('service-categories/{service_category}/toggle-homepage', [ServiceCategoryController::class, 'toggleHomepage']);
        
        // Services - Admin
        Route::post('services', [ServiceController::class, 'store']);
        Route::put('services/{service}', [ServiceController::class, 'update']);
        Route::delete('services/{service}', [ServiceController::class, 'destroy']);
        Route::patch('services/{service}/toggle-active', [ServiceController::class, 'toggleActive']);
        Route::patch('services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured']);
        
        // Testimonials - Admin
        Route::post('admin/testimonials', [TestimonialController::class, 'store']);
        Route::get('admin/testimonials/{testimonial}', [TestimonialController::class, 'show']);
        Route::put('admin/testimonials/{testimonial:uuid}', [TestimonialController::class, 'update']);
        Route::delete('admin/testimonials/{testimonial}', [TestimonialController::class, 'destroy']);
        Route::patch('admin/testimonials/{testimonial}/toggle-active', [TestimonialController::class, 'toggleActive']);
        Route::patch('admin/testimonials/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured']);
        Route::post('admin/testimonials/{testimonial}/verify', [TestimonialController::class, 'verify']);
        Route::post('admin/testimonials/{testimonial}/resend-verification', [TestimonialController::class, 'resendVerification']);
        Route::get('admin/testimonials', [TestimonialController::class, 'index']);
        
        // ==================== PAGE MANAGEMENT ====================
        Route::prefix('admin/pages')->group(function () {
            Route::get('/', [PageController::class, 'index']);
            Route::post('/', [PageController::class, 'store']);
            Route::get('/{id}', [PageController::class, 'show']);
            Route::put('/{id}', [PageController::class, 'update']);
            Route::delete('/{id}', [PageController::class, 'destroy']);
            Route::post('/{id}/publish', [PageController::class, 'publish']);



            //route for reordering sections
            Route::post('/{page}/sections/reorder', [SectionController::class, 'updateOrder']);

            
            Route::get('/{page}/revisions', [PageRevisionController::class, 'index']);
            Route::get('/{page}/revisions/{revision}', [PageRevisionController::class, 'show']);
            Route::post('/{page}/revisions/{revision}/restore', [PageRevisionController::class, 'restore']);
            Route::post('/{page}/revisions/compare/{revision1}/{revision2}', [PageRevisionController::class, 'diff']);
        });
        
        // ==================== SECTION MANAGEMENT ====================
        Route::prefix('admin')->group(function () {
            Route::apiResource('sections', SectionController::class);
            Route::post('sections/reorder', [SectionController::class, 'updateOrder']);
            Route::post('sections/{section}/duplicate', [SectionController::class, 'duplicate']);
            Route::patch('sections/{section}/toggle', [SectionController::class, 'toggleActive']);
            Route::put('sections/{section}/content', [SectionController::class, 'updateContent']);
            
            Route::prefix('sections/{section}/items')->group(function () {
                Route::get('/', [SectionItemController::class, 'index']);
                Route::post('/', [SectionItemController::class, 'store']);
            });
            
            Route::prefix('items')->group(function () {
                Route::get('/{item}', [SectionItemController::class, 'show']);
                Route::put('/{item}', [SectionItemController::class, 'update']);
                Route::delete('/{item}', [SectionItemController::class, 'destroy']);
                Route::patch('/{item}/toggle', [SectionItemController::class, 'toggleActive']);
            });
            
            Route::post('section-items/reorder', [SectionItemController::class, 'updateOrder']);
            Route::apiResource('section-types', SectionTypeController::class);
        });

        // Settings - Admin
        Route::put('admin/settings/{key}', [SettingController::class, 'update']);
        Route::post('admin/settings/bulk', [SettingController::class, 'bulkUpdate']);
        
        // ==================== IMAGE MANAGEMENT ====================
        Route::prefix('admin/images')->group(function () {
            Route::post('/upload', [ImageController::class, 'upload']);
            Route::get('/', [ImageController::class, 'index']);
            Route::get('/{id}', [ImageController::class, 'show']);
            Route::put('/{id}', [ImageController::class, 'update']);
            Route::delete('/{id}', [ImageController::class, 'destroy']);
        });
    });
});