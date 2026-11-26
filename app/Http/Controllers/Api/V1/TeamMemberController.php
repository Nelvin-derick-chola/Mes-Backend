<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeamMember\StoreTeamMemberRequest;
use App\Http\Requests\TeamMember\UpdateTeamMemberRequest;
use App\Http\Resources\TeamMemberResource;
use App\Services\TeamMemberService;
use App\Models\TeamMember;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private TeamMemberService $teamMemberService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    //
    public function all(Request $request): JsonResponse
    {
        //Public only sees ACTIVE members
        $filters = $request->only(['category_id', 'is_featured']);
        $filters['is_active'] = true;

        $perPage = min($request->get('per_page', 20), 100);
        $members = $this->teamMemberService->getAll($filters, $perPage);

        return $this->success(
            TeamMemberResource::collection($members),
            'Team members retrieved successfully'
        );
    }

    //Get featured team members (public).
    public function featured(): JsonResponse
    {
        $members = $this->teamMemberService->getFeatured();

        return $this->success(
            TeamMemberResource::collection($members),
            'Featured team members retrieved successfully'
        );
    }

    //Get team members by category ID (public).
    public function byCategory(int $categoryId): JsonResponse
    {
        $members = $this->teamMemberService->getByCategory($categoryId);

        return $this->success(
            TeamMemberResource::collection($members),
            'Team members by category retrieved successfully'
        );
    }

    //Get a single team member (public).
    public function show(TeamMember $teamMember): JsonResponse
    {
        //Only show active members to the public
        if (!$teamMember->is_active) {
            return $this->error('Team member not available', [], 404);
        }

        return $this->success(
            new TeamMemberResource($teamMember->load('category')),
            'Team member retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    //Get all team members (admin).
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TeamMember::class);

        $filters = $request->only(['category_id', 'is_active', 'is_featured']);
        $perPage = min($request->get('per_page', 20), 100);
        $members = $this->teamMemberService->getAll($filters, $perPage);

        return $this->success(
            TeamMemberResource::collection($members),
            'Team members retrieved successfully'
        );
    }

    //Create a new team member.
    public function store(StoreTeamMemberRequest $request): JsonResponse
    {
        $this->authorize('create', TeamMember::class);

        $member = $this->teamMemberService->create($request->validated());

        return $this->success(
            new TeamMemberResource($member->load('category')),
            'Team member created successfully',
            201
        );
    }

    //Update an existing team member.
    public function update(UpdateTeamMemberRequest $request, TeamMember $teamMember): JsonResponse
    {
        $this->authorize('update', $teamMember);

        $member = $this->teamMemberService->update($teamMember, $request->validated());

        return $this->success(
            new TeamMemberResource($member->load('category')),
            'Team member updated successfully'
        );
    }

    //Delete a team member (soft delete).
    public function destroy(TeamMember $teamMember): JsonResponse
    {
        $this->authorize('delete', $teamMember);

        $this->teamMemberService->delete($teamMember);

        return $this->success(null, 'Team member deleted successfully');
    }

    //Toggle active status.
    public function toggleActive(TeamMember $teamMember): JsonResponse
    {
        $this->authorize('update', $teamMember);

        $member = $this->teamMemberService->toggleActive($teamMember);

        return $this->success(
            new TeamMemberResource($member),
            $member->is_active ? 'Team member activated' : 'Team member deactivated'
        );
    }

    //Toggle featured status.
    public function toggleFeatured(TeamMember $teamMember): JsonResponse
    {
        $this->authorize('update', $teamMember);

        $member = $this->teamMemberService->toggleFeatured($teamMember);

        return $this->success(
            new TeamMemberResource($member),
            $member->is_featured ? 'Team member featured' : 'Team member unfeatured'
        );
    }
}