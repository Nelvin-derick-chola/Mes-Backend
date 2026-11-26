<?php
namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        // Service Category Events
        \App\Events\ServiceCategoryCreated::class => [
            \App\Listeners\LogServiceCategoryActivity::class,
            \App\Listeners\ClearServiceCategoryCache::class,
        ],
        \App\Events\ServiceCategoryUpdated::class => [
            \App\Listeners\LogServiceCategoryActivity::class,
            \App\Listeners\ClearServiceCategoryCache::class,
        ],
        \App\Events\ServiceCategoryDeleted::class => [
            \App\Listeners\LogServiceCategoryActivity::class,
            \App\Listeners\ClearServiceCategoryCache::class,
        ],
        
        // Service Events
        \App\Events\ServiceCreated::class => [
            \App\Listeners\LogServiceActivity::class,
            \App\Listeners\ClearServiceCache::class,
            \App\Listeners\SendServiceNotification::class,
            \App\Listeners\UpdateSearchIndex::class,
        ],
        
        // Tracking Events
        \App\Events\ShipmentTracked::class => [
            \App\Listeners\LogTrackingActivity::class,
            \App\Listeners\UpdateTrackingAnalytics::class,
            \App\Listeners\SendTrackingNotification::class,
        ],


        // Testimonial Events
        \App\Events\TestimonialCreated::class => [
            \App\Listeners\LogTestimonialActivity::class,
            \App\Listeners\ClearTestimonialCache::class,
            \App\Listeners\SendTestimonialNotification::class,
            \App\Listeners\UpdateTestimonialAnalytics::class,
        ],
        \App\Events\TestimonialUpdated::class => [
            \App\Listeners\LogTestimonialActivity::class,
            \App\Listeners\ClearTestimonialCache::class,
            \App\Listeners\UpdateTestimonialAnalytics::class,
        ],
        \App\Events\TestimonialDeleted::class => [
            \App\Listeners\LogTestimonialActivity::class,
            \App\Listeners\ClearTestimonialCache::class,
            \App\Listeners\UpdateTestimonialAnalytics::class,
        ],
        \App\Events\TestimonialVerified::class => [
            \App\Listeners\LogTestimonialActivity::class,
            \App\Listeners\ClearTestimonialCache::class,
            \App\Listeners\SendTestimonialNotification::class,
            \App\Listeners\UpdateTestimonialAnalytics::class,
        ],


        // ✅ ADD TEAM MEMBER EVENTS
        \App\Events\TeamMemberCreated::class => [
            \App\Listeners\LogTeamMemberActivity::class,
            \App\Listeners\ClearTeamMemberCache::class,
            \App\Listeners\SendTeamMemberNotification::class,
            \App\Listeners\UpdateTeamMemberAnalytics::class,
        ],
        \App\Events\TeamMemberUpdated::class => [
            \App\Listeners\LogTeamMemberActivity::class,
            \App\Listeners\ClearTeamMemberCache::class,
            \App\Listeners\UpdateTeamMemberAnalytics::class,
        ],
        \App\Events\TeamMemberDeleted::class => [
            \App\Listeners\LogTeamMemberActivity::class,
            \App\Listeners\ClearTeamMemberCache::class,
            \App\Listeners\UpdateTeamMemberAnalytics::class,
        ],
    ];
}