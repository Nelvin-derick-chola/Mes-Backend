<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class DeleteMediaAction
{
    public function execute(string $uuid): bool
    {
        $media = Media::where('uuid', $uuid)->firstOrFail();
        
        // Delete the physical file
        if (Storage::disk($media->disk)->exists($media->path)) {
            Storage::disk($media->disk)->delete($media->path);
        }
        
        // Delete thumbnail if exists
        if ($media->thumbnail_path && Storage::disk($media->disk)->exists($media->thumbnail_path)) {
            Storage::disk($media->disk)->delete($media->thumbnail_path);
        }
        
        // Delete database record
        return $media->delete();
    }
}