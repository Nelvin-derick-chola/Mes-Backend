<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SectionType extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'name',
        'icon',
        'description',
        'fields',
        'settings',
        'item_fields',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fields' => 'array',
        'settings' => 'array',
        'item_fields' => 'array',
        'is_active' => 'boolean',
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
        'sections_count',
    ];

    /**
     * The default number of items per page for pagination.
     */
    protected $perPage = 20;

    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        // 🔥 Auto-generate key from name if not provided
        static::creating(function ($model) {
            if (empty($model->key) && !empty($model->name)) {
                $model->key = \Illuminate\Support\Str::slug($model->name);
            }
        });
    }

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the sections that use this type.
     */
    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the sections count.
     */
    public function getSectionsCountAttribute(): int
    {
        return $this->sections->count();
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    /**
     * Scope a query to only include active types.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to search by name or key.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('key', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope a query by key.
     */
    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    // ──────────────────────────────────────────────────────────────
    // ROUTE BINDING
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }

    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Check if the type is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Activate the type.
     */
    public function activate(): self
    {
        $this->is_active = true;
        $this->save();

        return $this;
    }

    /**
     * Deactivate the type.
     */
    public function deactivate(): self
    {
        $this->is_active = false;
        $this->save();

        return $this;
    }

    /**
     * Toggle the active status of the type.
     */
    public function toggleActive(): self
    {
        $this->is_active = !$this->is_active;
        $this->save();

        return $this;
    }

    /**
     * Get a field definition by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getField(string $key, $default = null)
    {
        return $this->fields[$key] ?? $default;
    }

    /**
     * Get an item field definition by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getItemField(string $key, $default = null)
    {
        return $this->item_fields[$key] ?? $default;
    }

    /**
     * Get a setting by key.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getSetting(string $key, $default = null)
    {
        return $this->settings[$key] ?? $default;
    }
}