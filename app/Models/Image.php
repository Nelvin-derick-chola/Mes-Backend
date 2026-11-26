<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidTrait;

class Image extends Model
{
    use HasFactory, UuidTrait;

    protected $fillable = [
        'uuid',
        'filename',
        'path',
        'url',
        'size',
        'mime_type',
        'alt_text',
        'title',
        'caption',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'size' => 'integer',
    ];
}