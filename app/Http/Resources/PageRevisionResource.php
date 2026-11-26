<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageRevisionResource extends JsonResource
{
    //Transform the resource into an array.
    //@return array<string, mixed>
    public function toArray(Request $request): array
    {
        return [
            // Core fields
            'id' => $this->id,
            'version' => (int) $this->version,

            // Data
            'data' => $this->data,
            'change_summary' => $this->change_summary,

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),

            // Relationships (only loaded if available)
            'page' => new PageResource($this->whenLoaded('page')),
            //'creator' => new UserResource($this->whenLoaded('creator')),

            // Computed attributes
            'created_by_name' => $this->created_by_name,
        ];
    }
}