<?php
namespace App\Actions;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateServiceAction
{
    public function execute(Service $service, array $data): Service
    {
        // Handle image upload
        if (isset($data['image']) && $data['image']) {
            // Delete old image
            if ($service->image && Storage::disk('public')->exists($service->image)) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $this->uploadImage($data['image'], 'services');
        }
        
        // Handle banner image upload
        if (isset($data['banner_image']) && $data['banner_image']) {
            if ($service->banner_image && Storage::disk('public')->exists($service->banner_image)) {
                Storage::disk('public')->delete($service->banner_image);
            }
            $data['banner_image'] = $this->uploadImage($data['banner_image'], 'services/banners');
        }
        
        // Convert category UUID to ID
        if (isset($data['service_category_uuid'])) {
            $category = ServiceCategory::where('uuid', $data['service_category_uuid'])->first();
            $data['service_category_id'] = $category->id;
            unset($data['service_category_uuid']);
        }
        
        // Generate slug if name changed and slug not provided
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        // Filter features
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = array_values(array_filter($data['features']));
        }
        
        $service->update($data);
        
        return $service->fresh();
    }
    
    private function uploadImage($image, string $folder): string
    {
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $path = $folder . '/' . date('Y/m/d');
        return $image->storeAs($path, $filename, 'public');
    }
}