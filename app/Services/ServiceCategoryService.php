<?php

namespace App\Services;

use App\Models\ServiceCategory;
use App\Actions\CreateServiceCategoryAction;
use App\Actions\UpdateServiceCategoryAction;
use App\Exceptions\DuplicateSlugException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exceptions\CategoryHasServicesException; 

class ServiceCategoryService
{
    public function __construct(
        private CreateServiceCategoryAction $createAction,
        private UpdateServiceCategoryAction $updateAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    //Get paginated categories for admin.
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'service_categories_admin_' . $perPage;

        return Cache::remember($cacheKey, 3600, function () use ($perPage) {
            return ServiceCategory::withCount('services')
                ->ordered()
                ->paginate($perPage);
        });
    }

    //Get all active categories (for public).
    public function getActive(): Collection
    {
        return Cache::remember('service_categories_active', 3600, function () {
            return ServiceCategory::active()
                ->ordered()
                ->get(['id', 'name', 'slug', 'icon', 'color', 'description']);
        });
    }

    //Get categories for homepage.
    public function getForHomepage(): Collection
    {
        return Cache::remember('service_categories_homepage', 3600, function () {
            return ServiceCategory::active()
                ->where('show_on_homepage', true)
                ->ordered()
                ->get();
        });
    }

    //Get a single category by UUID (public).
    public function getByUuid(string $uuid): ?ServiceCategory
    {
        $cacheKey = 'service_category_' . $uuid;

        return Cache::remember($cacheKey, 3600, function () use ($uuid) {
            return ServiceCategory::withCount('services')
                ->where('uuid', $uuid)
                ->first();
        });
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions and events)
    // ──────────────────────────────────────────────────────────────

    //Create a new service category.
    public function create(array $data): ServiceCategory
    {
        $category = DB::transaction(function () use ($data) {
            $category = $this->createAction->execute($data);
            $this->clearCache();
            return $category;
        });

        // 🔥 Fire event if needed
        // event(new ServiceCategoryCreated($category));

        Log::info('Service category created', [
            'category_id' => $category->id,
            'name' => $category->name,
            'user_id' => auth()->id(),
        ]);

        return $category;
    }

    /**
     * Update an existing service category.
     *
     * @param ServiceCategory $category
     * @param array<string, mixed> $data
     * @return ServiceCategory
     * @throws DuplicateSlugException
     */
    public function update(ServiceCategory $category, array $data): ServiceCategory
    {
        $updatedCategory = DB::transaction(function () use ($category, $data) {
            $updated = $this->updateAction->execute($category, $data);
            $this->clearCache();
            return $updated;
        });

        // event(new ServiceCategoryUpdated($updatedCategory));

        Log::info('Service category updated', [
            'category_id' => $updatedCategory->id,
            'name' => $updatedCategory->name,
            'changes' => array_keys($data),
            'user_id' => auth()->id(),
        ]);

        return $updatedCategory;
    }

    /**
     * Delete a service category (soft delete).
     *
     * @param ServiceCategory $category
     * @return bool
     * @throws \Exception
     */
    public function delete(ServiceCategory $category): bool
    {

         //Check if category has associated services
         if ($category->services()->exists()) {
             throw new CategoryHasServicesException($category->name);
         }
        $result = DB::transaction(function () use ($category) {
            $result = $category->delete();
            $this->clearCache();
            return $result;
        });

        if ($result) {
            // event(new ServiceCategoryDeleted($category));
            Log::info('Service category deleted', [
                'category_id' => $category->id,
                'name' => $category->name,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    /**
     * Toggle active status.
     *
     * @param ServiceCategory $category
     * @return ServiceCategory
     */
    public function toggleActive(ServiceCategory $category): ServiceCategory
    {
        return DB::transaction(function () use ($category) {
            $category->is_active = !$category->is_active;
            $category->save();
            $this->clearCache();
            return $category->refresh();
        });
    }

    /**
     * Toggle homepage display status.
     *
     * @param ServiceCategory $category
     * @return ServiceCategory
     */
    public function toggleHomepage(ServiceCategory $category): ServiceCategory
    {
        return DB::transaction(function () use ($category) {
            $category->show_on_homepage = !$category->show_on_homepage;
            $category->save();
            $this->clearCache();
            return $category->refresh();
        });
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Clear all service category-related caches.
     *
     * @return void
     */
    private function clearCache(): void
    {
        Cache::forget('service_categories_admin_*');
        Cache::forget('service_categories_active');
        Cache::forget('service_categories_homepage');
        // If you want to clear individual category caches, you'd need a prefix-based approach.

        if (config('cache.default') === 'redis') {
            Cache::tags(['service_categories'])->flush();
        } else {
            Cache::flush();
        }
    }
}