<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\ServiceCollection;
use App\Http\Resources\ServiceResource;
use App\Services\ServiceService;
use App\Models\Service;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ServiceController extends Controller
{
    use ApiResponseTrait;
    
    public function __construct(
        private ServiceService $serviceService
    ) {}
    
    /**
     * Get paginated list of services (Admin)
     */
    public function index(): JsonResponse
    {
        $services = $this->serviceService->getPaginated();
        return $this->success(
            new ServiceCollection($services),
            'Services retrieved successfully'
        );
    }
    
    /**
     * Get all active services for public display
     * ✅ ADD THIS METHOD
     */
    public function all(): JsonResponse
    {
        $services = $this->serviceService->getActiveForServicesPage();
        return $this->success(
            ServiceResource::collection($services),
            'Services retrieved successfully'
        );
    }
    
    /**
     * Get featured services (Public)
     */
    public function featured(): JsonResponse
    {
        $services = $this->serviceService->getFeatured();
        return $this->success(
            ServiceResource::collection($services),
            'Featured services retrieved successfully'
        );
    }
    
    /**
     * Get services for homepage (Public)
     */
    public function homepage(): JsonResponse
    {
        $services = $this->serviceService->getForHomepage();
        return $this->success(
            ServiceResource::collection($services),
            'Homepage services retrieved successfully'
        );
    }
    
    /**
     * Get services by category (Public)
     */
    public function byCategory(string $categoryUuid): JsonResponse
    {
        $services = $this->serviceService->getByCategory($categoryUuid);
        return $this->success(
            ServiceResource::collection($services),
            'Services by category retrieved successfully'
        );
    }
    
    /**
     * Create new service (Admin)
     */
    public function store(StoreServiceRequest $request): JsonResponse
    {
        $service = $this->serviceService->create($request->validated());
        return $this->success(
            new ServiceResource($service->load('category')),
            'Service created successfully',
            201
        );
    }
    
    /**
     * Get single service (Public)
     */
    public function show(Service $service): JsonResponse
    {
        return $this->success(
            new ServiceResource($service->load('category')),
            'Service retrieved successfully'
        );
    }
    
    /**
     * Update service (Admin)
     */
    public function update(UpdateServiceRequest $request, Service $service): JsonResponse
    {
        $service = $this->serviceService->update($service, $request->validated());
        return $this->success(
            new ServiceResource($service->load('category')),
            'Service updated successfully'
        );
    }
    
    /**
     * Delete service (Admin)
     */
    public function destroy(Service $service): JsonResponse
    {
        $this->serviceService->delete($service);
        return $this->success(null, 'Service deleted successfully');
    }
    
    /**
     * Toggle active status (Admin)
     */
    public function toggleActive(Service $service): JsonResponse
    {
        $service = $this->serviceService->toggleActive($service);
        return $this->success(
            new ServiceResource($service),
            'Service status updated successfully'
        );
    }
    
    /**
     * Toggle featured status (Admin)
     */
    public function toggleFeatured(Service $service): JsonResponse
    {
        $service = $this->serviceService->toggleFeatured($service);
        return $this->success(
            new ServiceResource($service),
            'Service featured status updated successfully'
        );
    }
}