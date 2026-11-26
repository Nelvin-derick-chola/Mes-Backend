<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Cache;

class ClearTeamMemberCache
{
    public function handle($event): void
    {
        Cache::forget('team_members_all');
        Cache::forget('team_members_featured');
        Cache::forget('team_members_active');
    }
}