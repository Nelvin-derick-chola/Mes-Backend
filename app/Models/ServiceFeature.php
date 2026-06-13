<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\UuidTrait;

class ServiceFeature extends Model
{
    use HasFactory, UuidTrait;
    
    protected $fillable = ['uuid', 'service_id', 'feature', 'sort_order'];
    
    protected $casts = ['sort_order' => 'integer'];
    
    protected $hidden = ['id'];
    
    public function service(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}