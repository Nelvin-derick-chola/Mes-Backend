<?php

use Illuminate\Support\Facades\Route;

// API Routes
Route::get('/', fn () => response()->json([
    'success' => true,
    'message' => 'Mercury Express API',
    'version' => '1.0.0',
    'documentation' => '/api/v1',
]));

// API v1
Route::prefix('v1')->group(function () {
    require base_path('routes/api/v1/auth.php');
    require base_path('routes/api/v1/contact.php');
    require base_path('routes/api/v1/pages.php');
    require base_path('routes/api/v1/sections.php');
    require base_path('routes/api/v1/team.php');
    require base_path('routes/api/v1/services.php');
    require base_path('routes/api/v1/testimonials.php');
    require base_path('routes/api/v1/settings.php');
    require base_path('routes/api/v1/images.php');
     require base_path('routes/api/v1/media.php');
});
