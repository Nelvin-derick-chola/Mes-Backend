<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidTrait;

class SectionType extends Model
{
    use HasFactory, UuidTrait;
    
    protected $fillable = [
        'uuid', 'key', 'name', 'description', 'component',
        'default_settings', 'allowed_fields', 'is_active'
    ];
    
    protected $casts = [
        'default_settings' => 'array',
        'allowed_fields' => 'array',
        'is_active' => 'boolean',
    ];
    
    public function sections()
    {
        return $this->hasMany(Section::class, 'section_type_id');
    }
}