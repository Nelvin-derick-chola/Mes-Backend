<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateTeamMemberAction
{

    public function execute(TeamMember $member, array $data): TeamMember
    {
        //Prepare the data
        $data = $this->prepareData($member, $data);

        //Handle photo upload (delete old, upload new)
        if (isset($data['photo']) && $data['photo']) {
            // Delete old photo if exists
            if ($member->photo) {
                $this->deletePhoto($member->photo);
            }
            $data['photo'] = $this->uploadPhoto($data['photo']);
        }

        //Update the team member
        $member->update($data);

        return $member->refresh();
    }

    protected function prepareData(TeamMember $member, array $data): array
    {
        //Ensure category_id is cast to integer
        if (isset($data['category_id'])) {
            $data['category_id'] = (int) $data['category_id'];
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

            Log::info('Team member photo uploaded', ['path' => $storedPath, 'disk' => $disk]);

            return $storedPath;
        } catch (\Exception $e) {
            throw new \RuntimeException('Failed to upload team member photo: ' . $e->getMessage());
        }
    }


    protected function deletePhoto(string $path): bool
    {
        $disk = config('filesystems.default_public', 'public');

        if (Storage::disk($disk)->exists($path)) {
            $deleted = Storage::disk($disk)->delete($path);
            if ($deleted) {
                Log::info('Team member photo deleted', ['path' => $path]);
            }
            return $deleted;
        }

        return false;
    }
}