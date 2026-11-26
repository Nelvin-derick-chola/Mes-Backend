<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Media\AttachMediaRequest;
use App\Http\Requests\Media\ReorderMediaRequest;
use App\Http\Requests\Media\StoreMediaRequest;
use App\Http\Requests\Media\UpdateMediaPropertiesRequest;
use App\Http\Resources\MediaResource;
use App\Services\MediaService;
use App\Models\Media;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private MediaService $mediaService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get paginated list of media (admin).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Media::class);

        $filters = $request->only(['collection', 'mime_type', 'model_type']);
        $perPage = min($request->get('per_page', 20), 100);

        $media = $this->mediaService->getPaginated($filters, $perPage);

        return $this->success(
            MediaResource::collection($media),
            'Media retrieved successfully'
        );
    }

    /**
     * Get a single media item (admin).
     */
    public function show(Media $media): JsonResponse
    {
        $this->authorize('view', $media);

        return $this->success(
            new MediaResource($media),
            'Media retrieved successfully'
        );
    }

    /**
     * Upload a new file (admin).
     */
    public function upload(StoreMediaRequest $request): JsonResponse
    {
        $this->authorize('create', Media::class);

        $media = $this->mediaService->upload(
            $request->file('file'),
            $request->validated()
        );

        return $this->success(
            new MediaResource($media),
            'File uploaded successfully',
            201
        );
    }

    /**
     * Reorder media items (admin).
     */
    public function reorder(ReorderMediaRequest $request): JsonResponse
    {
        $this->authorize('update', Media::class);

        $this->mediaService->reorder($request->validated()['items']);

        return $this->success(null, 'Media reordered successfully');
    }

    /**
     * Attach existing media to a model (admin).
     */
    public function attach(AttachMediaRequest $request): JsonResponse
    {
        $this->authorize('update', Media::class);

        $media = $this->mediaService->attachToModel(
            $request->validated()['media_id'],
            $request->validated()['model_type'],
            $request->validated()['model_id'],
            $request->validated()['collection'] ?? 'default'
        );

        return $this->success(
            new MediaResource($media),
            'Media attached successfully'
        );
    }

    /**
     * Update media custom properties (admin).
     */
    public function updateProperties(UpdateMediaPropertiesRequest $request, Media $media): JsonResponse
    {
        $this->authorize('update', $media);

        $updatedMedia = $this->mediaService->updateCustomProperties(
            $media,
            $request->validated()['custom_properties']
        );

        return $this->success(
            new MediaResource($updatedMedia),
            'Media properties updated successfully'
        );
    }

    /**
     * Delete a media item (admin).
     */
    public function destroy(Media $media): JsonResponse
    {
        $this->authorize('delete', $media);

        $this->mediaService->delete($media);

        return $this->success(null, 'Media deleted successfully');
    }
}