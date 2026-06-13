<?php

namespace App\Listeners;

use App\Events\TestimonialCreated;
use App\Events\TestimonialUpdated;
use App\Events\TestimonialDeleted;
use App\Events\TestimonialVerified;
use Illuminate\Support\Facades\Log;

class LogTestimonialActivity
{
    public function handle($event): void
    {
        $action = match(true) {
            $event instanceof TestimonialCreated => 'created',
            $event instanceof TestimonialUpdated => 'updated',
            $event instanceof TestimonialDeleted => 'deleted',
            $event instanceof TestimonialVerified => 'verified',
            default => 'modified'
        };

        $logData = [
            'testimonial_id' => $event->testimonial->id,
            'testimonial_uuid' => $event->testimonial->uuid,
            'testimonial_name' => $event->testimonial->name,
            'action' => $action,
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toISOString()
        ];

        // Add changes for update events
        if ($event instanceof TestimonialUpdated && isset($event->changes)) {
            $logData['changes'] = $event->changes;
        }

        // Add verification method
        if ($event instanceof TestimonialVerified) {
            $logData['verification_method'] = $event->method;
        }

        Log::channel('testimonials')->info("Testimonial {$action}", $logData);
    }
}