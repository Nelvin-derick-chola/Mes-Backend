<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageRevision extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'page_id',
        'version',
        'data',
        'change_summary',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be appended to JSON responses.
     *
     * @var array<string>
     */
    protected $appends = [
        'created_by_name',
    ];

    /**
     * The default number of items per page for pagination.
     */
    protected $perPage = 20;

    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the page that this revision belongs to.
     */
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Get the user who created this revision.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    /**
     * Get the creator's name.
     */
    public function getCreatedByNameAttribute(): ?string
    {
        return $this->creator?->name ?? 'System';
    }

    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    /**
     * Scope a query to search by change summary.
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where('change_summary', 'LIKE', "%{$search}%");
    }

    /**
     * Scope a query by page.
     */
    public function scopeByPage($query, int $pageId)
    {
        return $query->where('page_id', $pageId);
    }

    /**
     * Scope a query by version.
     */
    public function scopeByVersion($query, int $version)
    {
        return $query->where('version', $version);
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
     * Restore the page to this revision.
     *
     * @return Page
     */
    public function restore(): Page
    {
        $page = $this->page;
        $page->update($this->data);

        // Create a new revision for the restore action
        $page->createRevision('Restored from revision #' . $this->version);

        return $page->refresh();
    }

    /**
     * Check if this is the latest revision.
     *
     * @return bool
     */
    public function isLatest(): bool
    {
        $latest = static::where('page_id', $this->page_id)->max('version');

        return $this->version === $latest;
    }

    /**
     * Get the previous revision.
     *
     * @return PageRevision|null
     */
    public function previous(): ?self
    {
        return static::where('page_id', $this->page_id)
            ->where('version', '<', $this->version)
            ->orderBy('version', 'desc')
            ->first();
    }

    /**
     * Get the next revision.
     *
     * @return PageRevision|null
     */
    public function next(): ?self
    {
        return static::where('page_id', $this->page_id)
            ->where('version', '>', $this->version)
            ->orderBy('version', 'asc')
            ->first();
    }

    /**
     * Get the diff between this revision and another.
     *
     * @param PageRevision $other
     * @return array
     */
    public function diff(PageRevision $other): array
    {
        $current = $this->data;
        $previous = $other->data;

        $diff = [];

        foreach ($current as $key => $value) {
            if (!isset($previous[$key])) {
                $diff[$key] = ['new' => $value, 'old' => null];
            } elseif ($previous[$key] != $value) {
                $diff[$key] = ['new' => $value, 'old' => $previous[$key]];
            }
        }

        foreach ($previous as $key => $value) {
            if (!isset($current[$key])) {
                $diff[$key] = ['new' => null, 'old' => $value];
            }
        }

        return $diff;
    }
}