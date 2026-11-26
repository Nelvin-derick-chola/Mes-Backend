<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Actions\UpdateSectionAction;
use App\Services\SettingService;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
         $this->app->bind(UpdateSectionAction::class, function ($app) {
        return new UpdateSectionAction();
   
    });



    
        $this->app->singleton(SettingService::class, function () {
        return new SettingService();
    });
    }

    public function boot(): void
    {
        //
    }
}

