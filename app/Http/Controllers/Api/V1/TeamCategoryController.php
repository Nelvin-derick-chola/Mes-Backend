<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamCategory\StoreTeamCategoryRequest;
use App\Http\Requests\TeamCategory\UpdateTeamCategoryRequest;
use App\Http\Resources\TeamCategoryResource;
use App\Services\TeamCategoryService;
use App\Models\TeamCategory;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamCategoryController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private TeamCategoryService $teamCategoryService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all active team categories (public).
     */
    public function all(Request $request): JsonResponse
    {
        // Public only sees ACTIVE categories
        $filters = $request->only(['show_on_homepage']);
        $filters['is_active'] = true; // Force active filter

        $perPage = min($request->get('per_page', 20), 100);
        $categories = $this->teamCategoryService->getAll($filters, $perPage);

        return $this->success(
            TeamCategoryResource::collection($categories),
         //   'Team categories retrieved successfully'
        );
    }

    /**
     * Get categories for homepage (public).
     */
    public function homepage(): JsonResponse
    {
        $categories = $this->teamCategoryService->getHomepage();

        return $this->success(
            TeamCategoryResource::collection($categories),
            'Homepage team categories retrieved successfully'
        );
    }

    /**
     * Get a single team category (public).
     */
    public function show(TeamCategory $teamCategory): JsonResponse
    {
        // Only show active categories to the public
        if (!$teamCategory->is_active) {
            return $this->error('Team category not available', [], 404);
        }

        return $this->success(
            new TeamCategoryResource($teamCategory),
            'Team category retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all team categories (admin endpoint).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TeamCategory::class);

        $filters = $request->only(['is_active']);
        $perPage = min($request->get('per_page', 20), 100);
        $categories = $this->teamCategoryService->getAll($filters, $perPage);

        return $this->success(
            TeamCategoryResource::collection($categories),
            'Team categories retrieved successfully'
        );
    }

    /**
     * Create a new team category.
     */
    public function store(StoreTeamCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', TeamCategory::class);

        $category = $this->teamCategoryService->create($request->validated());

        return $this->success(
            new TeamCategoryResource($category),
            'Team category created successfully',
            201
        );
    }

    /**
     * Update an existing team category.
     */
    public function update(UpdateTeamCategoryRequest $request, TeamCategory $teamCategory): JsonResponse
    {
        $this->authorize('update', $teamCategory);

        $category = $this->teamCategoryService->update($teamCategory, $request->validated());

        return $this->success(
            new TeamCategoryResource($category),
            'Team category updated successfully'
        );
    }

    /**
     * Delete a team category (soft delete).
     */
    public function destroy(TeamCategory $teamCategory): JsonResponse
    {
        $this->authorize('delete', $teamCategory);

        $this->teamCategoryService->delete($teamCategory);

        return $this->success(null, 'Team category deleted successfully');
    }

    /**
     * Toggle active status.
     */
    public function toggleActive(TeamCategory $teamCategory): JsonResponse
    {
        $this->authorize('update', $teamCategory);

        $category = $this->teamCategoryService->toggleActive($teamCategory);

        return $this->success(
            new TeamCategoryResource($category),
            $category->is_active ? 'Team category activated' : 'Team category deactivated'
        );
    }

    /**
     * Toggle homepage display status.
     */
    public function toggleHomepage(TeamCategory $teamCategory): JsonResponse
    {
        $this->authorize('update', $teamCategory);

        $category = $this->teamCategoryService->toggleHomepage($teamCategory);

        return $this->success(
            new TeamCategoryResource($category),
            $category->show_on_homepage ? 'Added to homepage' : 'Removed from homepage'
        );
    }
}