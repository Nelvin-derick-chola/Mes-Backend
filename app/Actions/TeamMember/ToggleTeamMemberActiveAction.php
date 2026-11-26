<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;

class ToggleTeamMemberActiveAction
{
    public function execute(TeamMember $member): TeamMember
    {
        $member->is_active = !$member->is_active;
        $member->save();

        return $member->refresh();
    }
}