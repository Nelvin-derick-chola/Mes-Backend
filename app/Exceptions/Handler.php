<?php
namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // Log with context
            if (app()->environment('production')) {
                Log::error($e->getMessage(), [
                    'exception' => get_class($e),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        });
    }
    
    public function render($request, Throwable $e)
    {
        // API specific exceptions
        if ($request->expectsJson() || $request->is('api/*')) {
            return $this->handleApiException($request, $e);
        }
        
        return parent::render($request, $e);
    }
    
    private function handleApiException($request, Throwable $e)
    {
        // Model not found (404)
        if ($e instanceof ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Resource not found',
                'errors' => null
            ], 404);
        }
        
        // Route not found
        if ($e instanceof NotFoundHttpException) {
            return response()->json([
                'success' => false,
                'message' => 'Endpoint not found',
                'errors' => null
            ], 404);
        }
        
        // Validation errors (422)
        if ($e instanceof ValidationException) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        }
        
        // Custom service category exception
        if ($e instanceof ServiceCategoryException) {
            return $e->render();
        }
        
        // Custom service exception
        if ($e instanceof ServiceException) {
            return $e->render();
        }
        
        // Database errors (production friendly)
        if (app()->environment('production')) {
            return response()->json([
                'success' => false,
                'message' => 'Server error. Please try again later.',
                'errors' => null
            ], 500);
        }
        
        // Development - show full error
        return parent::render($request, $e);
    }
}