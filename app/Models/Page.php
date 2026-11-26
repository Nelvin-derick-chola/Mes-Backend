<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Page extends Model
{
    use HasFactory, SoftDeletes;

    //The attributes that are mass assignable.
    protected $fillable = [
        'slug',
        'name',
        'template_id',
        'title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'settings',
        'is_published',
        'published_at',
        'created_by',
        'updated_by',
    ];

    //The attributes that should be cast.
    protected $casts = [
        'settings' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    //The attributes that should be appended to JSON responses.
    protected $appends = [
        'url',
        'section_count',
    ];


    //The default number of items per page for pagination.
    protected $perPage = 20;

    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        // 🔥 Auto-set created_by/updated_by
        static::creating(function ($model) {
            if (Auth::check() && !$model->created_by) {
                $model->created_by = Auth::id();
                $model->updated_by = Auth::id();
            }
        });

        static::updating(function ($model) {
            if (Auth::check()) {
                $model->updated_by = Auth::id();
            }
        });
    }

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    //Get the template that this page belongs to.
    public function template()
    {
        return $this->belongsTo(PageTemplate::class, 'template_id');
    }


    //Get the sections for this page.
    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order');
    }


    //Get the user who created this page.
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    //Get the user who last updated this page.
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    //Get all revisions of this page.
    public function revisions()
    {
        return $this->hasMany(PageRevision::class)->orderBy('created_at', 'desc');
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    //Get the full URL for the page.
public function getUrlAttribute(): string
{
    return (string) url('/' . ($this->slug === 'home' ? '' : $this->slug));
}


    //Get the formatted sections as an array.
    public function getFormattedSectionsAttribute(): array
    {
        return $this->sections->map(function ($section) {
            return [
                'type' => $section->type->key ?? 'unknown',
                'content' => $section->items->pluck('value', 'key'),
                'settings' => $section->settings,
            ];
        })->toArray();
    }

    //Get the section count.
    public function getSectionCountAttribute(): int
    {
        return $this->sections->count();
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->where('published_at', '<=', now());
    }

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('slug', 'LIKE', "%{$search}%")
              ->orWhere('title', 'LIKE', "%{$search}%");
        });
    }

    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    public function isPublished(): bool
    {
        return $this->is_published && $this->published_at <= now();
    }

    public function isDraft(): bool
    {
        return !$this->isPublished();
    }

    public function publish(): self
    {
        $this->is_published = true;
        $this->published_at = now();
        $this->save();

        return $this;
    }

    public function unpublish(): self
    {
        $this->is_published = false;
        $this->save();

        return $this;
    }

    public function createRevision(string $notes = null): PageRevision
    {
        return PageRevision::create([
            'page_id' => $this->id,
            'data' => $this->toArray(),
            'created_by' => Auth::id(),
            'notes' => $notes ?? 'Auto-generated revision',
        ]);
    }

    public function getLatestRevision()
    {
        return $this->revisions()->first();
    }
}