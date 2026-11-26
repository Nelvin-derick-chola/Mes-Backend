<?php

namespace App\Services;

use App\Models\TeamCategory;
use App\Actions\TeamCategory\CreateTeamCategoryAction;
use App\Actions\TeamCategory\UpdateTeamCategoryAction;
use App\Actions\TeamCategory\DeleteTeamCategoryAction;
use App\Actions\TeamCategory\ToggleTeamCategoryActiveAction;
use App\Actions\TeamCategory\ToggleTeamCategoryHomepageAction;
use App\Events\TeamCategoryCreated;
use App\Events\TeamCategoryUpdated;
use App\Events\TeamCategoryDeleted;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TeamCategoryService
{
    public function __construct(
        private CreateTeamCategoryAction $createAction,
        private UpdateTeamCategoryAction $updateAction,
        private DeleteTeamCategoryAction $deleteAction,
        private ToggleTeamCategoryActiveAction $toggleActiveAction,
        private ToggleTeamCategoryHomepageAction $toggleHomepageAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get paginated categories with optional filters.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAll(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'team_categories_' . md5(json_encode($filters) . $perPage);

        return Cache::remember($cacheKey, 3600, function () use ($filters, $perPage) {
            $query = TeamCategory::withCount('teamMembers');

            if (isset($filters['is_active'])) {
                $query->where('is_active', (bool) $filters['is_active']);
            }
            if (isset($filters['show_on_homepage'])) {
                $query->where('show_on_homepage', (bool) $filters['show_on_homepage']);
            }

            return $query->orderBy('order')->paginate($perPage);
        });
    }

    /**
     * Get all categories (no pagination).
     *
     * @return Collection
     */
    public function getAllList(): Collection
    {
        return Cache::remember('team_categories_list', 3600, function () {
            return TeamCategory::orderBy('order')->get();
        });
    }

    /**
     * Get categories for homepage (active, with active team members).
     *
     * @return Collection
     */
    public function getHomepage(): Collection
    {
        return Cache::remember('team_categories_homepage', 3600, function () {
            return TeamCategory::where('show_on_homepage', true)
                ->where('is_active', true)
                ->with(['teamMembers' => function ($query) {
                    $query->where('is_active', true)->orderBy('order');
                }])
                ->orderBy('order')
                ->get();
        });
    }

    /**
     * Find a category by ID.
     *
     * @param int $id
     * @return TeamCategory
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function findById(int $id): TeamCategory
    {
        return TeamCategory::with('teamMembers')->findOrFail($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions)
    // ──────────────────────────────────────────────────────────────

    /**
     * Create a new team category.
     *
     * @param array<string, mixed> $data
     * @return TeamCategory
     */
    public function create(array $data): TeamCategory
    {
        $category = DB::transaction(function () use ($data) {
            $category = $this->createAction->execute($data);
            $this->clearCache();
            return $category;
        });

        event(new TeamCategoryCreated($category));

        Log::info('Team category created', [
            'category_id' => $category->id,
            'name' => $category->name,
            'user_id' => auth()->id(),
        ]);

        return $category;
    }

    /**
     * Update an existing team category.
     *
     * @param TeamCategory $category
     * @param array<string, mixed> $data
     * @return TeamCategory
     */
    public function update(TeamCategory $category, array $data): TeamCategory
    {
        $updatedCategory = DB::transaction(function () use ($category, $data) {
            $updated = $this->updateAction->execute($category, $data);
            $this->clearCache();
            return $updated;
        });

        event(new TeamCategoryUpdated($updatedCategory));

        Log::info('Team category updated', [
            'category_id' => $updatedCategory->id,
            'name' => $updatedCategory->name,
            'user_id' => auth()->id(),
        ]);

        return $updatedCategory;
    }

    /**
     * Delete a team category (soft delete).
     *
     * @param TeamCategory $category
     * @return bool
     */
    public function delete(TeamCategory $category): bool
    {
        $result = DB::transaction(function () use ($category) {
            $result = $this->deleteAction->execute($category);
            $this->clearCache();
            return $result;
        });

        if ($result) {
            event(new TeamCategoryDeleted($category));

            Log::info('Team category deleted', [
                'category_id' => $category->id,
                'name' => $category->name,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    /**
     * Toggle active status.
     *
     * @param TeamCategory $category
     * @return TeamCategory
     */
    public function toggleActive(TeamCategory $category): TeamCategory
    {
        $updatedCategory = DB::transaction(function () use ($category) {
            $updated = $this->toggleActiveAction->execute($category);
            $this->clearCache();
            return $updated;
        });

        Log::info('Team category active status toggled', [
            'category_id' => $updatedCategory->id,
            'is_active' => $updatedCategory->is_active,
            'user_id' => auth()->id(),
        ]);

        return $updatedCategory;
    }

    /**
     * Toggle homepage display status.
     *
     * @param TeamCategory $category
     * @return TeamCategory
     */
    public function toggleHomepage(TeamCategory $category): TeamCategory
    {
        $updatedCategory = DB::transaction(function () use ($category) {
            $updated = $this->toggleHomepageAction->execute($category);
            $this->clearCache();
            return $updated;
        });

        Log::info('Team category homepage status toggled', [
            'category_id' => $updatedCategory->id,
            'show_on_homepage' => $updatedCategory->show_on_homepage,
            'user_id' => auth()->id(),
        ]);

        return $updatedCategory;
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Clear all team category-related caches.
     *
     * @return void
     */
    private function clearCache(): void
    {
        Cache::forget('team_categories_list');
        Cache::forget('team_categories_homepage');

        // For dynamic cache keys (with filters), we can't forget them directly.
        // Using Cache::flush() is a blunt approach; ideally use Redis tags.
        if (config('cache.default') === 'redis') {
            Cache::tags(['team_categories'])->flush();
        } else {
            Cache::flush();
        }
    }
}