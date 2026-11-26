<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SectionItem extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'section_id',
        'key',
        'name',
        'type',
        'order',
        'value',
        'text',
        'settings',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'settings' => 'array',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The default number of items per page for pagination.
     */
    protected $perPage = 20;

    /**
     * The relationships that should always be loaded.
     */
    protected $with = ['section'];

    /**
     * Touch the parent Section when this item is updated.
     */
    protected $touches = ['section'];

    /**
     * The model's default attribute values.
     */
    protected $attributes = [
        'settings' => '{}',
    ];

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
     * Get the section that this item belongs to.
     */
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the settings attribute consistently as an array.
     */
    public function getSettingsAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }

        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Set the settings attribute consistently as JSON.
     */
    public function setSettingsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['settings'] = json_encode($value);
        } elseif (is_string($value)) {
            // Validate it's valid JSON
            json_decode($value);
            $this->attributes['settings'] = json_last_error() === JSON_ERROR_NONE ? $value : json_encode([]);
        } else {
            $this->attributes['settings'] = json_encode([]);
        }
    }

    // ── Content ──

    /**
     * Get content from settings or value.
     */
    public function getContentAttribute()
    {
        return $this->getSetting('content', $this->value);
    }

    /**
     * Set content in settings.
     */
    public function setContentAttribute($value)
    {
        $this->setSetting('content', $value);
    }

    // ── Active Status ──

    /**
     * Get is_active from settings.
     */
    public function getIsActiveAttribute()
    {
        return $this->getSetting('is_active', true);
    }

    /**
     * Set is_active in settings.
     */
    public function setIsActiveAttribute($value)
    {
        $this->setSetting('is_active', (bool) $value);
    }

    // ── Position ──

    /**
     * Get position from settings.
     */
    public function getPositionAttribute()
    {
        return $this->getSetting('position');
    }

    /**
     * Set position in settings.
     */
    public function setPositionAttribute($value)
    {
        $this->setSetting('position', $value);
    }

    // ── Rating ──

    /**
     * Get rating from settings.
     */
    public function getRatingAttribute()
    {
        return $this->getSetting('rating');
    }

    /**
     * Set rating in settings.
     */
    public function setRatingAttribute($value)
    {
        $this->setSetting('rating', $value);
    }

    // ── Avatar / Image ──

    /**
     * Get avatar from settings.
     */
    public function getAvatarAttribute()
    {
        return $this->getSetting('avatar');
    }

    /**
     * Set avatar in settings.
     */
    public function setAvatarAttribute($value)
    {
        $this->setSetting('avatar', $value);
    }

    // ── Question ──

    /**
     * Get question from settings.
     */
    public function getQuestionAttribute()
    {
        return $this->getSetting('question');
    }

    /**
     * Set question in settings.
     */
    public function setQuestionAttribute($value)
    {
        $this->setSetting('question', $value);
    }

    // ── Answer ──

    /**
     * Get answer from settings or value.
     */
    public function getAnswerAttribute()
    {
        return $this->getSetting('answer', $this->value);
    }

    /**
     * Set answer in settings.
     */
    public function setAnswerAttribute($value)
    {
        $this->setSetting('answer', $value);
    }

    // ── Icon ──

    /**
     * Get icon from settings.
     */
    public function getIconAttribute()
    {
        return $this->getSetting('icon');
    }

    /**
     * Set icon in settings.
     */
    public function setIconAttribute($value)
    {
        $this->setSetting('icon', $value);
    }

    // ── Description ──

    /**
     * Get description from settings or value.
     */
    public function getDescriptionAttribute()
    {
        return $this->getSetting('description', $this->value);
    }

    /**
     * Set description in settings.
     */
    public function setDescriptionAttribute($value)
    {
        $this->setSetting('description', $value);
    }

    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get a setting by key with optional default.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getSetting(string $key, $default = null)
    {
        $settings = $this->settings;
        return $settings[$key] ?? $default;
    }

    /**
     * Set a setting by key.
     *
     * @param string $key
     * @param mixed $value
     * @return self
     */
    public function setSetting(string $key, $value): self
    {
        $settings = $this->settings;
        $settings[$key] = $value;
        $this->settings = $settings;
        return $this;
    }

    /**
     * Check if the item is active.
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Activate the item.
     *
     * @return self
     */
    public function activate(): self
    {
        $this->is_active = true;
        $this->save();
        return $this;
    }

    /**
     * Deactivate the item.
     *
     * @return self
     */
    public function deactivate(): self
    {
        $this->is_active = false;
        $this->save();
        return $this;
    }

    /**
     * Toggle the active status of the item.
     *
     * @return self
     */
    public function toggleActive(): self
    {
        $this->is_active = !$this->is_active;
        $this->save();
        return $this;
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    /**
     * Scope a query to only include active items.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        // 🔥 Use the JSON path for is_active in settings
        return $query->where('settings->is_active', true);
    }

    /**
     * Scope a query to order items by order.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    /**
     * Scope a query by type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope a query by key.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $key
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    /**
     * Scope a query to search by name or key.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('key', 'LIKE', "%{$search}%")
              ->orWhere('type', 'LIKE', "%{$search}%");
        });
    }

    // ──────────────────────────────────────────────────────────────
    // ROUTE BINDING
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName(): string
    {
        return 'id';
    }
}