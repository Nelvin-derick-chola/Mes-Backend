<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // For API routes, return null (no redirect) - let Sanctum handle with 401 JSON
        if ($request->is('api/*') || $request->expectsJson()) {
            return null;
        }
        
        return route('/');
    }
}