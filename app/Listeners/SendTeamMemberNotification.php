<?php

namespace App\Listeners;

use App\Events\TeamMemberCreated;
use Illuminate\Support\Facades\Log;

class SendTeamMemberNotification
{
    public function handle(TeamMemberCreated $event): void
    {
        Log::info('Team member notification would be sent', [
            'member' => $event->member->name,
            'member_uuid' => $event->member->uuid,
        ]);
    }
}