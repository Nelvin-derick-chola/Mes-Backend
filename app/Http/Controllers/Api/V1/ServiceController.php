<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Service\StoreServiceRequest;
use App\Http\Requests\Service\UpdateServiceRequest;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\ServiceCollection;
use App\Services\ServiceService;
use App\Models\Service;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private ServiceService $serviceService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    public function all(): JsonResponse
    {
        $services = $this->serviceService->getActiveForServicesPage();
        return $this->success(
            ServiceResource::collection($services),
            'Services retrieved successfully'
        );
    }

    public function featured(): JsonResponse
    {
        $services = $this->serviceService->getFeatured();
        return $this->success(
            ServiceResource::collection($services),
            'Featured services retrieved successfully'
        );
    }

    public function homepage(): JsonResponse
    {
        $services = $this->serviceService->getForHomepage();
        return $this->success(
            ServiceResource::collection($services),
            'Homepage services retrieved successfully'
        );
    }

    public function byCategory(int $categoryId): JsonResponse
    {
        $services = $this->serviceService->getByCategory($categoryId);
        return $this->success(
            ServiceResource::collection($services),
            'Services by category retrieved successfully'
        );
    }

    public function show(Service $service): JsonResponse
    {
        if (!$service->is_active) {
            return $this->error('Service not available', [], 404);
        }
        return $this->success(
            new ServiceResource($service->load('category')),
            'Service retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Service::class);
        $perPage = min($request->get('per_page', 20), 100);
        $services = $this->serviceService->getPaginated($perPage);
        return $this->success(
            new ServiceCollection($services),
            'Services retrieved successfully'
        );
    }

    public function store(StoreServiceRequest $request): JsonResponse
    {
        $this->authorize('create', Service::class);
        $service = $this->serviceService->create($request->validated());
        return $this->success(
            new ServiceResource($service->load('category')),
            'Service created successfully',
            201
        );
    }

    public function update(UpdateServiceRequest $request, Service $service): JsonResponse
    {
        $this->authorize('update', $service);
        $updatedService = $this->serviceService->update($service, $request->validated());
        return $this->success(
            new ServiceResource($updatedService->load('category')),
            'Service updated successfully'
        );
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->authorize('delete', $service);
        $this->serviceService->delete($service);
        return $this->success(null, 'Service deleted successfully');
    }

    public function toggleActive(Service $service): JsonResponse
    {
        $this->authorize('update', $service);
        $updatedService = $this->serviceService->toggleActive($service);
        return $this->success(
            new ServiceResource($updatedService),
            $updatedService->is_active ? 'Service activated' : 'Service deactivated'
        );
    }

    public function toggleFeatured(Service $service): JsonResponse
    {
        $this->authorize('update', $service);
        $updatedService = $this->serviceService->toggleFeatured($service);
        return $this->success(
            new ServiceResource($updatedService),
            $updatedService->is_featured ? 'Service featured' : 'Service unfeatured'
        );
    }
}