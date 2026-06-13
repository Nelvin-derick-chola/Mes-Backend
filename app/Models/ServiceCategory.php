<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use App\Traits\SlugTrait;

class ServiceCategory extends Model
{
    use HasFactory, SoftDeletes, UuidTrait, SlugTrait;
    
    protected $fillable = [
        'uuid', 'name', 'slug', 'description', 'icon', 'color',
        'sort_order', 'is_active', 'show_on_homepage', 'meta_data',
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'show_on_homepage' => 'boolean',
        'sort_order' => 'integer',
        'meta_data' => 'array',
    ];
    
    protected $hidden = ['id', 'deleted_at'];
    
    protected $appends = ['icon_url', 'services_count'];
    
    // Relationships
    public function services(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Service::class, 'service_category_id');
    }
    
    // Accessors
    public function getIconUrlAttribute(): ?string
    {
        return $this->icon ? asset('icons/' . $this->icon . '.svg') : null;
    }
    
    public function getServicesCountAttribute(): int
    {
        return $this->services()->count();
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
    
    public function scopeFeaturedOnHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }
}