<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $table = 'testimonials';
    
    protected $fillable = [
        'uuid', 'name', 'email', 'position', 'company', 'content',
        'rating', 'avatar', 'sort_order', 'is_active', 'is_featured',
        'is_verified', 'verified_at', 'verified_by', 'verification_method',
        'verification_token', 'token_expires_at', 'meta_data',
    ];
    
    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'sort_order' => 'integer',
        'meta_data' => 'array',
        'verified_at' => 'datetime',
        'token_expires_at' => 'datetime',
    ];
    
    protected $hidden = ['id'];
    
    // Boot method for UUID generation
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
    
    // Relationships
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
    
    // Accessors
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar ? asset('storage/' . $this->avatar) : null;
    }
    
    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
    
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }
    
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }
    
    public function scopeByRating($query, int $minRating = 4)
    {
        return $query->where('rating', '>=', $minRating);
    }
    
    // Generate verification token
    public function generateVerificationToken(): string
    {
        $token = Str::random(64);
        $this->update([
            'verification_token' => $token,
            'token_expires_at' => now()->addDays(7),
        ]);
        return $token;
    }
    
    // Mark as verified
    public function markAsVerified(string $method = 'admin'): void
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'verification_method' => $method,
            'verification_token' => null,
            'token_expires_at' => null,
        ]);
    }

    public function getRouteKeyName(): string
{
    return 'uuid';  // ✅ This tells Laravel to use 'uuid' instead of 'id'
}
}