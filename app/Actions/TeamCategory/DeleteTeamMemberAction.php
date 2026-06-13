<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;
use App\Traits\ImageUploadTrait;

class DeleteTeamMemberAction
{
    use ImageUploadTrait;

    public function execute(TeamMember $member): bool
    {
        if ($member->photo) {
            $this->deleteImage($member->photo);
        }
        
        return $member->delete();
    }
}