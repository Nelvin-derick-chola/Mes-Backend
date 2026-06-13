<?php
namespace App\Listeners;

use App\Events\ServiceCategoryCreated;
use App\Events\ServiceCategoryUpdated;
use App\Events\ServiceCreated;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdminNotification;

class SendServiceNotification
{
    public function handle($event): void
    {
        // Only send for important events
        $shouldNotify = match(true) {
            $event instanceof ServiceCategoryCreated => true,
            $event instanceof ServiceCreated => true,
            default => false
        };
        
        if ($shouldNotify && app()->environment('production')) {
            Mail::to(config('mail.admin_email'))->send(
                new AdminNotification($event)
            );
        }
    }
}