<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class TeamCategory extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
        'is_active',
        'show_on_homepage',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'show_on_homepage' => 'boolean',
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
        'team_members_count',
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
        // 🔥 Auto-set defaults on creation
        static::creating(function ($model) {
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = Str::slug($model->name);
            }
            if (!isset($model->order)) {
                $model->order = static::max('order') + 1;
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
     * Get all team members belonging to this category.
     */
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'category_id');
    }

    /**
     * Get only active team members belonging to this category.
     */
    public function activeTeamMembers()
    {
        return $this->hasMany(TeamMember::class, 'category_id')->where('is_active', true);
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the number of team members in this category.
     */
    public function getTeamMembersCountAttribute(): int
    {
        return $this->teamMembers()->count();
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    /**
     * Scope a query to only include active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to order by 'order', then by name.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    /**
     * Scope a query to only include categories shown on homepage.
     */
    public function scopeFeaturedOnHomepage($query)
    {
        return $query->where('show_on_homepage', true);
    }

    /**
     * Scope a query to search by name or description.
     */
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