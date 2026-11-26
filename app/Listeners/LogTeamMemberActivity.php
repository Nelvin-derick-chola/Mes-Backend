<?php

namespace App\Listeners;

use App\Events\TeamMemberCreated;
use App\Events\TeamMemberUpdated;
use App\Events\TeamMemberDeleted;
use Illuminate\Support\Facades\Log;

class LogTeamMemberActivity
{
    public function handle($event): void
    {
        $action = match (get_class($event)) {
            TeamMemberCreated::class => 'created',
            TeamMemberUpdated::class => 'updated',
            TeamMemberDeleted::class => 'deleted',
            default => 'unknown'
        };
        
        Log::info("Team member {$action}", [
            'member_uuid' => $event->member->uuid ?? null,
            'member_name' => $event->member->name ?? null,
            'timestamp' => now(),
        ]);
    }
}