<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Support\Facades\Log;

class DeleteMediaAction
{
    /**
     * Execute the action to delete a media item.
     * Removes the physical files and soft-deletes the DB record.
     *
     * @param Media $media
     * @return bool
     */
    public function execute(Media $media): bool
    {
        // 🔥 Delete the physical files
        try {
            $media->deleteFiles();
        } catch (\Exception $e) {
            Log::warning('Failed to delete media files', [
                'media_id' => $media->id,
                'path' => $media->path,
                'error' => $e->getMessage(),
            ]);
            // 🔥 Continue — the DB record still gets deleted
        }

        // 🔥 Soft delete the DB record
        return $media->delete();
    }

    /**
     * Execute the action to force delete a media item (permanent).
     *
     * @param Media $media
     * @return bool
     */
    public function forceDelete(Media $media): bool
    {
        // 🔥 Delete the files
        try {
            $media->deleteFiles();
        } catch (\Exception $e) {
            Log::warning('Failed to delete media files during force delete', [
                'media_id' => $media->id,
                'error' => $e->getMessage(),
            ]);
        }

        // 🔥 Force delete the DB record
        return $media->forceDelete();
    }

    /**
     * Execute the action to restore a soft-deleted media item.
     *
     * @param Media $media
     * @return bool
     */
    public function restore(Media $media): bool
    {
        return $media->restore();
    }
}