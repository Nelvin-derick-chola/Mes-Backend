<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\SectionType;
use Illuminate\Support\Str;

class Section extends Model
{
    use HasFactory, SoftDeletes;

    //The attributes that are mass assignable.
    protected $fillable = [
        'page_id',
        'section_type_id',
        'key',
        'name',
        'type',
        'order',
        'settings',
        'content',
        'is_active',
    ];

   //The attributes that should be cast.
    protected $casts = [
        'settings' => 'array',
        'content' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    //The attributes that should be appended to JSON responses.
    protected $appends = [
        'item_count',
    ];

    //The default number of items per page for pagination.
    protected $perPage = 20;

    //The relationships that should always be loaded.
    protected $with = ['sectionType'];

    //Touch the parent Page when this section is updated.
    protected $touches = ['page'];

    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

protected static function booted(): void
{
    static::creating(function ($model) {
        // 🔥 Auto-generate key from name if not provided
        if (empty($model->key) && !empty($model->name)) {
            $model->key = Str::slug($model->name);
        }

        // 🔥 Auto-set type from SectionType::key if not provided
        if (empty($model->type) && !empty($model->section_type_id)) {
            $sectionType = SectionType::find($model->section_type_id);
            if ($sectionType) {
                $model->type = $sectionType->key;
            }
        }
    });
}

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    //Get the page that this section belongs to.
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    //Get the section type for this section.
    public function sectionType()
    {
        return $this->belongsTo(SectionType::class);
    }

    //Get the items for this section.
    public function items()
    {
        return $this->hasMany(SectionItem::class)->orderBy('order');
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    //Get the item count.
    public function getItemCountAttribute(): int
    {
        return $this->items->count();
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    //Scope a query to only include active sections.
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    //Scope a query to order sections by order.
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    //Scope a query to search by name or key.
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('key', 'LIKE', "%{$search}%")
              ->orWhere('type', 'LIKE', "%{$search}%");
        });
    }

    //Scope a query by section type key.
    public function scopeByType($query, string $typeKey)
    {
        return $query->whereHas('sectionType', function ($q) use ($typeKey) {
            $q->where('key', $typeKey);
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

    //Check if the section is active.
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    //Activate the section.
    public function activate(): self
    {
        $this->is_active = true;
        $this->save();

        return $this;
    }

    //Deactivate the section.
    public function deactivate(): self
    {
        $this->is_active = false;
        $this->save();

        return $this;
    }


    //Toggle the active status of the section.
    public function toggleActive(): self
    {
        $this->is_active = !$this->is_active;
        $this->save();

        return $this;
    }
}