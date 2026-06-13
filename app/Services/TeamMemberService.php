<?php

namespace App\Services;

use App\Actions\TeamMember\CreateTeamMemberAction;
use App\Actions\TeamMember\UpdateTeamMemberAction;
use App\Actions\TeamMember\DeleteTeamMemberAction;
use App\Actions\TeamMember\ToggleTeamMemberActiveAction;
use App\Actions\TeamMember\ToggleTeamMemberFeaturedAction;
use App\Models\TeamMember;
use App\Events\TeamMemberCreated;
use App\Events\TeamMemberUpdated;
use App\Events\TeamMemberDeleted;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamMemberService
{
    protected $createAction;
    protected $updateAction;
    protected $deleteAction;
    protected $toggleActiveAction;
    protected $toggleFeaturedAction;

    public function __construct(
        CreateTeamMemberAction $createAction,
        UpdateTeamMemberAction $updateAction,
        DeleteTeamMemberAction $deleteAction,
        ToggleTeamMemberActiveAction $toggleActiveAction,
        ToggleTeamMemberFeaturedAction $toggleFeaturedAction
    ) {
        $this->createAction = $createAction;
        $this->updateAction = $updateAction;
        $this->deleteAction = $deleteAction;
        $this->toggleActiveAction = $toggleActiveAction;
        $this->toggleFeaturedAction = $toggleFeaturedAction;
    }

    public function getAll(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = TeamMember::with('category');
        
        if (isset($filters['category_uuid'])) {
            $category = \App\Models\TeamCategory::where('uuid', $filters['category_uuid'])->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }
        
        if (isset($filters['is_featured'])) {
            $query->where('is_featured', $filters['is_featured']);
        }
        
        return $query->orderBy('order')->paginate($perPage);
    }

    public function getFeatured()
    {
        return TeamMember::with('category')
            ->featured()
            ->active()
            ->orderBy('order')
            ->get();
    }

    public function getByCategory(string $categoryUuid)
    {
        $category = \App\Models\TeamCategory::where('uuid', $categoryUuid)->firstOrFail();
        
        return TeamMember::with('category')
            ->where('category_id', $category->id)
            ->active()
            ->orderBy('order')
            ->get();
    }

    public function findByUuid(string $uuid): ?TeamMember
    {
        return TeamMember::where('uuid', $uuid)->with('category')->firstOrFail();
    }

    public function create(array $data): TeamMember
    {
        $member = $this->createAction->execute($data);
        event(new TeamMemberCreated($member));
        
        return $member;
    }

    public function update(string $uuid, array $data): TeamMember
    {
        $member = $this->findByUuid($uuid);
        $updatedMember = $this->updateAction->execute($member, $data);
        event(new TeamMemberUpdated($updatedMember));
        
        return $updatedMember;
    }

    public function delete(string $uuid): bool
    {
        $member = $this->findByUuid($uuid);
        $result = $this->deleteAction->execute($member);
        event(new TeamMemberDeleted($member));
        
        return $result;
    }

    public function toggleActive(string $uuid): TeamMember
    {
        $member = $this->findByUuid($uuid);
        return $this->toggleActiveAction->execute($member);
    }

    public function toggleFeatured(string $uuid): TeamMember
    {
        $member = $this->findByUuid($uuid);
        return $this->toggleFeaturedAction->execute($member);
    }
}