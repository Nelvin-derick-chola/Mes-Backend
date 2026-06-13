<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use App\Traits\SlugTrait;

class Service extends Model
{
    use HasFactory, SoftDeletes, UuidTrait, SlugTrait;
    
    protected $fillable = [
        'uuid', 'name', 'slug', 'short_description', 'description',
        'icon', 'image', 'banner_image', 'service_category_id',
        'features', 'sort_order', 'is_active', 'is_featured',
        'show_on_homepage', 'show_on_services_page', 'meta_data',
    ];
    
    protected $casts = [
        'features' => 'array',
        'meta_data' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'show_on_homepage' => 'boolean',
        'show_on_services_page' => 'boolean',
        'sort_order' => 'integer',
    ];
    
    protected $hidden = ['id', 'deleted_at'];
    
    protected $appends = ['image_url', 'banner_image_url', 'category_name'];
    
    // Relationships
    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }
    
    // Accessors
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
    
    public function getBannerImageUrlAttribute(): ?string
    {
        return $this->banner_image ? asset('storage/' . $this->banner_image) : null;
    }
    
    public function getCategoryNameAttribute(): ?string
    {
        return $this->category?->name;
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
    
    public function scopeForHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }
    
    public function scopeForServicesPage($query)
    {
        return $query->where('show_on_services_page', true);
    }
    
    public function scopeByCategory($query, $categoryUuid)
    {
        return $query->whereHas('category', fn($q) => $q->where('uuid', $categoryUuid));
    }
}