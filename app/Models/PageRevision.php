<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidTrait;

class PageRevision extends Model
{
    use HasFactory, UuidTrait;
    
    protected $fillable = [
        'uuid', 'page_id', 'version', 'data', 'change_summary', 'created_by'
    ];
    
    protected $casts = [
        'data' => 'array',
    ];
    
    public function page()
    {
        return $this->belongsTo(Page::class);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}