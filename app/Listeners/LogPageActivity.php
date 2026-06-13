<?php

namespace App\Listeners;

use App\Events\PageCreated;
use App\Events\PageUpdated;
use App\Events\PageDeleted;
use App\Events\PagePublished;
use Illuminate\Support\Facades\Log;

class LogPageActivity
{
    public function handle($event): void
    {
        $action = match(true) {
            $event instanceof PageCreated => 'created',
            $event instanceof PageUpdated => 'updated',
            $event instanceof PageDeleted => 'deleted',
            $event instanceof PagePublished => 'published',
            default => 'modified'
        };
        
        Log::channel('pages')->info("Page {$action}", [
            'page_id' => $event->page->id,
            'page_slug' => $event->page->slug,
            'page_name' => $event->page->name,
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'ip_address' => request()->ip(),
        ]);
    }
}