<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateTeamMemberAction
{

    public function execute(array $data): TeamMember
    {
        //Prepare the data
        $data = $this->prepareData($data);

        //Handle photo upload
        if (isset($data['photo']) && $data['photo']) {
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }

        //Create the team member
        return TeamMember::create($data);
    }

    protected function prepareData(array $data): array
    {
        //Ensure category_id is cast to integer
        if (isset($data['category_id'])) {
            $data['category_id'] = (int) $data['category_id'];
        }

        //Set default order if not provided (per category)
        if (!isset($data['order'])) {
            $data['order'] = TeamMember::where('category_id', $data['category_id'] ?? null)
                ->max('order') + 1;
        }

        //Set default booleans if not provided
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }
        if (!isset($data['is_featured'])) {
            $data['is_featured'] = false;
        }

        //Remove any fields that shouldn't be mass-assigned
        unset($data['photo_url'], $data['social_links']);

        return $data;
    }

    protected function uploadPhoto($photo): string
    {
        try {
            $filename = time() . '_' . Str::random(16) . '.' . $photo->getClientOriginalExtension();
            $path = 'team-members/' . date('Y/m/d');

            $disk = config('filesystems.default_public', 'public');
            $storedPath = $photo->storeAs($path, $filename, $disk);

            if (!$storedPath) {
                throw new \RuntimeException('Failed to upload team member photo.');
            }

            return $storedPath;
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to upload team member photo: ' . $e->getMessage());
        }
    }
}