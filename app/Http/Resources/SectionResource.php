<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'key' => $this->key,
            'name' => $this->name,
            'type' => new SectionTypeResource($this->whenLoaded('type')),
            'order' => $this->order,
            'settings' => $this->settings,
            'is_active' => $this->is_active,
            'is_sticky' => $this->is_sticky,
            'background_color' => $this->background_color,
            'text_color' => $this->text_color,
            'custom_css' => $this->custom_css,
            'content' => SectionItemResource::collection($this->whenLoaded('items')),
            'component' => $this->component_name,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}