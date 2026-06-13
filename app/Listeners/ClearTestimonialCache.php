<?php

namespace App\Listeners;

use App\Events\TestimonialCreated;
use App\Events\TestimonialUpdated;
use App\Events\TestimonialDeleted;
use App\Events\TestimonialVerified;
use Illuminate\Support\Facades\Cache;

class ClearTestimonialCache
{
    public function handle($event): void
    {
        // Clear individual testimonial cache
        Cache::forget("testimonial_{$event->testimonial->uuid}");
        
        // Clear all list caches
        Cache::forget('testimonials_all');
        Cache::forget('testimonials_featured');
        Cache::forget('testimonials_stats');
        Cache::forget('testimonials_active');
        
        // Clear paginated caches (if using Redis tags)
        if (config('cache.default') === 'redis') {
            Cache::tags(['testimonials'])->flush();
        }
    }
}