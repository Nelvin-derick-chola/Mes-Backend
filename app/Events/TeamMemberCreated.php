<?php

namespace App\Events;

use App\Models\TeamMember;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TeamMemberCreated
{
    use Dispatchable, SerializesModels;

    public TeamMember $member;

    public function __construct(TeamMember $member)
    {
        $this->member = $member;
    }
}