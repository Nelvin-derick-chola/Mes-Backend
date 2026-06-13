<?php

namespace App\Models;

use App\Traits\UuidTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamCategory extends Model
{
    use HasFactory, SoftDeletes, UuidTrait;

    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'description',
        'order',
        'is_active',
        'show_on_homepage',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_on_homepage' => 'boolean',
        'order' => 'integer',
    ];

    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'category_id');
    }

    public function activeTeamMembers()
    {
        return $this->hasMany(TeamMember::class, 'category_id')->where('is_active', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}