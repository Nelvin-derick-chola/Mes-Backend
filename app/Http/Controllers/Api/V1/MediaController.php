<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\MediaService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MediaController extends Controller
{
    use ApiResponseTrait;

    protected $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
        
        // Apply sanctum middleware for protected routes
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * Display a listing of media
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['collection', 'mime_type', 'model_type']);
            $media = $this->mediaService->getAll($filters, $request->get('per_page', 20));
            
            return $this->successResponse($media, 'Media retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Get media list failed: ' . $e->getMessage());
            return $this->errorResponse('Failed to get media list', 500);
        }
    }

    /**
     * Display the specified media
     */
    public function show(string $uuid)
    {
        try {
            $media = $this->mediaService->findByUuid($uuid);
            return $this->successResponse($media, 'Media retrieved successfully');
        } catch (\Exception $e) {
            Log::error('Get media failed: ' . $e->getMessage());
            return $this->errorResponse('Media not found', 404);
        }
    }

    /**
     * Upload a file
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'collection' => 'nullable|string|max:255',
            'model_type' => 'nullable|string|max:255',
            'model_id' => 'nullable|string|exists:' . $request->model_type . ',uuid',
            'custom_properties' => 'nullable|array',
        ]);

        try {
            $model = null;
            if ($request->filled('model_type') && $request->filled('model_id')) {
                $modelClass = 'App\\Models\\' . $request->model_type;
                if (class_exists($modelClass)) {
                    $model = $modelClass::where('uuid', $request->model_id)->first();
                }
            }
            
            $result = $this->mediaService->upload(
                $request->file('file'),
                $request->input('collection', 'default'),
                $model,
                $request->input('custom_properties', [])
            );

            return $this->successResponse($result, 'File uploaded successfully', 200);
        } catch (\Exception $e) {
            Log::error('File upload failed: ' . $e->getMessage());
            return $this->errorResponse('Failed to upload file: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Reorder media items
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.uuid' => 'required|string|exists:media,uuid',
            'items.*.order' => 'required|integer|min:0',
        ]);
        
        try {
            $result = $this->mediaService->reorder($request->input('items'));
            return $this->successResponse($result, 'Media reordered successfully');
        } catch (\Exception $e) {
            Log::error('Media reorder failed: ' . $e->getMessage());
            return $this->errorResponse('Failed to reorder media', 500);
        }
    }
    
    /**
     * Attach media to a model
     */
    public function attach(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string|exists:media,uuid',
            'model_type' => 'required|string|max:255',
            'model_id' => 'required|string|exists:' . $request->model_type . ',uuid',
            'collection' => 'nullable|string|max:255',
        ]);
        
        try {
            $modelClass = 'App\\Models\\' . $request->model_type;
            if (!class_exists($modelClass)) {
                return $this->errorResponse('Invalid model type', 422);
            }
            
            $model = $modelClass::where('uuid', $request->model_id)->firstOrFail();
            
            $result = $this->mediaService->attachToModel(
                $request->uuid,
                $model,
                $request->input('collection', 'default')
            );
            
            return $this->successResponse($result, 'Media attached successfully');
        } catch (\Exception $e) {
            Log::error('Media attach failed: ' . $e->getMessage());
            return $this->errorResponse('Failed to attach media', 500);
        }
    }
    
    /**
     * Update media custom properties
     */
    public function updateProperties(Request $request, string $uuid)
    {
        $request->validate([
            'custom_properties' => 'required|array',
        ]);
        
        try {
            $result = $this->mediaService->updateCustomProperties($uuid, $request->custom_properties);
            return $this->successResponse($result, 'Media properties updated successfully');
        } catch (\Exception $e) {
            Log::error('Update media properties failed: ' . $e->getMessage());
            return $this->errorResponse('Failed to update media properties', 500);
        }
    }
    
    /**
     * Delete a media file
     */
    public function destroy(string $uuid)
    {
        try {
            $this->mediaService->delete($uuid);
            return $this->successResponse(null, 'Media deleted successfully');
        } catch (\Exception $e) {
            Log::error('Media deletion failed: ' . $e->getMessage());
            return $this->errorResponse('Failed to delete media', 500);
        }
    }
}