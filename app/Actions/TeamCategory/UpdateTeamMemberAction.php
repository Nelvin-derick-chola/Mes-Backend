<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;
use App\Traits\ImageUploadTrait;

class UpdateTeamMemberAction
{
    use ImageUploadTrait;

    public function execute(TeamMember $member, array $data): TeamMember
    {
        // Handle category UUID if provided
        if (isset($data['category_uuid'])) {
            $category = \App\Models\TeamCategory::where('uuid', $data['category_uuid'])->firstOrFail();
            $data['category_id'] = $category->id;
            unset($data['category_uuid']);
        }
        
        // Handle photo upload
        if (isset($data['photo']) && $data['photo']) {
            if ($member->photo) {
                $this->deleteImage($member->photo);
            }
            $data['photo'] = $this->uploadImage($data['photo'], 'team-members');
        }
        
        $member->update($data);
        
        return $member->fresh();
    }
}