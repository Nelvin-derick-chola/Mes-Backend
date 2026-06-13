<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamCategory\StoreTeamCategoryRequest;
use App\Http\Requests\TeamCategory\UpdateTeamCategoryRequest;
use App\Http\Resources\TeamCategoryResource;
use App\Services\TeamCategoryService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class TeamCategoryController extends Controller
{
    use ApiResponseTrait;

    protected $teamCategoryService;

    public function __construct(TeamCategoryService $teamCategoryService)
    {
        $this->teamCategoryService = $teamCategoryService;
    }

    // ==================== PUBLIC METHODS ====================
    
    public function all(Request $request)
    {
        try {
            $filters = $request->only(['is_active', 'show_on_homepage']);
            $categories = $this->teamCategoryService->getAll($filters, $request->get('per_page', 20));
            
            return $this->successResponse(TeamCategoryResource::collection($categories), 'Team categories retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get team categories', 500);
        }
    }

    public function homepage()
    {
        try {
            $categories = $this->teamCategoryService->getHomepage();
            return $this->successResponse(TeamCategoryResource::collection($categories), 'Homepage team categories retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get homepage team categories', 500);
        }
    }

    public function show($team_category)
    {
        try {
            $category = $this->teamCategoryService->findByUuid($team_category);
            return $this->successResponse(new TeamCategoryResource($category), 'Team category retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Team category not found', 404);
        }
    }

    // ==================== ADMIN METHODS ====================
    
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['is_active']);
            $categories = $this->teamCategoryService->getAll($filters, $request->get('per_page', 20));
            
            return $this->successResponse(TeamCategoryResource::collection($categories), 'Team categories retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get team categories', 500);
        }
    }

    public function store(StoreTeamCategoryRequest $request)
    {
        try {
            $category = $this->teamCategoryService->create($request->validated());
            return $this->successResponse(new TeamCategoryResource($category), 'Team category created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create team category: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateTeamCategoryRequest $request, $team_category)
    {
        try {
            $category = $this->teamCategoryService->update($team_category, $request->validated());
            return $this->successResponse(new TeamCategoryResource($category), 'Team category updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update team category', 500);
        }
    }

    public function destroy($team_category)
    {
        try {
            $this->teamCategoryService->delete($team_category);
            return $this->successResponse(null, 'Team category deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete team category', 500);
        }
    }

    public function toggleActive($team_category)
    {
        try {
            $category = $this->teamCategoryService->toggleActive($team_category);
            return $this->successResponse(new TeamCategoryResource($category), 'Team category status updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update team category status', 500);
        }
    }

    public function toggleHomepage($team_category)
    {
        try {
            $category = $this->teamCategoryService->toggleHomepage($team_category);
            return $this->successResponse(new TeamCategoryResource($category), 'Team category homepage status updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update team category homepage status', 500);
        }
    }
}