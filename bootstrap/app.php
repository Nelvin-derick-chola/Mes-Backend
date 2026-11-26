<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use App\Exceptions\CategoryHasServicesException; 
use App\Exceptions\CategoryHasMembersException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ✅ CORS MUST BE FIRST - before any other middleware
        $middleware->prepend(\App\Http\Middleware\Cors::class);
        
       // 'cms.access' => \App\Http\Middleware\CmsAccess::class;
       //$middleware ->prepend(\App\Http\Middleware\CmsAccess::class);

        // ✅ Also register in the global stack
        $middleware->append(\App\Http\Middleware\Cors::class);
    })
    
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated. Please login.',
                    'errors' => ['auth' => ['Invalid or expired token.']],
                ], 401);
            }
        });


          
    //andle rate limit exceptions
    $exceptions->renderable(function (ThrottleRequestsException $e, $request) {
        if ($request->is('api/*') || $request->expectsJson()) {
            $retryAfter = $e->getHeaders()['Retry-After'] ?? 60;

            return response()->json([
                'status' => 'error',
                'message' => 'Too many requests. Please try again later.',
                'errors' => [
                    'rate_limit' => ["Rate limit exceeded. Try again in {$retryAfter} seconds."],
                ],
                'code' => 429,
            ], 429, ['Retry-After' => $retryAfter]);
        }
    });


    $exceptions->renderable(function (CategoryHasMembersException $e, $request) {
    if ($request->is('api/*') || $request->expectsJson()) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'errors' => [
                'category' => ['This category cannot be deleted because it has associated team members.']
            ],
            'code' => 422,
        ], 422);
    }}); 


        $exceptions->renderable(function (CategoryHasServicesException $e, $request) {
        if ($request->is('api/*') || $request->expectsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'errors' => [
                    'category' => ['This category cannot be deleted because it has associated services.']
                ],
                'code' => 422,
            ], 422);
        }
    });

        
    })  ->create();

