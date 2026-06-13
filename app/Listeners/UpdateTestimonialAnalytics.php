<?php

namespace App\Listeners;

use App\Events\TestimonialCreated;
use App\Events\TestimonialUpdated;
use App\Events\TestimonialDeleted;
use App\Events\TestimonialVerified;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UpdateTestimonialAnalytics
{
    public function handle($event): void
    {
        // Update average rating cache
        $averageRating = DB::table('testimonials')
            ->where('is_active', true)
            ->where('is_verified', true)
            ->avg('rating');
        
        Cache::put('testimonials_avg_rating', round($averageRating, 2), 3600);
        
        // Update rating distribution cache
        $distribution = [
            5 => DB::table('testimonials')->where('rating', 5)->where('is_verified', true)->count(),
            4 => DB::table('testimonials')->where('rating', 4)->where('is_verified', true)->count(),
            3 => DB::table('testimonials')->where('rating', 3)->where('is_verified', true)->count(),
            2 => DB::table('testimonials')->where('rating', 2)->where('is_verified', true)->count(),
            1 => DB::table('testimonials')->where('rating', 1)->where('is_verified', true)->count(),
        ];
        
        Cache::put('testimonials_rating_distribution', $distribution, 3600);
    }
}