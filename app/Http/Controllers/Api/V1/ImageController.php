<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ImageController extends Controller
{
    use ApiResponseTrait;

    /**
     * Upload an image
     */
    public function upload(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                'folder' => 'nullable|string|max:255',
                'alt_text' => 'nullable|string|max:255',
                'title' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:500',
            ]);

            $file = $request->file('image');
            $folder = $request->input('folder', 'uploads');
            
            // Generate unique filename
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Store the image
            $path = $file->storeAs($folder, $filename, 'public');
            
            // Create image record
            $image = Image::create([
                'uuid' => Str::uuid(),
                'filename' => $filename,
                'path' => $path,
                'url' => Storage::url($path),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'alt_text' => $request->input('alt_text'),
                'title' => $request->input('title'),
                'caption' => $request->input('caption'),
                'is_active' => true,
            ]);

            Log::info('Image uploaded successfully:', [
                'image_id' => $image->id,
                'filename' => $filename,
                'path' => $path,
                'user_id' => auth()->id()
            ]);

            return $this->success([
                'image' => $image,
                'url' => Storage::url($path),
            ], 'Image uploaded successfully', 201);

        } catch (\Exception $e) {
            Log::error('Failed to upload image:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return $this->error('Failed to upload image: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Get all images
     */

public function index(Request $request)
{
    try {
        $query = Image::query()->where('is_active', true);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('filename', 'like', '%' . $search . '%')
                  ->orWhere('alt_text', 'like', '%' . $search . '%')
                  ->orWhere('title', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('folder') && !empty($request->folder)) {
            $query->where('path', 'like', $request->folder . '%');
        }

        // ✅ Paginate results
        $perPage = $request->input('per_page', 12);
        $images = $query->orderBy('created_at', 'desc')->paginate($perPage);

        // ✅ Fix URLs
        $images->getCollection()->transform(function ($image) {
            $image->url = asset('storage/' . $image->path);
            return $image;
        });

        return $this->success($images, 'Images retrieved successfully');

    } catch (\Exception $e) {
        Log::error('Failed to retrieve images:', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        return $this->error('Failed to retrieve images: ' . $e->getMessage(), [], 500);
    }
}



    /**
     * Get a single image
     */
    public function show($id)
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return $this->error('Image not found', [], 404);
            }

            return $this->success($image, 'Image retrieved successfully');

        } catch (\Exception $e) {
            Log::error('Failed to retrieve image:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return $this->error('Failed to retrieve image: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Delete an image
     */
    public function destroy($id)
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return $this->error('Image not found', [], 404);
            }

            // Delete file from storage
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }
            
            // Delete record
            $image->delete();

            Log::info('Image deleted successfully:', [
                'image_id' => $id,
                'filename' => $image->filename,
                'user_id' => auth()->id()
            ]);

            return $this->success(null, 'Image deleted successfully');

        } catch (\Exception $e) {
            Log::error('Failed to delete image:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return $this->error('Failed to delete image: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Update image metadata
     */
    public function update(Request $request, $id)
    {
        try {
            $image = Image::find($id);
            
            if (!$image) {
                return $this->error('Image not found', [], 404);
            }

            $request->validate([
                'alt_text' => 'nullable|string|max:255',
                'title' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:500',
                'is_active' => 'boolean',
            ]);

            $image->update($request->only(['alt_text', 'title', 'caption', 'is_active']));

            Log::info('Image updated successfully:', [
                'image_id' => $id,
                'user_id' => auth()->id()
            ]);

            return $this->success($image, 'Image updated successfully');

        } catch (\Exception $e) {
            Log::error('Failed to update image:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return $this->error('Failed to update image: ' . $e->getMessage(), [], 500);
        }
    }
}