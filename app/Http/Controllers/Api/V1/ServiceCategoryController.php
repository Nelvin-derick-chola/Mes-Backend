<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceCategory\StoreServiceCategoryRequest;
use App\Http\Requests\ServiceCategory\UpdateServiceCategoryRequest;
use App\Http\Resources\ServiceCategoryCollection;
use App\Http\Resources\ServiceCategoryResource;
use App\Services\ServiceCategoryService;
use App\Models\ServiceCategory;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ServiceCategoryController extends Controller
{
    use ApiResponseTrait;
    
    public function __construct(
        private ServiceCategoryService $categoryService
    ) {}
    
    /**
     * Get paginated list of service categories (Admin)
     */
    public function index(): JsonResponse
    {
        $categories = $this->categoryService->getPaginated();
        return $this->success(
            new ServiceCategoryCollection($categories),
            'Service categories retrieved successfully'
        );
    }
    
    /**
     * Get all active categories (Public - for dropdowns)
     */
    public function all(): JsonResponse
    {
        $categories = $this->categoryService->getAllActive();
        return $this->success(
            ServiceCategoryResource::collection($categories),
            'All service categories retrieved successfully'
        );
    }
    
    /**
     * Get categories for homepage
     */
    public function homepage(): JsonResponse
    {
        $categories = $this->categoryService->getForHomepage();
        return $this->success(
            ServiceCategoryResource::collection($categories),
            'Homepage service categories retrieved successfully'
        );
    }
    
    /**
     * Create new service category
     */
    public function store(StoreServiceCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());
        return $this->success(
            new ServiceCategoryResource($category),
            'Service category created successfully',
            201
        );
    }
    
    /**
     * Get single service category
     */
    public function show(ServiceCategory $serviceCategory): JsonResponse
    {
        $serviceCategory->loadCount('services');
        return $this->success(
            new ServiceCategoryResource($serviceCategory),
            'Service category retrieved successfully'
        );
    }
    
    /**
     * Update service category
     */
    public function update(UpdateServiceCategoryRequest $request, ServiceCategory $serviceCategory): JsonResponse
    {
        $category = $this->categoryService->update($serviceCategory, $request->validated());
        return $this->success(
            new ServiceCategoryResource($category),
            'Service category updated successfully'
        );
    }
    
    /**
     * Delete service category
     */
    public function destroy(ServiceCategory $serviceCategory): JsonResponse
    {
        try {
            $this->categoryService->delete($serviceCategory);
            return $this->success(null, 'Service category deleted successfully');
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), [], 422);
        }
    }
    
    /**
     * Toggle active status
     */
    public function toggleActive(ServiceCategory $serviceCategory): JsonResponse
    {
        $category = $this->categoryService->toggleActive($serviceCategory);
        return $this->success(
            new ServiceCategoryResource($category),
            'Service category status updated successfully'
        );
    }
    
    /**
     * Toggle homepage display
     */
    public function toggleHomepage(ServiceCategory $serviceCategory): JsonResponse
    {
        $category = $this->categoryService->toggleHomepage($serviceCategory);
        return $this->success(
            new ServiceCategoryResource($category),
            'Homepage display status updated successfully'
        );
    }
}