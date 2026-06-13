<?php

namespace App\Services;

use App\Models\Media;
use App\Actions\Media\UploadMediaAction;
use App\Actions\Media\DeleteMediaAction;
use App\Actions\Media\ReorderMediaAction;
use App\Actions\Media\AttachMediaToModelAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class MediaService
{
    protected $uploadMediaAction;
    protected $deleteMediaAction;
    protected $reorderMediaAction;
    protected $attachMediaToModelAction;

    public function __construct(
        UploadMediaAction $uploadMediaAction,
        DeleteMediaAction $deleteMediaAction,
        ReorderMediaAction $reorderMediaAction,
        AttachMediaToModelAction $attachMediaToModelAction
    ) {
        $this->uploadMediaAction = $uploadMediaAction;
        $this->deleteMediaAction = $deleteMediaAction;
        $this->reorderMediaAction = $reorderMediaAction;
        $this->attachMediaToModelAction = $attachMediaToModelAction;
    }

    /**
     * Upload a file
     */
    public function upload(
        UploadedFile $file,
        string $collectionName = 'default',
        ?Model $model = null,
        array $customProperties = []
    ): Media {
        return $this->uploadMediaAction->execute(
            $file,
            $model ? get_class($model) : null,
            $model ? $model->getKey() : null,
            $collectionName,
            $customProperties
        );
    }

    /**
     * Delete a media file
     */
    public function delete(string $uuid): bool
    {
        return $this->deleteMediaAction->execute($uuid);
    }

    /**
     * Reorder media items
     */
    public function reorder(array $items): Collection
    {
        return $this->reorderMediaAction->execute($items);
    }

    /**
     * Attach media to a model
     */
    public function attachToModel(string $mediaUuid, Model $model, string $collectionName = 'default'): Media
    {
        return $this->attachMediaToModelAction->execute($mediaUuid, $model, $collectionName);
    }

    /**
     * Get media for a specific model
     */
    public function getForModel(Model $model, string $collectionName = 'default'): Collection
    {
        return Media::where('model_type', get_class($model))
            ->where('model_id', $model->getKey())
            ->where('collection_name', $collectionName)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get media by UUID
     */
    public function findByUuid(string $uuid): ?Media
    {
        return Media::where('uuid', $uuid)->firstOrFail();
    }

    /**
     * Get all media (with optional filters)
     */
    public function getAll(array $filters = [], int $perPage = 20)
    {
        $query = Media::query();

        if (isset($filters['collection'])) {
            $query->where('collection_name', $filters['collection']);
        }

        if (isset($filters['mime_type'])) {
            $query->where('mime_type', 'like', $filters['mime_type'] . '%');
        }

        if (isset($filters['model_type'])) {
            $query->where('model_type', $filters['model_type']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Update custom properties
     */
    public function updateCustomProperties(string $uuid, array $properties): Media
    {
        $media = Media::where('uuid', $uuid)->firstOrFail();
        
        $media->update([
            'custom_properties' => array_merge($media->custom_properties ?? [], $properties)
        ]);
        
        return $media->fresh();
    }
}