<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;
use App\Models\TeamCategory;
use App\Traits\ImageUploadTrait;
use Illuminate\Support\Str;

class CreateTeamMemberAction
{
    use ImageUploadTrait;

    public function execute(array $data): TeamMember
    {
        // Find category by UUID
        $category = TeamCategory::where('uuid', $data['category_uuid'])->firstOrFail();
        
        // Handle photo upload
        if (isset($data['photo']) && $data['photo']) {
            $data['photo'] = $this->uploadImage($data['photo'], 'team-members');
        }
        
        $data['category_id'] = $category->id;
        $data['order'] = $data['order'] ?? TeamMember::max('order') + 1;
        
        return TeamMember::create($data);
    }
}