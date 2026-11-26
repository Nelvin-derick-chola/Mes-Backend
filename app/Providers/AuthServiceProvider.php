<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;


use App\Models\Service;
use App\Policies\ServicePolicy;

use App\Models\ServiceCategory;
use App\Policies\ServiceCategoryPolicy;

use App\Models\Testimonial;
use App\Policies\TestimonialPolicy;

use App\Models\PageRevision;
use App\Policies\PageRevisionPolicy;

use App\Models\PageTemplate;
use App\Policies\PageTemplatePolicy;

use App\Models\SectionItem;
use App\Policies\SectionItemPolicy;

use App\Models\Section;
use App\Policies\SectionPolicy;

use App\Models\Page;
use App\Policies\PagePolicy;

use App\Models\TeamCategory;
use App\Policies\TeamCategoryPolicy;

use App\Models\Setting;
use App\Policies\SettingPolicy;

use App\Models\Contact;
use App\Policies\ContactPolicy;


use App\Models\Media;
use App\Policies\MediaPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Page::class => PagePolicy::class,
        Section::class => SectionPolicy::class,
        SectionItem::class => SectionItemPolicy::class,
        PageTemplate::class => PageTemplatePolicy::class,
        PageRevision::class => PageRevisionPolicy::class,
        Testimonial::class => TestimonialPolicy::class,   
        ServiceCategory::class => ServiceCategoryPolicy::class, 
        Service::class => ServicePolicy::class, 
        TeamCategory::class => TeamCategoryPolicy::class,
        Setting::class => SettingPolicy::class,
        Contact::class => ContactPolicy::class,
        Media::class => MediaPolicy::class,
    ];
    
    //Register any authentication / authorization services.
    public function boot(): void
    {
        $this->registerPolicies();
    }
}