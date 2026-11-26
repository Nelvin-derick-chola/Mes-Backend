<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class TeamMember extends Model
{
    use HasFactory, SoftDeletes;

    //The attributes that are mass assignable.
    protected $fillable = [
        'category_id',
        'name',
        'position',
        'bio',
        'email',
        'phone',
        'photo',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'order',
        'is_active',
        'is_featured',
    ];

    //The attributes that should be cast.
    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    //The attributes that should be appended to JSON responses.
    protected $appends = [
        'photo_url',
        'social_links',
    ];

    //The default number of items per page for pagination.
    protected $perPage = 20;

    //The relationships that should always be loaded.
    protected $with = ['category'];

    //Touch the parent category when this team member is updated.
    protected $touches = ['category'];

    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function ($model) {
            //Auto-set order if not provided (per category)
            if (!isset($model->order)) {
                $model->order = static::where('category_id', $model->category_id)
                    ->max('order') + 1;
            }

            //Set default booleans if not provided
            if (!isset($model->is_active)) {
                $model->is_active = true;
            }
            if (!isset($model->is_featured)) {
                $model->is_featured = false;
            }
        });
    }

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    //Get the category that this team member belongs to.
    public function category()
    {
        return $this->belongsTo(TeamCategory::class, 'category_id');
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    //Get the full URL for the photo.
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }

        return asset('images/default-avatar.png');
    }

    //Get social media links as an array.
    public function getSocialLinksAttribute(): array
    {
        return array_filter([
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'linkedin' => $this->linkedin,
            'instagram' => $this->instagram,
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    //Scope a query to only include active team members.
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    //Scope a query to only include featured team members.
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    //Scope a query to order members by 'order', then by name.
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    //Scope a query by category ID.
    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope a query to search by name, position, or bio.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('position', 'LIKE', "%{$search}%")
              ->orWhere('bio', 'LIKE', "%{$search}%");
        });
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

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function isFeatured(): bool
    {
        return (bool) $this->is_featured;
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
}