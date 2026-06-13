<?php

namespace App\Listeners;

use App\Events\TestimonialCreated;
use App\Events\TestimonialVerified;
use App\Mail\TestimonialNotificationMail;
use App\Mail\TestimonialVerifiedMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendTestimonialNotification
{
    public function handle($event): void
    {
        // Only send in production
        if (!app()->environment('production')) {
            return;
        }

        try {
            if ($event instanceof TestimonialCreated) {
                // Notify admin about new testimonial
                Mail::to(config('mail.admin_email', 'admin@mercury.co.zm'))
                    ->send(new TestimonialNotificationMail($event->testimonial));
            }
            
            if ($event instanceof TestimonialVerified) {
                // Notify user that their testimonial is verified
                if ($event->testimonial->email) {
                    Mail::to($event->testimonial->email)
                        ->send(new TestimonialVerifiedMail($event->testimonial));
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to send testimonial notification', [
                'testimonial_id' => $event->testimonial->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}