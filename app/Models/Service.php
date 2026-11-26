<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\SlugTrait;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    use HasFactory, SoftDeletes, SlugTrait;

protected $fillable = [
    'key',
    'name',
    'description',
    'icon',
    'image',
    'slug',
    'category_id',      // whatever your category FK is called
    'is_active',
    'is_featured',
    'is_express',       // ← add
    'order',
];

protected $casts = [
    'is_active'   => 'boolean',
    'is_featured' => 'boolean',
    'is_express'  => 'boolean',   // ← add
];

    //The attributes that should be appended to JSON responses.
    protected $appends = [
        'image_url',
        'banner_image_url',
        'category_name',
    ];

    //The default number of items per page for pagination.
    protected $perPage = 20;

    /**
     * The relationships that should always be loaded.
     */
    protected $with = ['category'];

    /**
     * Touch the parent category when this service is updated.
     */
    protected $touches = ['category'];

    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        // 🔥 Auto-set default values if not provided
        static::creating(function ($model) {
            if (!isset($model->sort_order)) {
                $model->sort_order = static::where('service_category_id', $model->service_category_id)->max('sort_order') + 1;
            }
            if (!isset($model->is_active)) {
                $model->is_active = true;
            }
            if (!isset($model->is_featured)) {
                $model->is_featured = false;
            }
            if (!isset($model->show_on_homepage)) {
                $model->show_on_homepage = false;
            }
            if (!isset($model->show_on_services_page)) {
                $model->show_on_services_page = true;
            }
        });
    }

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    //Get the category that this service belongs to.
    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    //Get the full URL for the service image.
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return Storage::url($this->image);
        }
        return null;
    }

    //Get the full URL for the banner image.
    public function getBannerImageUrlAttribute(): ?string
    {
        if ($this->banner_image) {
            return Storage::url($this->banner_image);
        }
        return null;
    }

    //Get the category name.
    public function getCategoryNameAttribute(): ?string
    {
        return $this->category?->name;
    }

    //Get the short description as a summary.
    public function getExcerptAttribute(int $length = 100): string
    {
        return \Illuminate\Support\Str::limit($this->short_description ?? $this->description, $length);
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    //Scope a query to only include active services.
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    //Scope a query to only include featured services.
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    //Scope a query to order services by sort_order, then name.
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    //Scope a query to only include services shown on homepage.
    public function scopeForHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }

    //Scope a query to only include services shown on services page.
    public function scopeForServicesPage($query)
    {
        return $query->where('show_on_services_page', true);
    }

    //Scope a query by category UUID.
    public function scopeByCategory($query, $categoryUuid)
    {
        return $query->whereHas('category', fn($q) => $q->where('uuid', $categoryUuid));
    }

    //Scope a query to search by name or description.
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('short_description', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    // ──────────────────────────────────────────────────────────────
    // ROUTE BINDING
    // ──────────────────────────────────────────────────────────────

    //Get the route key for the model.
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function isFeatured(): bool
    {
        return (bool) $this->is_featured;
    }

    public function isOnHomepage(): bool
    {
        return (bool) $this->show_on_homepage;
    }

    public function isOnServicesPage(): bool
    {
        return (bool) $this->show_on_services_page;
    }

    public function activate(): self
    {
        $this->is_active = true;
        $this->save();
        return $this;
    }

    public function deactivate(): self
    {
        $this->is_active = false;
        $this->save();
        return $this;
    }

    public function toggleActive(): self
    {
        $this->is_active = !$this->is_active;
        $this->save();
        return $this;
    }

    public function toggleFeatured(): self
    {
        $this->is_featured = !$this->is_featured;
        $this->save();
        return $this;
    }

    public function toggleHomepage(): self
    {
        $this->show_on_homepage = !$this->show_on_homepage;
        $this->save();
        return $this;
    }

    public function toggleServicesPage(): self
    {
        $this->show_on_services_page = !$this->show_on_services_page;
        $this->save();
        return $this;
    }
}