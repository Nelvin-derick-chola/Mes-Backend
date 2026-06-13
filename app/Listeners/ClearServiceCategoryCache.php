<?php
namespace App\Listeners;

use App\Events\ServiceCategoryCreated;
use App\Events\ServiceCategoryUpdated;
use App\Events\ServiceCategoryDeleted;
use Illuminate\Support\Facades\Cache;

class ClearServiceCategoryCache
{
    public function handle($event): void
    {
        // Clear individual category cache
        Cache::forget("service_category_{$event->category->uuid}");
        
        // Clear list caches
        Cache::forget('service_categories_all');
        Cache::forget('service_categories_homepage');
        Cache::forget('service_categories_admin');
        
        // Clear paginated caches (more complex - could use tags)
        if (config('cache.default') === 'redis') {
            Cache::tags(['service_categories'])->flush();
        }
    }
}