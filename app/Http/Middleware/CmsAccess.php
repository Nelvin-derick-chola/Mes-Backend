<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CmsAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        // Check if user has CMS access
        if (!$user || !$user->hasPermissionTo('access_cms')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. CMS access required.'
            ], 403);
        }
        
        return $next($request);
    }
}