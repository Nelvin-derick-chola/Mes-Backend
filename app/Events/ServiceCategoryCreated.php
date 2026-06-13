<?php
namespace App\Events;

use App\Models\ServiceCategory;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ServiceCategoryCreated
{
    use Dispatchable, SerializesModels;
    
    public function __construct(public ServiceCategory $category)
    {
    }
}