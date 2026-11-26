<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes;

    //The attributes that are mass assignable.
    protected $fillable = [
        'name',
        'email',
        'position',
        'company',
        'content',
        'rating',
        'avatar',
        'sort_order',
        'is_active',
        'is_featured',
        'is_verified',
        'verified_at',
        'verified_by',
        'verification_method',
        'verification_token',
        'token_expires_at',
        'meta_data',
    ];

    //The attributes that should be cast.
    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'sort_order' => 'integer',
        'meta_data' => 'array',
        'verified_at' => 'datetime',
        'token_expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    //The attributes that should be appended to JSON responses.
    protected $appends = [
        'avatar_url',
        'is_verified_human',
    ];

    //The default number of items per page for pagination.
    protected $perPage = 20;



    // ──────────────────────────────────────────────────────────────
    // BOOT
    // ──────────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function ($model) {
            // 🔥 Auto-generate sort_order if not provided
            if (!isset($model->sort_order)) {
                $model->sort_order = static::max('sort_order') + 1;
            }

            // 🔥 Auto-set default values if not provided
            if (!isset($model->is_active)) {
                $model->is_active = true;
            }
            if (!isset($model->is_featured)) {
                $model->is_featured = false;
            }
            if (!isset($model->is_verified)) {
                $model->is_verified = false;
            }
            if (!isset($model->rating)) {
                $model->rating = 5;
            }

            // 🔥 Auto-set created_by if using audit trail (optional)
            // if (Auth::check() && !$model->created_by) {
            //     $model->created_by = Auth::id();
            // }
        });

        static::updating(function ($model) {
            // 🔥 Auto-set updated_by if using audit trail (optional)
            // if (Auth::check()) {
            //     $model->updated_by = Auth::id();
            // }
        });
    }





    // ──────────────────────────────────────────────────────────────
    // RELATIONSHIPS
    // ──────────────────────────────────────────────────────────────

    //Get the user who verified this testimonial.
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }




    // ──────────────────────────────────────────────────────────────
    // ACCESSORS & MUTATORS
    // ──────────────────────────────────────────────────────────────

    // Get the full URL for the avatar.
    public function getAvatarUrlAttribute(): ?string
    {
        if ($this->avatar) {
            return Storage::url($this->avatar);
        }

        //Generate a default avatar from the name
        if ($this->name) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
        }

        return null;
    }

    //Get human-readable verification status.
    public function getIsVerifiedHumanAttribute(): string
    {
        return $this->is_verified ? 'Verified' : 'Pending';
    }

    //Get a shortened version of the content.
    // public function getExcerptAttribute(int $length = 100): string
    // {
    //     return Str::limit($this->content, $length);
    // }


    public function getExcerptAttribute($length = 100): string
{
    // Ensure $length is an integer
    $length = (int) $length ?: 100;
    return Str::limit($this->content, $length);
}


    // ──────────────────────────────────────────────────────────────
    // SCOPES
    // ──────────────────────────────────────────────────────────────

    //Scope a query to only include active testimonials.
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    //Scope a query to only include featured testimonials.
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    //Scope a query to only include verified testimonials.
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    //Scope a query to only include unverified testimonials.
    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }

    //Scope a query to order testimonials by sort_order.
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    //Scope a query to filter by minimum rating.
    public function scopeByRating($query, int $minRating = 4)
    {
        return $query->where('rating', '>=', $minRating);
    }

    //Scope a query to search by name, company, or content.
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('company', 'LIKE', "%{$search}%")
              ->orWhere('position', 'LIKE', "%{$search}%")
              ->orWhere('content', 'LIKE', "%{$search}%");
        });
    }

    //Scope a query to only include testimonials with a valid token.
    public function scopeWithValidToken($query, string $token)
    {
        return $query->where('verification_token', $token)
            ->where('token_expires_at', '>', now());
    }




    // ──────────────────────────────────────────────────────────────
    // ROUTE BINDING
    // ──────────────────────────────────────────────────────────────


    //Get the route key for the model.
    // Uses ID for route model binding (simpler and faster).

    public function getRouteKeyName(): string
    {
        return 'id';
    }




    // ──────────────────────────────────────────────────────────────
    // HELPERS
    // ──────────────────────────────────────────────────────────────

    ///Check if the testimonial is active.
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    //Check if the testimonial is featured.
    public function isFeatured(): bool
    {
        return (bool) $this->is_featured;
    }

    //Check if the testimonial is verified.
    public function isVerified(): bool
    {
        return (bool) $this->is_verified;
    }

    //Check if the testimonial has a valid verification token.
    public function hasValidToken(): bool
    {
        return $this->verification_token !== null
            && $this->token_expires_at !== null
            && $this->token_expires_at > now();
    }

    //Activate the testimonial.
    public function activate(): self
    {
        $this->is_active = true;
        $this->save();

        return $this;
    }

    //Deactivate the testimonial.
    public function deactivate(): self
    {
        $this->is_active = false;
        $this->save();

        return $this;
    }

    //Toggle the active status.
    public function toggleActive(): self
    {
        $this->is_active = !$this->is_active;
        $this->save();

        return $this;
    }

    //Toggle the featured status.
    public function toggleFeatured(): self
    {
        $this->is_featured = !$this->is_featured;
        $this->save();

        return $this;
    }

    //Generate a verification token.
    public function generateVerificationToken(int $days = 7): string
    {
        $token = Str::random(64);

        $this->update([
            'verification_token' => $token,
            'token_expires_at' => now()->addDays($days),
            'verification_method' => 'email',
        ]);

        return $token;
    }

    //Mark the testimonial as verified.
    public function markAsVerified(string $method = 'admin'): self
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => Auth::id(),
            'verification_method' => $method,
            'verification_token' => null,
            'token_expires_at' => null,
        ]);

        return $this;
    }

    //Mark the testimonial as unverified.
    public function markAsUnverified(): self
    {
        $this->update([
            'is_verified' => false,
            'verified_at' => null,
            'verified_by' => null,
            'verification_method' => null,
        ]);

        return $this;
    }

    //Verify the testimonial using a token.
    public function verifyByToken(string $token): bool
    {
        if (!$this->hasValidToken() || $this->verification_token !== $token) {
            return false;
        }

        $this->markAsVerified('email');
        return true;
    }

    /**
     * 
     */
    public function getStarsAttribute(): string
    {
        return str_repeat('⭐', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }
}