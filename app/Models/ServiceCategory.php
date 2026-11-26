<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\SlugTrait;

class ServiceCategory extends Model
{
    use HasFactory, SoftDeletes, SlugTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active',
        'show_on_homepage',
        'meta_data',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'show_on_homepage' => 'boolean',
        'sort_order' => 'integer',
        'meta_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be appended to JSON responses.
     *
     * @var array<string>
     */
    protected $appends = [
        'icon_url',
        'services_count',
    ];

    //The default number of items per page for pagination.
    protected $perPage = 20;

    /**
     * The relationships that should always be loaded.
     */
    protected $with = [];

    //Touch the parent? Not needed for now.

    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        // 🔥 Auto-set default sort_order if not provided
        static::creating(function ($model) {
            if (!isset($model->sort_order)) {
                $model->sort_order = static::max('sort_order') + 1;
            }
            if (!isset($model->is_active)) {
                $model->is_active = true;
            }
            if (!isset($model->show_on_homepage)) {
                $model->show_on_homepage = false;
            }
        });
    }

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the services belonging to this category.
     */
    public function services()
    {
        return $this->hasMany(Service::class, 'service_category_id');
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────


    //Get the full URL for the icon.
    public function getIconUrlAttribute(): ?string
    {
        if ($this->icon) {
            // If icon is a filename or path, you might want to use asset() or Storage::url()
            // Here we assume it's a simple icon name (e.g., 'truck') stored as a string.
            // You can adjust the path according to your storage.
            return asset('icons/' . $this->icon . '.svg');
        }
        return null;
    }

    /**
     * Get the number of services in this category.
     * Uses the relationship count (cached).
     */
    public function getServicesCountAttribute(): int
    {
        // If the relation is already loaded, use the count, else query.
        return $this->services()->count();
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    //Scope a query to only include active categories.
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    //Scope a query to order categories by sort_order, then name.
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    //Scope a query to only include categories shown on homepage.
    public function scopeFeaturedOnHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }

    //Scope a query to search by name or description.
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    // ──────────────────────────────────────────────────────────────
    // ROUTE BINDING
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the route key for the model.
     * Uses ID for route model binding.
     */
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

    public function isFeaturedOnHomepage(): bool
    {
        return (bool) $this->show_on_homepage;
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

    public function toggleHomepage(): self
    {
        $this->show_on_homepage = !$this->show_on_homepage;
        $this->save();
        return $this;
    }
}