<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;

class UpdateTeamMemberAnalytics
{
    public function handle($event): void
    {
        Log::info('Team member analytics updated', [
            'event_type' => get_class($event),
            'timestamp' => now(),
        ]);
    }
}