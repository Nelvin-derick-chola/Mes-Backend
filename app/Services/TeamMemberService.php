<?php

namespace App\Services;

use App\Models\TeamMember;
use App\Actions\TeamMember\CreateTeamMemberAction;
use App\Actions\TeamMember\UpdateTeamMemberAction;
use App\Actions\TeamMember\DeleteTeamMemberAction;
use App\Actions\TeamMember\ToggleTeamMemberActiveAction;
use App\Actions\TeamMember\ToggleTeamMemberFeaturedAction;
use App\Events\TeamMemberCreated;
use App\Events\TeamMemberUpdated;
use App\Events\TeamMemberDeleted;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TeamMemberService
{
    public function __construct(
        private CreateTeamMemberAction $createAction,
        private UpdateTeamMemberAction $updateAction,
        private DeleteTeamMemberAction $deleteAction,
        private ToggleTeamMemberActiveAction $toggleActiveAction,
        private ToggleTeamMemberFeaturedAction $toggleFeaturedAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    //Get paginated team members with optional filters.
    public function getAll(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'team_members_' . md5(json_encode($filters) . $perPage);

        return Cache::remember($cacheKey, 3600, function () use ($filters, $perPage) {
            $query = TeamMember::with('category');

            // 🔥 Filter by category ID (not UUID)
            if (isset($filters['category_id'])) {
                $query->where('category_id', (int) $filters['category_id']);
            }

            if (isset($filters['is_active'])) {
                $query->where('is_active', (bool) $filters['is_active']);
            }

            if (isset($filters['is_featured'])) {
                $query->where('is_featured', (bool) $filters['is_featured']);
            }

            return $query->orderBy('order')->paginate($perPage);
        });
    }

    //Get featured team members.
    public function getFeatured(): Collection
    {
        return Cache::remember('team_members_featured', 3600, function () {
            return TeamMember::with('category')
                ->featured()
                ->active()
                ->orderBy('order')
                ->get();
        });
    }

    //Get active team members by category ID.
    public function getByCategory(int $categoryId): Collection
    {
        $cacheKey = 'team_members_category_' . $categoryId;

        return Cache::remember($cacheKey, 3600, function () use ($categoryId) {
            return TeamMember::with('category')
                ->where('category_id', $categoryId)
                ->active()
                ->orderBy('order')
                ->get();
        });
    }

    //Find a team member by ID.
    public function findById(int $id): TeamMember
    {
        return TeamMember::with('category')->findOrFail($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions and events)
    // ──────────────────────────────────────────────────────────────

    //Create a new team member.
    public function create(array $data): TeamMember
    {
        $member = DB::transaction(function () use ($data) {
            $member = $this->createAction->execute($data);
            $this->clearCache();
            return $member;
        });

        event(new TeamMemberCreated($member));

        Log::info('Team member created', [
            'member_id' => $member->id,
            'name' => $member->name,
            'category_id' => $member->category_id,
            'user_id' => auth()->id(),
        ]);

        return $member;
    }

    //Update an existing team member.
    public function update(TeamMember $member, array $data): TeamMember
    {
        $updatedMember = DB::transaction(function () use ($member, $data) {
            $updated = $this->updateAction->execute($member, $data);
            $this->clearCache();
            return $updated;
        });

        event(new TeamMemberUpdated($updatedMember));

        Log::info('Team member updated', [
            'member_id' => $updatedMember->id,
            'name' => $updatedMember->name,
            'user_id' => auth()->id(),
        ]);

        return $updatedMember;
    }


    //Delete a team member (soft delete).
    public function delete(TeamMember $member): bool
    {
        $result = DB::transaction(function () use ($member) {
            $result = $this->deleteAction->execute($member);
            $this->clearCache();
            return $result;
        });

        if ($result) {
            event(new TeamMemberDeleted($member));

            Log::info('Team member deleted', [
                'member_id' => $member->id,
                'name' => $member->name,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    //Toggle active status.
    public function toggleActive(TeamMember $member): TeamMember
    {
        $updatedMember = DB::transaction(function () use ($member) {
            $updated = $this->toggleActiveAction->execute($member);
            $this->clearCache();
            return $updated;
        });

        Log::info('Team member active status toggled', [
            'member_id' => $updatedMember->id,
            'is_active' => $updatedMember->is_active,
            'user_id' => auth()->id(),
        ]);

        return $updatedMember;
    }

    public function toggleFeatured(TeamMember $member): TeamMember
    {
        $updatedMember = DB::transaction(function () use ($member) {
            $updated = $this->toggleFeaturedAction->execute($member);
            $this->clearCache();
            return $updated;
        });

        Log::info('Team member featured status toggled', [
            'member_id' => $updatedMember->id,
            'is_featured' => $updatedMember->is_featured,
            'user_id' => auth()->id(),
        ]);

        return $updatedMember;
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    //Clear all team member-related caches.
    private function clearCache(): void
    {
        Cache::forget('team_members_featured');

        if (config('cache.default') === 'redis') {
            Cache::tags(['team_members'])->flush();
        } else {
            Cache::flush();
        }
    }
}