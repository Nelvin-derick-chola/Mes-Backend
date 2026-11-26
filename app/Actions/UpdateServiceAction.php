<?php

namespace App\Actions;

use App\Models\Service;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateServiceAction
{

    public function execute(Service $service, array $data): Service
    {
        // Prepare the data
        $data = $this->prepareData($service, $data);

        // Handle image upload (delete old, upload new)
        if (isset($data['image']) && $data['image']) {
            // Delete old image if exists
            if ($service->image) {
                $this->deleteFile($service->image);
            }
            $data['image'] = $this->uploadImage($data['image'], 'services');
        }

        // Handle banner image upload (delete old, upload new)
        if (isset($data['banner_image']) && $data['banner_image']) {
            if ($service->banner_image) {
                $this->deleteFile($service->banner_image);
            }
            $data['banner_image'] = $this->uploadImage($data['banner_image'], 'services/banners');
        }

        // Update the service
        $service->update($data);

        // Refresh the model to get the latest data
        return $service->refresh();
    }

    //Prepare the data before updating the service.
    protected function prepareData(Service $service, array $data): array
    {
        //Generate slug from name if name changed and slug not provided
        if (isset($data['name']) && (empty($data['slug']) || !isset($data['slug']))) {
            $data['slug'] = Str::slug($data['name']);
        }

        //Filter features to remove empty values
        if (isset($data['features']) && is_array($data['features'])) {
            $data['features'] = array_values(array_filter($data['features'], function ($value) {
                return $value !== null && $value !== '';
            }));
        }

        //Ensure features is always an array
        if (isset($data['features']) && !is_array($data['features'])) {
            $data['features'] = [];
        }

        //Ensure meta_data is an array if provided
        if (isset($data['meta_data']) && !is_array($data['meta_data'])) {
            $data['meta_data'] = [];
        }

        //Remove any fields that shouldn't be mass-assigned
        unset($data['image_url'], $data['banner_image_url'], $data['category_name']);

        return $data;
    }

    //Upload an image to the specified folder.
    protected function uploadImage($image, string $folder): string
    {
        try {
            // Generate a unique filename
            $filename = time() . '_' . Str::random(16) . '.' . $image->getClientOriginalExtension();

            // Define the storage path
            $path = $folder . '/' . date('Y/m/d');

            // Get the configured disk
            $disk = config('filesystems.default_public', 'public');

            // Store the file
            $storedPath = $image->storeAs($path, $filename, $disk);

            if (!$storedPath) {
                throw new \RuntimeException('Failed to upload image.');
            }

            Log::info('Service image uploaded', [
                'path' => $storedPath,
                'disk' => $disk,
            ]);

            return $storedPath;
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to upload image: ' . $e->getMessage());
        }
    }

    //Delete a file from storage.
    protected function deleteFile(string $path): bool
    {
        $disk = config('filesystems.default_public', 'public');

        if (Storage::disk($disk)->exists($path)) {
            $deleted = Storage::disk($disk)->delete($path);

            if ($deleted) {
                Log::info('Service image deleted', [
                    'path' => $path,
                    'disk' => $disk,
                ]);
            }

            return $deleted;
        }

        return false;
    }
}