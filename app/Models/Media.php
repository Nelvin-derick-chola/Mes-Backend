<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'model_type',
        'model_id',
        'collection_name',
        'file_name',
        'disk',
        'mime_type',
        'size',
        'path',
        'thumbnail_path',
        'manipulations',
        'custom_properties',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'manipulations' => 'array',
        'custom_properties' => 'array',
        'size' => 'integer',
        'order' => 'integer',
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
        'url',
        'thumbnail_url',
        'human_size',
        'extension',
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
        static::creating(function ($model) {
            // 🔥 Auto-set default disk
            if (empty($model->disk)) {
                $model->disk = config('filesystems.default_public', 'public');
            }

            // 🔥 Auto-set default order per collection
            if (!isset($model->order)) {
                $model->order = static::where('model_type', $model->model_type)
                    ->where('model_id', $model->model_id)
                    ->where('collection_name', $model->collection_name)
                    ->max('order') + 1;
            }
        });
    }

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the parent model (Page, Service, Testimonial, etc.).
     */
    public function model()
    {
        return $this->morphTo();
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the full URL for the media file.
     */
    public function getUrlAttribute(): ?string
    {
        if (!$this->path) {
            return null;
        }

        return Storage::disk($this->disk ?? 'public')->url($this->path);
    }

    /**
     * Get the full URL for the thumbnail.
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail_path) {
            return null;
        }

        return Storage::disk($this->disk ?? 'public')->url($this->thumbnail_path);
    }

    /**
     * Get human-readable file size (e.g., "1.2 MB").
     */
    public function getHumanSizeAttribute(): ?string
    {
        if (!$this->size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = $this->size;
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get the file extension.
     */
    public function getExtensionAttribute(): ?string
    {
        if (!$this->file_name) {
            return null;
        }

        return pathinfo($this->file_name, PATHINFO_EXTENSION);
    }

    /**
     * Check if the media is an image.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    /**
     * Scope a query to only include media in a specific collection.
     */
    public function scopeCollection($query, string $collection)
    {
        return $query->where('collection_name', $collection);
    }

    /**
     * Scope a query to only include images.
     */
    public function scopeImages($query)
    {
        return $query->where('mime_type', 'LIKE', 'image/%');
    }

    /**
     * Scope a query to only include files of a specific type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('mime_type', 'LIKE', $type . '/%');
    }

    /**
     * Scope a query to filter media for a specific model.
     */
    public function scopeForModel($query, Model $model)
    {
        return $query->where('model_type', get_class($model))
            ->where('model_id', $model->getKey());
    }

    /**
     * Scope a query to order by the 'order' field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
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
     * Get a custom property by key.
     */
    public function getCustomProperty(string $key, $default = null)
    {
        return $this->custom_properties[$key] ?? $default;
    }

    /**
     * Set a custom property.
     */
    public function setCustomProperty(string $key, $value): self
    {
        $props = $this->custom_properties ?? [];
        $props[$key] = $value;
        $this->custom_properties = $props;

        return $this;
    }

    /**
     * Delete the physical files for this media.
     */
    public function deleteFiles(): void
    {
        $disk = $this->disk ?? 'public';

        if ($this->path && Storage::disk($disk)->exists($this->path)) {
            Storage::disk($disk)->delete($this->path);
        }

        if ($this->thumbnail_path && Storage::disk($disk)->exists($this->thumbnail_path)) {
            Storage::disk($disk)->delete($this->thumbnail_path);
        }
    }
}