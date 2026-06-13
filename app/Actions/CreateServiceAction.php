<?php
namespace App\Actions;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateServiceAction
{
    public function execute(array $data): Service
    {
        // Handle image upload
        if (isset($data['image']) && $data['image']) {
            $data['image'] = $this->uploadImage($data['image'], 'services');
        }
        
        // Handle banner image upload
        if (isset($data['banner_image']) && $data['banner_image']) {
            $data['banner_image'] = $this->uploadImage($data['banner_image'], 'services/banners');
        }
        
        // Convert category UUID to ID
        if (isset($data['service_category_uuid'])) {
            $category = ServiceCategory::where('uuid', $data['service_category_uuid'])->first();
            $data['service_category_id'] = $category->id;
            unset($data['service_category_uuid']);
        }
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        // Filter features to remove empty values
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = array_values(array_filter($data['features']));
        }
        
        return Service::create($data);
    }
    
    private function uploadImage($image, string $folder): string
    {
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $path = $folder . '/' . date('Y/m/d');
        return $image->storeAs($path, $filename, 'public');
    }
}