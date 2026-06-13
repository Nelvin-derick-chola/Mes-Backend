<?php

namespace App\Listeners;

use App\Events\PageCreated;
use App\Events\PageUpdated;
use App\Events\PageDeleted;
use Illuminate\Support\Facades\Cache;

class ClearPageCache
{
    public function handle($event): void
    {
        Cache::forget("page_{$event->page->slug}");
        Cache::forget('pages_list');
        Cache::forget('pages_admin');
        
        if (config('cache.default') === 'redis') {
            Cache::tags(['pages'])->flush();
        }
    }
}