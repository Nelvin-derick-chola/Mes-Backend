<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceCategory\StoreServiceCategoryRequest;
use App\Http\Requests\ServiceCategory\UpdateServiceCategoryRequest;
use App\Http\Resources\ServiceCategoryResource;
use App\Http\Resources\ServiceCategoryCollection;
use App\Services\ServiceCategoryService;
use App\Models\ServiceCategory;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private ServiceCategoryService $categoryService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    //Get all active service categories (public endpoint).
    public function all(): JsonResponse
    {
        $categories = $this->categoryService->getActive();

        return $this->success(
            ServiceCategoryResource::collection($categories),
            'Service categories retrieved successfully'
        );
    }

    //Get categories for homepage (public endpoint).
    public function homepage(): JsonResponse
    {
        $categories = $this->categoryService->getForHomepage();

        return $this->success(
            ServiceCategoryResource::collection($categories),
            'Homepage service categories retrieved successfully'
        );
    }

    //Get a single service category (public endpoint).
    public function show(ServiceCategory $serviceCategory): JsonResponse
    {
        // 🔥 Only show active categories to the public
        if (!$serviceCategory->is_active) {
            return $this->error('Service category not available', [], 404);
        }

        $serviceCategory->loadCount('services');

        return $this->success(
            new ServiceCategoryResource($serviceCategory),
            'Service category retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────


    //Get all service categories (admin endpoint).
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', ServiceCategory::class);

        $perPage = min($request->get('per_page', 20), 100);
        $categories = $this->categoryService->getPaginated($perPage);

        return $this->success(
            new ServiceCategoryCollection($categories),
            'Service categories retrieved successfully'
        );
    }

    //Create a new service category.
    public function store(StoreServiceCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', ServiceCategory::class);

        $category = $this->categoryService->create($request->validated());

        return $this->success(
            new ServiceCategoryResource($category),
            'Service category created successfully',
            201
        );
    }

    //Update an existing service category.
    public function update(UpdateServiceCategoryRequest $request, ServiceCategory $serviceCategory): JsonResponse
    {
        $this->authorize('update', $serviceCategory);

        $category = $this->categoryService->update($serviceCategory, $request->validated());

        return $this->success(
            new ServiceCategoryResource($category),
            'Service category updated successfully'
        );
    }

    //Delete a service category (soft delete).
    public function destroy(ServiceCategory $serviceCategory): JsonResponse
    {
        $this->authorize('delete', $serviceCategory);

        $this->categoryService->delete($serviceCategory);

        return $this->success(null, 'Service category deleted successfully');
    }

    //Toggle active status of a service category.
    public function toggleActive(ServiceCategory $serviceCategory): JsonResponse
    {
        $this->authorize('update', $serviceCategory);

        $category = $this->categoryService->toggleActive($serviceCategory);

        return $this->success(
            new ServiceCategoryResource($category),
            $category->is_active ? 'Service category activated' : 'Service category deactivated'
        );
    }

    //Toggle homepage display status of a service category.
    public function toggleHomepage(ServiceCategory $serviceCategory): JsonResponse
    {
        $this->authorize('update', $serviceCategory);

        $category = $this->categoryService->toggleHomepage($serviceCategory);

        return $this->success(
            new ServiceCategoryResource($category),
            $category->show_on_homepage ? 'Added to homepage' : 'Removed from homepage'
        );
    }
}