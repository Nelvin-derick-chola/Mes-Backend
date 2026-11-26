<?php

use App\Http\Controllers\Api\V1\TestimonialController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('testimonials/featured', [TestimonialController::class, 'featured']);
Route::get('testimonials/by-rating', [TestimonialController::class, 'byRating']);
Route::get('testimonials', [TestimonialController::class, 'all']);
Route::get('testimonials/stats', [TestimonialController::class, 'stats']);
Route::get('testimonials/{testimonial}', [TestimonialController::class, 'show']);
Route::post('testimonials/verify', [TestimonialController::class, 'verifyByToken']);

// Admin routes (all under /admin/testimonials)
Route::middleware('auth:sanctum')->prefix('admin/testimonials')->group(function () {
    Route::get('/', [TestimonialController::class, 'index']);
    Route::post('/', [TestimonialController::class, 'store']);
    Route::get('/{testimonial}', [TestimonialController::class, 'show']);
    Route::put('/{testimonial}', [TestimonialController::class, 'update']);
    Route::delete('/{testimonial}', [TestimonialController::class, 'destroy']);
    Route::patch('/{testimonial}/toggle-active', [TestimonialController::class, 'toggleActive']);
    Route::patch('/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured']);
    Route::post('/{testimonial}/verify', [TestimonialController::class, 'verify']);
    Route::post('/{testimonial}/resend-verification', [TestimonialController::class, 'resendVerification']);
});