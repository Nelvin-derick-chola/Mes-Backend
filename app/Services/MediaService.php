<?php

namespace App\Services;

use App\Actions\Media\AttachMediaToModelAction;
use App\Actions\Media\DeleteMediaAction;
use App\Actions\Media\ReorderMediaAction;
use App\Actions\Media\UploadMediaAction;
use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MediaService
{
    /**
     * Allowed polymorphic model types (must match request whitelist).
     */
    public const ALLOWED_MODELS = [
        'Page',
        'Section',
        'SectionItem',
        'Service',
        'ServiceCategory',
        'TeamMember',
        'TeamCategory',
        'Testimonial',
        'PageTemplate',
        'Setting',
    ];

    public function __construct(
        private UploadMediaAction $uploadAction,
        private DeleteMediaAction $deleteAction,
        private AttachMediaToModelAction $attachAction,
        private ReorderMediaAction $reorderAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get paginated media with optional filters.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'media_admin_' . md5(json_encode($filters) . $perPage);

        return Cache::remember($cacheKey, 3600, function () use ($filters, $perPage) {
            $query = Media::query();

            if (!empty($filters['collection'])) {
                $query->collection($filters['collection']);
            }

            if (!empty($filters['mime_type'])) {
                $query->where('mime_type', 'LIKE', $filters['mime_type'] . '%');
            }

            if (!empty($filters['model_type'])) {
                $modelClass = $this->resolveModelClass($filters['model_type']);
                if ($modelClass) {
                    $query->where('model_type', $modelClass);
                }
            }

            return $query->ordered()->paginate($perPage);
        });
    }

    /**
     * Get media for a specific model and collection.
     *
     * @param string $modelType
     * @param int $modelId
     * @param string|null $collection
     * @return Collection
     */
    public function getForModel(string $modelType, int $modelId, ?string $collection = null): Collection
    {
        $modelClass = $this->resolveModelClass($modelType);

        if (!$modelClass) {
            return new Collection();
        }

        $cacheKey = "media_{$modelType}_{$modelId}_" . ($collection ?? 'all');

        return Cache::remember($cacheKey, 3600, function () use ($modelClass, $modelId, $collection) {
            $query = Media::where('model_type', $modelClass)
                ->where('model_id', $modelId);

            if ($collection) {
                $query->collection($collection);
            }

            return $query->ordered()->get();
        });
    }

    /**
     * Find a media item by ID.
     */
    public function findById(int $id): Media
    {
        return Media::findOrFail($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions)
    // ──────────────────────────────────────────────────────────────

    /**
     * Upload a new media file.
     *
     * @param UploadedFile $file
     * @param array<string, mixed> $data
     * @return Media
     */
    public function upload(UploadedFile $file, array $data): Media
    {
        $media = DB::transaction(function () use ($file, $data) {
            $media = $this->uploadAction->execute($file, $data);
            $this->clearCache();
            return $media;
        });

        Log::info('Media uploaded', [
            'media_id' => $media->id,
            'file_name' => $media->file_name,
            'collection' => $media->collection_name,
            'size' => $media->size,
            'user_id' => auth()->id(),
        ]);

        return $media;
    }

    /**
     * Attach existing media to a model.
     *
     * @param int $mediaId
     * @param string $modelType
     * @param int $modelId
     * @param string $collection
     * @return Media
     * @throws \RuntimeException
     */
    public function attachToModel(int $mediaId, string $modelType, int $modelId, string $collection = 'default'): Media
    {
        $modelClass = $this->resolveModelClass($modelType);

        if (!$modelClass) {
            throw new \RuntimeException("Invalid model type: {$modelType}");
        }

        $model = $modelClass::findOrFail($modelId);

        $media = DB::transaction(function () use ($mediaId, $model, $collection) {
            $media = $this->attachAction->execute($mediaId, $model, $collection);
            $this->clearCache();
            return $media;
        });

        Log::info('Media attached to model', [
            'media_id' => $media->id,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'collection' => $collection,
            'user_id' => auth()->id(),
        ]);

        return $media;
    }

    /**
     * Reorder media items.
     *
     * @param array<int, array{id: int, order: int}> $items
     * @return void
     */
    public function reorder(array $items): void
    {
        DB::transaction(function () use ($items) {
            $this->reorderAction->execute($items);
            $this->clearCache();
        });

        Log::info('Media reordered', [
            'count' => count($items),
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Update custom properties of a media item.
     *
     * @param Media $media
     * @param array<string, mixed> $properties
     * @return Media
     */
    public function updateCustomProperties(Media $media, array $properties): Media
    {
        $updatedMedia = DB::transaction(function () use ($media, $properties) {
            //Merge with existing custom_properties
            $existing = $media->custom_properties ?? [];
            $merged = array_merge($existing, $properties);

            $media->custom_properties = $merged;
            $media->save();

            $this->clearCache();
            return $media->refresh();
        });

        Log::info('Media properties updated', [
            'media_id' => $updatedMedia->id,
            'keys' => array_keys($properties),
            'user_id' => auth()->id(),
        ]);

        return $updatedMedia;
    }

    /**
     * Delete a media item (soft delete + remove files).
     *
     * @param Media $media
     * @return bool
     */
    public function delete(Media $media): bool
    {
        $result = DB::transaction(function () use ($media) {
            $result = $this->deleteAction->execute($media);
            $this->clearCache();
            return $result;
        });

        if ($result) {
            Log::info('Media deleted', [
                'media_id' => $media->id,
                'file_name' => $media->file_name,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Resolve a model type string to a fully-qualified class name.
     * Only whitelisted models are allowed.
     *
     * @param string $modelType
     * @return string|null
     */
    protected function resolveModelClass(string $modelType): ?string
    {
        //Security: only allow whitelisted models
        if (!in_array($modelType, self::ALLOWED_MODELS, true)) {
            return null;
        }

        $class = 'App\\Models\\' . $modelType;

        return class_exists($class) ? $class : null;
    }

    /**
     * Clear all media-related caches.
     *
     * @return void
     */
    protected function clearCache(): void
    {
        if (config('cache.default') === 'redis') {
            Cache::tags(['media'])->flush();
        } else {
            Cache::flush();
        }
    }
}