<?php
namespace App\Listeners;

use App\Events\ServiceCategoryCreated;
use App\Events\ServiceCategoryUpdated;
use App\Events\ServiceCategoryDeleted;
use Illuminate\Support\Facades\Log;

class LogServiceCategoryActivity
{
    public function handle($event): void
    {
        $action = match(true) {
            $event instanceof ServiceCategoryCreated => 'created',
            $event instanceof ServiceCategoryUpdated => 'updated',
            $event instanceof ServiceCategoryDeleted => 'deleted',
            default => 'modified'
        };
        
        Log::channel('service_categories')->info("Category {$action}", [
            'category_id' => $event->category->id,
            'category_uuid' => $event->category->uuid,
            'category_name' => $event->category->name,
            'user_id' => auth()->id(),
            'timestamp' => now()->toISOString()
        ]);
    }
}