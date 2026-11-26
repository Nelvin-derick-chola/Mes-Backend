<?php

namespace App\Actions\TeamMember;

use App\Models\TeamMember;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeleteTeamMemberAction
{
    public function execute(TeamMember $member): bool
    {
        //Delete associated photo if exists
        if ($member->photo) {
            $this->deletePhoto($member->photo);
        }

        $result = $member->delete();

        if ($result) {
            Log::info('Team member deleted via action', [
                'member_id' => $member->id,
                'name' => $member->name,
            ]);
        }

        return $result;
    }

    public function forceDelete(TeamMember $member): bool
    {
        if ($member->photo) {
            $this->deletePhoto($member->photo);
        }

        $result = $member->forceDelete();

        if ($result) {
            Log::info('Team member force deleted via action', [
                'member_id' => $member->id,
                'name' => $member->name,
            ]);
        }

        return $result;
    }

    public function restore(TeamMember $member): bool
    {
        $result = $member->restore();

        if ($result) {
            Log::info('Team member restored via action', [
                'member_id' => $member->id,
                'name' => $member->name,
            ]);
        }

        return $result;
    }

    protected function deletePhoto(string $path): bool
    {
        $disk = config('filesystems.default_public', 'public');

        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }
}