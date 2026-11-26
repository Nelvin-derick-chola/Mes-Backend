<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class UploadMediaAction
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

    /**
     * Execute the action to upload a media file.
     *
     * @param UploadedFile $file
     * @param array<string, mixed> $data
     * @return Media
     * @throws \Exception
     */
    public function execute(UploadedFile $file, array $data): Media
    {
        // 🔥 Prepare the file metadata
        $disk = config('filesystems.default_public', 'public');
        $collection = $data['collection'] ?? 'default';
        $extension = strtolower($file->getClientOriginalExtension());
        $mimeType = $file->getMimeType();
        $size = $file->getSize();
        $originalName = $file->getClientOriginalName();

        // 🔥 Generate a unique filename
        $fileName = $this->generateFileName($extension);

        // 🔥 Build the folder structure: media/{collection}/{Y}/{m}/{d}
        $folder = 'media/' . $collection . '/' . date('Y/m/d');

        // 🔥 Store the original file
        $path = $file->storeAs($folder, $fileName, $disk);

        if (!$path) {
            throw new \RuntimeException('Failed to store the uploaded file.');
        }

        // 🔥 Try to generate a thumbnail for images
        $thumbnailPath = null;
        if (str_starts_with($mimeType, 'image/') && $extension !== 'svg') {
            $thumbnailPath = $this->generateThumbnail($path, $disk, $folder, $fileName);
        }

        // 🔥 Resolve polymorphic owner (if provided)
        [$modelType, $modelId] = $this->resolveOwner($data);

        // 🔥 Create the media record
        return Media::create([
            'model_type' => $modelType,
            'model_id' => $modelId,
            'collection_name' => $collection,
            'file_name' => $originalName,
            'disk' => $disk,
            'mime_type' => $mimeType,
            'size' => $size,
            'path' => $path,
            'thumbnail_path' => $thumbnailPath,
            'manipulations' => [],
            'custom_properties' => $data['custom_properties'] ?? [],
            'order' => $data['order'] ?? null,
        ]);
    }

    /**
     * Generate a unique filename.
     *
     * @param string $extension
     * @return string
     */
    protected function generateFileName(string $extension): string
    {
        return now()->format('YmdHis') . '_' . Str::random(12) . '.' . $extension;
    }

    /**
     * Generate a thumbnail for an image file.
     *
     * @param string $path
     * @param string $disk
     * @param string $folder
     * @param string $fileName
     * @return string|null
     */
    protected function generateThumbnail(string $path, string $disk, string $folder, string $fileName): ?string
    {
        try {
            $fullPath = Storage::disk($disk)->path($path);

            $image = Image::read($fullPath);
            $image->scaleDown(width: 300);

            $thumbFolder = $folder . '/thumbs';
            $thumbRelativePath = $thumbFolder . '/' . $fileName;

            // 🔥 Make sure the folder exists
            Storage::disk($disk)->makeDirectory($thumbFolder);

            $thumbFullPath = Storage::disk($disk)->path($thumbRelativePath);
            $image->save($thumbFullPath);

            return $thumbRelativePath;
        } catch (\Exception $e) {
            // 🔥 Thumbnail failure is non-fatal — log and continue
            Log::warning('Thumbnail generation failed', [
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Resolve the polymorphic owner (model_type and model_id).
     *
     * @param array<string, mixed> $data
     * @return array{0: string|null, 1: int|null}
     */
    protected function resolveOwner(array $data): array
    {
        if (empty($data['model_type']) || empty($data['model_id'])) {
            return [null, null];
        }

        // 🔥 Security: whitelisted models only
        if (!in_array($data['model_type'], self::ALLOWED_MODELS, true)) {
            return [null, null];
        }

        $modelClass = 'App\\Models\\' . $data['model_type'];

        if (!class_exists($modelClass)) {
            return [null, null];
        }

        // 🔥 Verify the model exists
        if (!$modelClass::whereKey($data['model_id'])->exists()) {
            return [null, null];
        }

        return [$modelClass, (int) $data['model_id']];
    }
}