<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;

class Page extends Model
{
    use HasFactory, SoftDeletes, UuidTrait;
    
    protected $fillable = [
        'uuid', 'slug', 'name', 'template_id', 'title', 'meta_description',
        'meta_keywords', 'og_image', 'settings', 'is_published', 'published_at',
        'created_by', 'updated_by'
    ];
    
    protected $casts = [
        'settings' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];
    
    protected $with = ['sections'];
    
    // Relationships
    public function template()
    {
        return $this->belongsTo(PageTemplate::class, 'template_id');
    }
    
    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->where('published_at', '<=', now());
    }
    
    public function scopeBySlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }
    
    // Accessors
    public function getUrlAttribute(): string
    {
        return url('/' . ($this->slug === 'home' ? '' : $this->slug));
    }
    
    public function getFormattedSectionsAttribute(): array
    {
        return $this->sections->map(function ($section) {
            return [
                'type' => $section->type->key,
                'content' => $section->items->pluck('value', 'key'),
                'settings' => $section->settings,
            ];
        })->toArray();
    }
}