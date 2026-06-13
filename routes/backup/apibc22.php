<?php

use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\SectionController;
use App\Http\Controllers\Api\V1\TeamCategoryController;
use App\Http\Controllers\Api\V1\TeamMemberController;
use App\Http\Controllers\Api\V1\ServiceCategoryController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\TestimonialController;
use App\Http\Controllers\Api\V1\AdminAuthController;
use App\Http\Controllers\Api\V1\ContactController;
use Illuminate\Support\Facades\Route;

// Root route for API documentation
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
    
    // ==================== TESTIMONIALS - PUBLIC ====================

    Route::get('testimonials/featured', [TestimonialController::class, 'featured']);
    Route::get('testimonials/by-rating', [TestimonialController::class, 'byRating']);
    Route::get('testimonials', [TestimonialController::class, 'all']);
    Route::get('testimonials/stats', [TestimonialController::class, 'stats']);
    Route::get('testimonials/{testimonial:uuid}', [TestimonialController::class, 'show']); 
    Route::post('testimonials/verify', [TestimonialController::class, 'verifyByToken']);
    

    // Public routes
    Route::get('pages/{slug}', [PageController::class, 'showBySlug']);

    // Page Revisions
    Route::get('pages/{page}/revisions', [PageRevisionController::class, 'index']);
    Route::get('pages/{page}/revisions/{revision}', [PageRevisionController::class, 'show']);
    Route::post('pages/{page}/revisions/{revision}/restore', [PageRevisionController::class, 'restore']);
    Route::post('pages/{page}/revisions/compare/{revision1}/{revision2}', [PageRevisionController::class, 'diff']);

    // Media Upload
    Route::delete('media/{media}', [MediaController::class, 'destroy']);
    Route::post('media/reorder', [MediaController::class, 'reorder']);
    Route::post('media/upload', [MediaController::class, 'upload']);


    // Contact Form
    Route::post('/contact', [ContactController::class, 'send']);
    

    // ==================== PROTECTED ADMIN ROUTES ====================
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // Admin Auth
        Route::post('admin/logout', [AdminAuthController::class, 'logout']);
        Route::get('admin/profile', [AdminAuthController::class, 'profile']);
        
        // Team Categories
        Route::apiResource('team-categories', TeamCategoryController::class);
        Route::patch('team-categories/{team_category}/toggle-active', [TeamCategoryController::class, 'toggleActive']);
        
        // Team Members
        Route::apiResource('team-members', TeamMemberController::class);
        Route::patch('team-members/{team_member}/toggle-active', [TeamMemberController::class, 'toggleActive']);
        Route::patch('team-members/{team_member}/toggle-featured', [TeamMemberController::class, 'toggleFeatured']);
        
        // Service Categories - Admin
        Route::apiResource('service-categories', ServiceCategoryController::class)->except(['index', 'show']);
        Route::patch('service-categories/{service_category}/toggle-active', [ServiceCategoryController::class, 'toggleActive']);
        Route::patch('service-categories/{service_category}/toggle-homepage', [ServiceCategoryController::class, 'toggleHomepage']);
        
        // Services - Admin
        Route::apiResource('services', ServiceController::class)->except(['index', 'show']);
        Route::patch('services/{service}/toggle-active', [ServiceController::class, 'toggleActive']);
        Route::patch('services/{service}/toggle-featured', [ServiceController::class, 'toggleFeatured']);
        

         // Testimonia - Admin
        Route::post('admin/testimonials', [TestimonialController::class, 'store']);
        Route::get('admin/testimonials/{testimonial}', [TestimonialController::class, 'show']);
        Route::put('admin/testimonials/{testimonial:uuid}', [TestimonialController::class, 'update']);
        Route::delete('admin/testimonials/{testimonial}', [TestimonialController::class, 'destroy']);
        Route::patch('admin/testimonials/{testimonial}/toggle-active', [TestimonialController::class, 'toggleActive']);
        Route::patch('admin/testimonials/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured']);
        Route::post('admin/testimonials/{testimonial}/verify', [TestimonialController::class, 'verify']);
        Route::post('admin/testimonials/{testimonial}/resend-verification', [TestimonialController::class, 'resendVerification']);
        Route::get('admin/testimonials', [TestimonialController::class, 'index']);


        // Pages & Sections       
        
        // Page Management
        Route::middleware(['auth:sanctum'])->prefix('admin')->group(function () {
        Route::post('pages/{page}/restore/{revision}', [PageController::class, 'restoreRevision']);
        Route::apiResource('pages', PageController::class);
        Route::post('pages/{page}/publish', [PageController::class, 'publish']);
        Route::get('pages/{page}/revisions', [PageController::class, 'revisions']);
        
        // Section Management
        Route::apiResource('sections', SectionController::class);
        Route::post('sections/reorder', [SectionController::class, 'updateOrder']);
        Route::post('sections/{section}/duplicate', [SectionController::class, 'duplicate']);
        
        // Section Items
        Route::apiResource('section-items', SectionItemController::class);
        Route::post('section-items/reorder', [SectionItemController::class, 'updateOrder']);
        
        // Section Types (for admin configuration)
        Route::apiResource('section-types', SectionTypeController::class);
        });

    });
});