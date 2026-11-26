<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;

class ToggleTeamMemberFeaturedAction
{
    public function execute(TeamMember $member): TeamMember
    {
        $member->is_featured = !$member->is_featured;
        $member->save();

        return $member->refresh();
    }
}