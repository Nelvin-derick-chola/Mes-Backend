<?php

namespace App\Services;

use App\Models\Service;
use App\Actions\CreateServiceAction;
use App\Actions\UpdateServiceAction;
use App\Exceptions\ServiceException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ServiceService
{
    public function __construct(
        private CreateServiceAction $createAction,
        private UpdateServiceAction $updateAction
    ) {}
    
    public function create(array $data): Service
    {
        try {
            DB::beginTransaction();
            
            $service = $this->createAction->execute($data);
            
            DB::commit();
            
            Log::channel('services')->info('Service created', [
                'service_id' => $service->id,
                'name' => $service->name,
                'user_id' => auth()->id()
            ]);
            
            return $service;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create service', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            throw $e;
        }
    }
    
    public function update(Service $service, array $data): Service
    {
        try {
            DB::beginTransaction();
            
            $service = $this->updateAction->execute($service, $data);
            
            DB::commit();
            
            Log::channel('services')->info('Service updated', [
                'service_id' => $service->id,
                'name' => $service->name,
                'user_id' => auth()->id()
            ]);
            
            return $service;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update service', [
                'service_id' => $service->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    public function delete(Service $service): bool
    {
        try {
            DB::beginTransaction();
            
            // Delete associated images
            if ($service->image && \Storage::disk('public')->exists($service->image)) {
                \Storage::disk('public')->delete($service->image);
            }
            if ($service->banner_image && \Storage::disk('public')->exists($service->banner_image)) {
                \Storage::disk('public')->delete($service->banner_image);
            }
            
            $result = $service->delete();
            
            DB::commit();
            
            Log::channel('services')->info('Service deleted', [
                'service_id' => $service->id,
                'name' => $service->name,
                'user_id' => auth()->id()
            ]);
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete service', [
                'service_id' => $service->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return Service::with('category')
            ->ordered()
            ->paginate($perPage);
    }
    
    public function getByUuid(string $uuid): ?Service
    {
        $service = Service::with('category')->where('uuid', $uuid)->first();
        
        if (!$service) {
            throw ServiceException::notFound($uuid);
        }
        
        return $service;
    }
    
    public function getActiveForServicesPage(): \Illuminate\Database\Eloquent\Collection
    {
        return Service::with('category')
            ->active()
            ->forServicesPage()
            ->ordered()
            ->get();
    }
    
    public function getFeatured(): \Illuminate\Database\Eloquent\Collection
    {
        return Service::with('category')
            ->active()
            ->featured()
            ->ordered()
            ->take(8)
            ->get();
    }
    
    public function getForHomepage(): \Illuminate\Database\Eloquent\Collection
    {
        return Service::with('category')
            ->active()
            ->forHomepage()
            ->ordered()
            ->take(6)
            ->get();
    }
    
    public function getByCategory(string $categoryUuid): \Illuminate\Database\Eloquent\Collection
    {
        return Service::with('category')
            ->active()
            ->byCategory($categoryUuid)
            ->ordered()
            ->get();
    }
    
    public function toggleActive(Service $service): Service
    {
        $service->update(['is_active' => !$service->is_active]);
        
        Log::channel('services')->info('Service status toggled', [
            'service_id' => $service->id,
            'is_active' => $service->is_active,
            'user_id' => auth()->id()
        ]);
        
        return $service;
    }
    
    public function toggleFeatured(Service $service): Service
    {
        $service->update(['is_featured' => !$service->is_featured]);
        
        Log::channel('services')->info('Service featured status toggled', [
            'service_id' => $service->id,
            'is_featured' => $service->is_featured,
            'user_id' => auth()->id()
        ]);
        
        return $service;
    }
}
