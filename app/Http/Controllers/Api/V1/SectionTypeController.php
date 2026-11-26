<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionType\StoreSectionTypeRequest;
use App\Http\Requests\SectionType\UpdateSectionTypeRequest;
use App\Http\Resources\SectionTypeResource;
use App\Services\SectionTypeService;
use App\Models\SectionType;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionTypeController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private SectionTypeService $sectionTypeService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all active section types (public endpoint).
     */
    public function index(): JsonResponse
    {
        $types = $this->sectionTypeService->getActive();

        return $this->success(
            SectionTypeResource::collection($types),
            'Section types retrieved successfully'
        );
    }

    /**
     * Get a single section type (public endpoint).
     */
    public function show(SectionType $sectionType): JsonResponse
    {
        return $this->success(
            new SectionTypeResource($sectionType),
            'Section type retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all section types (admin endpoint).
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $this->authorize('viewAny', SectionType::class);

        $perPage = min($request->get('per_page', 20), 100);
        $types = $this->sectionTypeService->getPaginated($perPage);

        return $this->success(
            SectionTypeResource::collection($types),
            'Section types retrieved successfully'
        );
    }

    /**
     * Create a new section type.
     */
    public function store(StoreSectionTypeRequest $request): JsonResponse
    {
        $this->authorize('create', SectionType::class);

        $type = $this->sectionTypeService->create($request->validated());

        return $this->success(
            new SectionTypeResource($type),
            'Section type created successfully',
            201
        );
    }

    /**
     * Update an existing section type.
     */
    public function update(UpdateSectionTypeRequest $request, SectionType $sectionType): JsonResponse
    {
        $this->authorize('update', $sectionType);

        $updatedType = $this->sectionTypeService->update($sectionType, $request->validated());

        return $this->success(
            new SectionTypeResource($updatedType),
            'Section type updated successfully'
        );
    }

    /**
     * Delete a section type (soft delete).
     */
    public function destroy(SectionType $sectionType): JsonResponse
    {
        $this->authorize('delete', $sectionType);

        $this->sectionTypeService->delete($sectionType);

        return $this->success(null, 'Section type deleted successfully');
    }

    /**
     * Toggle the active status of a section type.
     */
    public function toggleActive(SectionType $sectionType): JsonResponse
    {
        $this->authorize('update', $sectionType);

        $updatedType = $this->sectionTypeService->toggleActive($sectionType);

        return $this->success(
            new SectionTypeResource($updatedType),
            $updatedType->is_active ? 'Section type activated' : 'Section type deactivated'
        );
    }
}