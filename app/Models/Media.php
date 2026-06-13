<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidTrait;

class Media extends Model
{
    use HasFactory, UuidTrait;
    
    protected $fillable = [
        'uuid', 'model_type', 'model_id', 'collection_name', 'file_name',
        'disk', 'mime_type', 'size', 'path', 'thumbnail_path',
        'manipulations', 'custom_properties', 'order'
    ];
    
    protected $casts = [
        'manipulations' => 'array',
        'custom_properties' => 'array',
        'size' => 'integer',
        'order' => 'integer',
    ];
    
    public function model()
    {
        return $this->morphTo();
    }
    
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
    
    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path ? asset('storage/' . $this->thumbnail_path) : null;
    }
}