<?php

namespace App\Services;

use App\Models\ServiceCategory;
use App\Actions\CreateServiceCategoryAction;
use App\Actions\UpdateServiceCategoryAction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ServiceCategoryService
{
    public function __construct(
        private CreateServiceCategoryAction $createAction,
        private UpdateServiceCategoryAction $updateAction
    ) {}
    
    /**
     * Create a new service category
     */
    public function create(array $data): ServiceCategory
    {
        return $this->createAction->execute($data);
    }
    
    /**
     * Update an existing service category
     */
    public function update(ServiceCategory $category, array $data): ServiceCategory
    {
        return $this->updateAction->execute($category, $data);
    }
    
    /**
     * Delete a service category
     */
    public function delete(ServiceCategory $category): bool
    {
        // Check if category has associated services
        if ($category->services()->exists()) {
            throw new \Exception('Cannot delete category with associated services. Please reassign or delete the services first.');
        }
        
        return $category->delete();
    }
    
    /**
     * Get paginated list for admin
     */
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return ServiceCategory::withCount('services')
            ->ordered()
            ->paginate($perPage);
    }
    
    /**
     * Get all active categories (for public dropdowns)
     */
    public function getAllActive(): Collection
    {
        return ServiceCategory::active()
            ->ordered()
            ->get(['uuid', 'name', 'slug', 'icon', 'color', 'description']);
    }
    
    /**
     * Get categories for homepage display
     */
    public function getForHomepage(): Collection
    {
        return ServiceCategory::active()
            ->where('show_on_homepage', true)
            ->ordered()
            ->get();
    }
    
    /**
     * Get single category by UUID
     */
    public function getByUuid(string $uuid): ?ServiceCategory
    {
        return ServiceCategory::withCount('services')
            ->where('uuid', $uuid)
            ->first();
    }
    
    /**
     * Toggle active status
     */
    public function toggleActive(ServiceCategory $category): ServiceCategory
    {
        $category->update(['is_active' => !$category->is_active]);
        return $category->fresh();
    }
    
    /**
     * Toggle homepage display status
     */
    public function toggleHomepage(ServiceCategory $category): ServiceCategory
    {
        $category->update(['show_on_homepage' => !$category->show_on_homepage]);
        return $category->fresh();
    }
}