<?php
namespace App\Exceptions;
use Exception;

class ServiceCategoryException extends Exception
{
    protected $categoryId;
    protected $serviceCount;
    
    public static function hasServices(int $categoryId, int $serviceCount): self
    {
        $exception = new static(
            "Cannot delete category with {$serviceCount} associated services"
        );
        $exception->categoryId = $categoryId;
        $exception->serviceCount = $serviceCount;
        
        return $exception;
    }
    
    public function getCategoryId(): int
    {
        return $this->categoryId;
    }
    
    public function getServiceCount(): int
    {
        return $this->serviceCount;
    }
    
    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => [
                'category' => [
                    "This category has {$this->serviceCount} service(s). " .
                    "Please reassign or delete them first."
                ]
            ]
        ], 422);
    }
}