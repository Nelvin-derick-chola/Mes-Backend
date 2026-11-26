<?php

namespace App\Actions;

use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateServiceAction
{
     //Execute the action to create a new service.
    public function execute(array $data): Service
    {
        //Prepare the data
        $data = $this->prepareData($data);

        //Handle image upload
        if (isset($data['image']) && $data['image']) {
            $data['image'] = $this->uploadImage($data['image'], 'services');
        }

        // Handle banner image upload
        if (isset($data['banner_image']) && $data['banner_image']) {
            $data['banner_image'] = $this->uploadImage($data['banner_image'], 'services/banners');
        }

        //Create the service
        return Service::create($data);
    }

    //Prepare the data before creating the service.
    protected function prepareData(array $data): array
{
    // Map category_id to service_category_id
    if (isset($data['category_id'])) {
        $data['service_category_id'] = $data['category_id'];
        unset($data['category_id']);
    }

    // Generate slug if not provided
    if (empty($data['slug']) && !empty($data['name'])) {
        $data['slug'] = Str::slug($data['name']);
    }

    // Filter features to remove empty values
    if (isset($data['features']) && is_array($data['features'])) {
        $data['features'] = array_values(array_filter($data['features'], function ($value) {
            return $value !== null && $value !== '';
        }));
    }

    // Ensure features is always an array
    if (!isset($data['features']) || !is_array($data['features'])) {
        $data['features'] = [];
    }

    // Ensure meta_data is an array
    if (!isset($data['meta_data']) || !is_array($data['meta_data'])) {
        $data['meta_data'] = [];
    }

    // Remove any fields that shouldn't be mass-assigned
    unset($data['image_url'], $data['banner_image_url'], $data['category_name']);

    // Set default boolean values if not provided
    if (!isset($data['is_active'])) {
        $data['is_active'] = true;
    }
    if (!isset($data['is_featured'])) {
        $data['is_featured'] = false;
    }
    if (!isset($data['show_on_homepage'])) {
        $data['show_on_homepage'] = false;
    }
    if (!isset($data['show_on_services_page'])) {
        $data['show_on_services_page'] = true;
    }

    return $data;
}

    //Upload an image to the specified folder.
    protected function uploadImage($image, string $folder): string
    {
        try {
            // 🔥 Generate a unique filename
            $filename = time() . '_' . Str::random(16) . '.' . $image->getClientOriginalExtension();

            // 🔥 Define the storage path
            $path = $folder . '/' . date('Y/m/d');

            // 🔥 Get the configured disk
            $disk = config('filesystems.default_public', 'public');

            // 🔥 Store the file
            $storedPath = $image->storeAs($path, $filename, $disk);

            if (!$storedPath) {
                throw new \RuntimeException('Failed to upload image.');
            }

            return $storedPath;
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to upload image: ' . $e->getMessage());
        }
    }
}