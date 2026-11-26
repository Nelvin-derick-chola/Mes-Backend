<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'file_name' => $this->file_name,
            'collection_name' => $this->collection_name,
            'mime_type' => $this->mime_type,
            'extension' => $this->extension,
            'size' => (int) $this->size,
            'human_size' => $this->human_size,
            'disk' => $this->disk,

            // Paths & URLs
            'path' => $this->path,
            'url' => $this->url,
            'thumbnail_path' => $this->thumbnail_path,
            'thumbnail_url' => $this->thumbnail_url,

            // Metadata
            'manipulations' => $this->manipulations,
            'custom_properties' => $this->custom_properties,

            // Computed helpers
            'is_image' => $this->isImage(),

            // Polymorphic owner (only loaded if available)
            'model_type' => $this->model_type,
            'model_id' => $this->model_id,

            // Order
            'order' => (int) $this->order,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),

            // Optional: eager-loaded owner
            'owner' => $this->whenLoaded('model', function () {
                return [
                    'id' => $this->model->id,
                    'type' => class_basename($this->model),
                ];
            }),
        ];
    }
}