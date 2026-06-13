<?php

namespace App\Services;

use App\Actions\TeamCategory\CreateTeamCategoryAction;
use App\Actions\TeamCategory\UpdateTeamCategoryAction;
use App\Actions\TeamCategory\DeleteTeamCategoryAction;
use App\Actions\TeamCategory\ToggleTeamCategoryActiveAction;
use App\Models\TeamCategory;
use App\Events\TeamCategoryCreated;
use App\Events\TeamCategoryUpdated;
use App\Events\TeamCategoryDeleted;
use Illuminate\Pagination\LengthAwarePaginator;

class TeamCategoryService
{
    protected $createAction;
    protected $updateAction;
    protected $deleteAction;
    protected $toggleActiveAction;

    public function __construct(
        CreateTeamCategoryAction $createAction,
        UpdateTeamCategoryAction $updateAction,
        DeleteTeamCategoryAction $deleteAction,
        ToggleTeamCategoryActiveAction $toggleActiveAction
    ) {
        $this->createAction = $createAction;
        $this->updateAction = $updateAction;
        $this->deleteAction = $deleteAction;
        $this->toggleActiveAction = $toggleActiveAction;
    }

    public function getAll(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = TeamCategory::withCount('teamMembers');
        
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }
        
        return $query->orderBy('order')->paginate($perPage);
    }

    public function getAllList()
    {
        return TeamCategory::orderBy('order')->get();
    }

    public function findById(int $id): ?TeamCategory
    {
        return TeamCategory::with('teamMembers')->findOrFail($id);
    }

    public function create(array $data): TeamCategory
    {
        $category = $this->createAction->execute($data);
        event(new TeamCategoryCreated($category));
        
        return $category;
    }

    public function update(int $id, array $data): TeamCategory
    {
        $category = $this->findById($id);
        $updatedCategory = $this->updateAction->execute($category, $data);
        event(new TeamCategoryUpdated($updatedCategory));
        
        return $updatedCategory;
    }

    public function delete(int $id): bool
    {
        $category = $this->findById($id);
        $result = $this->deleteAction->execute($category);
        event(new TeamCategoryDeleted($category));
        
        return $result;
    }

    public function toggleActive(int $id): TeamCategory
    {
        $category = $this->findById($id);
        return $this->toggleActiveAction->execute($category);
    }
}