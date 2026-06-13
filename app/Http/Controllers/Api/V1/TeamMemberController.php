<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamMember\StoreTeamMemberRequest;
use App\Http\Requests\TeamMember\UpdateTeamMemberRequest;
use App\Http\Resources\TeamMemberResource;
use App\Services\TeamMemberService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    use ApiResponseTrait;

    protected $teamMemberService;

    public function __construct(TeamMemberService $teamMemberService)
    {
        $this->teamMemberService = $teamMemberService;
    }

    // ==================== PUBLIC METHODS ====================
    
    public function all(Request $request)
    {
        try {
            $filters = $request->only(['category_uuid', 'is_active', 'is_featured']);
            $members = $this->teamMemberService->getAll($filters, $request->get('per_page', 20));
            
            return $this->successResponse(TeamMemberResource::collection($members), 'Team members retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get team members', 500);
        }
    }

    public function featured()
    {
        try {
            $members = $this->teamMemberService->getFeatured();
            return $this->successResponse(TeamMemberResource::collection($members), 'Featured team members retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get featured team members', 500);
        }
    }

    public function byCategory($categoryUuid)
    {
        try {
            $members = $this->teamMemberService->getByCategory($categoryUuid);
            return $this->successResponse(TeamMemberResource::collection($members), 'Team members by category retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get team members by category', 500);
        }
    }

    public function show($team_member)
    {
        try {
            $member = $this->teamMemberService->findByUuid($team_member);
            return $this->successResponse(new TeamMemberResource($member), 'Team member retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Team member not found', 404);
        }
    }

    // ==================== ADMIN METHODS ====================
    
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['category_uuid', 'is_active', 'is_featured']);
            $members = $this->teamMemberService->getAll($filters, $request->get('per_page', 20));
            
            return $this->successResponse(TeamMemberResource::collection($members), 'Team members retrieved successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to get team members', 500);
        }
    }

    public function store(StoreTeamMemberRequest $request)
    {
        try {
            $member = $this->teamMemberService->create($request->validated());
            return $this->successResponse(new TeamMemberResource($member), 'Team member created successfully', 201);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to create team member: ' . $e->getMessage(), 500);
        }
    }

    public function update(UpdateTeamMemberRequest $request, $team_member)
    {
        try {
            $member = $this->teamMemberService->update($team_member, $request->validated());
            return $this->successResponse(new TeamMemberResource($member), 'Team member updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update team member', 500);
        }
    }

    public function destroy($team_member)
    {
        try {
            $this->teamMemberService->delete($team_member);
            return $this->successResponse(null, 'Team member deleted successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to delete team member', 500);
        }
    }

    public function toggleActive($team_member)
    {
        try {
            $member = $this->teamMemberService->toggleActive($team_member);
            return $this->successResponse(new TeamMemberResource($member), 'Team member status updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update team member status', 500);
        }
    }

    public function toggleFeatured($team_member)
    {
        try {
            $member = $this->teamMemberService->toggleFeatured($team_member);
            return $this->successResponse(new TeamMemberResource($member), 'Team member featured status updated successfully');
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to update team member featured status', 500);
        }
    }
}