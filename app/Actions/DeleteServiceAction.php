<?php

namespace App\Actions;

use App\Models\Service;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteServiceAction
{

    public function execute(Service $service): bool
    {
        // Delete associated images if they exist
        $this->deleteFiles($service);

        //Soft delete the service
        $result = $service->delete();

        if ($result) {
            Log::info('Service deleted via action', [
                'service_id' => $service->id,
                'name' => $service->name,
            ]);
        }

        return $result;
    }

    //Delete all associated image files.
    protected function deleteFiles(Service $service): void
    {
        $disk = config('filesystems.default_public', 'public');

        $files = [
            'image' => $service->image,
            'banner_image' => $service->banner_image,
        ];

        foreach ($files as $type => $path) {
            if ($path && Storage::disk($disk)->exists($path)) {
                $deleted = Storage::disk($disk)->delete($path);
                if ($deleted) {
                    Log::debug("Service {$type} deleted", [
                        'service_id' => $service->id,
                        'path' => $path,
                    ]);
                }
            }
        }
    }

    //Execute the action to permanently delete a service (force delete).
    public function forceDelete(Service $service): bool
    {
        //Delete associated images before permanent removal
        $this->deleteFiles($service);

        //Force delete the service
        $result = $service->forceDelete();

        if ($result) {
            Log::info('Service force deleted via action', [
                'service_id' => $service->id,
                'name' => $service->name,
            ]);
        }

        return $result;
    }

    //Execute the action to restore a soft-deleted service.
    public function restore(Service $service): bool
    {
        $result = $service->restore();

        if ($result) {
            Log::info('Service restored via action', [
                'service_id' => $service->id,
                'name' => $service->name,
            ]);
        }

        return $result;
    }
}