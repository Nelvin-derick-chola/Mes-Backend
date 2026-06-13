<?php
namespace App\Exceptions;

use Exception;
class ServiceException extends Exception
{
    protected $serviceId;
    
    public static function notFound(string $uuid): self
    {
        return new static("Service with UUID {$uuid} not found");
    }
    
    public static function duplicateSlug(string $slug): self
    {
        return new static("A service with slug '{$slug}' already exists");
    }
    
    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => null
        ], $this->getCode() ?: 404);
    }
}