<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Mercury Express API',
        'version' => '1.0.0',
        'documentation' => '/api/v1',
    ]);
});




// Route::get('/health', function () {
//     return response()->json([
//         'laravel_version' => app()->version(),
//         'php_version' => PHP_VERSION,
//         'environment' => app()->environment(),
//         'time' => now()->toDateTimeString()
//     ]);
// });

