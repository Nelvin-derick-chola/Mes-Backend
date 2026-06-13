<?php

namespace App\Listeners;

use App\Events\TeamCategoryCreated;
use Illuminate\Support\Facades\Cache;

class ClearTeamCategoryCache
{
    public function handle(TeamCategoryCreated $event): void
    {
        Cache::forget('team_categories_all');
        Cache::forget('team_categories_active');
    }
}