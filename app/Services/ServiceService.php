<?php

namespace App\Services;

use App\Models\Service;
use App\Actions\CreateServiceAction;
use App\Actions\UpdateServiceAction;
use App\Exceptions\ServiceException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage; 

class ServiceService
{
    public function __construct(
        private CreateServiceAction $createAction,
        private UpdateServiceAction $updateAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    //Get paginated services for admin.
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'services_admin_' . $perPage;

        return Cache::remember($cacheKey, 3600, function () use ($perPage) {
            return Service::with('category')
                ->ordered()
                ->paginate($perPage);
        });
    }

    //Get active services for the public services page.
    public function getActiveForServicesPage(): Collection
    {
        return Cache::remember('services_public', 3600, function () {
            return Service::with('category')
                ->active()
                ->forServicesPage()
                ->ordered()
                ->get();
        });
    }

    //Get featured services.
    public function getFeatured(): Collection
    {
        return Cache::remember('services_featured', 3600, function () {
            return Service::with('category')
                ->active()
                ->featured()
                ->ordered()
                ->take(8)
                ->get();
        });
    }

    //Get services for homepage.
    public function getForHomepage(): Collection
    {
        return Cache::remember('services_homepage', 3600, function () {
            return Service::with('category')
                ->active()
                ->forHomepage()
                ->ordered()
                ->take(6)
                ->get();
        });
    }

    //Get services by category ID.
    public function getByCategory(int $categoryId): Collection
    {
        $cacheKey = 'services_category_' . $categoryId;

        return Cache::remember($cacheKey, 3600, function () use ($categoryId) {
            return Service::with('category')
                ->active()
                ->where('service_category_id', $categoryId)
                ->ordered()
                ->get();
        });
    }

    //Get a single service by ID.
    public function getById(int $id): ?Service
    {
        $cacheKey = 'service_' . $id;

        return Cache::remember($cacheKey, 3600, function () use ($id) {
            return Service::with('category')->find($id);
        });
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions and cache clearing)
    // ──────────────────────────────────────────────────────────────

    //Create a new service.
    public function create(array $data): Service
    {
        $service = DB::transaction(function () use ($data) {
            $service = $this->createAction->execute($data);
            $this->clearCache();
            return $service;
        });

        Log::channel('services')->info('Service created', [
            'service_id' => $service->id,
            'name' => $service->name,
            'user_id' => auth()->id(),
        ]);

        return $service;
    }

    //Update an existing service.
    public function update(Service $service, array $data): Service
    {
        $updatedService = DB::transaction(function () use ($service, $data) {
            $updated = $this->updateAction->execute($service, $data);
            $this->clearCache();
            return $updated;
        });

        Log::channel('services')->info('Service updated', [
            'service_id' => $updatedService->id,
            'name' => $updatedService->name,
            'user_id' => auth()->id(),
        ]);

        return $updatedService;
    }

    //Delete a service (soft delete).
    public function delete(Service $service): bool
    {
        $result = DB::transaction(function () use ($service) {
            // 🔥 Delete associated images
            $disk = config('filesystems.default_public', 'public');
            if ($service->image && Storage::disk($disk)->exists($service->image)) {
                Storage::disk($disk)->delete($service->image);
            }
            if ($service->banner_image && Storage::disk($disk)->exists($service->banner_image)) {
                Storage::disk($disk)->delete($service->banner_image);
            }

            $result = $service->delete();
            $this->clearCache();
            return $result;
        });

        if ($result) {
            Log::channel('services')->info('Service deleted', [
                'service_id' => $service->id,
                'name' => $service->name,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    //Toggle active status.
    public function toggleActive(Service $service): Service
    {
        return DB::transaction(function () use ($service) {
            $service->is_active = !$service->is_active;
            $service->save();
            $this->clearCache();
            return $service->refresh();
        });
    }

    //Toggle featured status.
    public function toggleFeatured(Service $service): Service
    {
        return DB::transaction(function () use ($service) {
            $service->is_featured = !$service->is_featured;
            $service->save();
            $this->clearCache();
            return $service->refresh();
        });
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    //Clear all service-related caches.
    private function clearCache(): void
    {
        Cache::forget('services_admin_*');
        Cache::forget('services_public');
        Cache::forget('services_featured');
        Cache::forget('services_homepage');
        // Clear category-specific caches (we don't know the IDs, so we need to flush or use a tag)
        // Better: use tags with Redis. For file/database, we can either flush all or implement a prefix-based approach.
        // For simplicity, we'll flush all.
        Cache::flush();
    }
}