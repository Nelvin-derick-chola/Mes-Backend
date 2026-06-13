<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\UuidTrait;
use App\Traits\SlugTrait;

class PageTemplate extends Model
{
    use HasFactory, SoftDeletes, UuidTrait, SlugTrait;
    
    protected $fillable = [
        'uuid', 'name', 'slug', 'description', 'settings', 'is_active'
    ];
    
    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
    ];
    
    public function pages()
    {
        return $this->hasMany(Page::class, 'template_id');
    }
}