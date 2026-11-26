<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'is_public',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_public' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
        static::saved(function () {
            // 🔥 Clear settings cache on every change
            static::clearCache();
        });

        static::deleted(function () {
            static::clearCache();
        });
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the value typed based on its 'type' field.
     *
     * @return mixed
     */
    public function getTypedValueAttribute()
    {
        return match ($this->type) {
            'boolean' => (bool) $this->value,
            'integer' => (int) $this->value,
            'float' => (float) $this->value,
            'json', 'array' => json_decode($this->value, true),
            default => $this->value,
        };
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    /**
     * Scope a query to filter by group.
     */
    public function scopeByGroup($query, string $group)
    {
        return $query->where('group', $group);
    }

    /**
     * Scope a query to filter by key.
     */
    public function scopeByKey($query, string $key)
    {
        return $query->where('key', $key);
    }

    /**
     * Scope a query to only include public settings.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope a query to search by key or value.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('key', 'LIKE', "%{$search}%")
              ->orWhere('value', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope a query to order settings by group then key.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('group')->orderBy('key');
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
    // STATIC HELPERS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get a setting value by key (with caching).
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        $settings = static::getAllCached();

        return $settings[$key] ?? $default;
    }

    /**
     * Set a setting value by key (creates or updates).
     *
     * @param string $key
     * @param mixed $value
     * @param string|null $group
     * @return self
     */
    public static function set(string $key, $value, ?string $group = null): self
    {
        // 🔥 Convert value to string for storage
        if (is_array($value) || is_object($value)) {
            $value = json_encode($value);
            $type = 'json';
        } elseif (is_bool($value)) {
            $value = $value ? '1' : '0';
            $type = 'boolean';
        } elseif (is_int($value)) {
            $value = (string) $value;
            $type = 'integer';
        } elseif (is_float($value)) {
            $value = (string) $value;
            $type = 'float';
        } else {
            $value = (string) $value;
            $type = 'string';
        }

        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $type,
                'group' => $group ?? 'general',
            ]
        );

        return $setting;
    }

    /**
     * Delete a setting by key.
     *
     * @param string $key
     * @return bool
     */
    public static function forget(string $key): bool
    {
        return (bool) static::where('key', $key)->delete();
    }

    /**
     * Get all settings as a key-value array (cached).
     *
     * @return array<string, mixed>
     */
    public static function getAllCached(): array
    {
        return Cache::remember('settings_all', 3600, function () {
            return static::all()->mapWithKeys(function ($setting) {
                return [$setting->key => $setting->typed_value];
            })->toArray();
        });
    }

    /**
     * Clear the settings cache.
     *
     * @return void
     */
    public static function clearCache(): void
    {
        Cache::forget('settings_all');
        Cache::forget('settings_public');
    }

    /**
     * Get all public settings (cached).
     *
     * @return array<string, mixed>
     */
    public static function getPublicCached(): array
    {
        return Cache::remember('settings_public', 3600, function () {
            return static::public()->get()->mapWithKeys(function ($setting) {
                return [$setting->key => $setting->typed_value];
            })->toArray();
        });
    }
}