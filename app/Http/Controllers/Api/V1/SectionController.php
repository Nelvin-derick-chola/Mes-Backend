<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Section\StoreSectionRequest;
use App\Http\Requests\Section\UpdateSectionRequest;
use App\Http\Requests\Section\ReorderSectionsRequest;
use App\Http\Resources\SectionResource;
use App\Services\SectionService;
use App\Models\Page;
use App\Models\Section;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private SectionService $sectionService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS
    // ──────────────────────────────────────────────────────────────

    //Get sections for a specific page.
    public function getByPage(Page $page): JsonResponse
    {
        // Public access (no auth) – only active sections?
        // If you want to show only active sections to public, modify the query
        $sections = $page->sections()->with(['sectionType', 'items'])->get();

        return $this->success(
            SectionResource::collection($sections),
            'Sections retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS
    // ──────────────────────────────────────────────────────────────

    //Get all sections (admin endpoint).
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Section::class);

        $perPage = min($request->get('per_page', 20), 100);
        $sections = $this->sectionService->getPaginated($perPage);

        return $this->success(
            SectionResource::collection($sections),
            'Sections retrieved successfully'
        );
    }

    //Get a single section by ID.
    public function show(Section $section): JsonResponse
    {
        $this->authorize('view', $section);

        return $this->success(
            new SectionResource($section->load(['sectionType', 'items'])),
            'Section retrieved successfully'
        );
    }

    //Create a new section.
    public function store(StoreSectionRequest $request): JsonResponse
    {
        $this->authorize('create', Section::class);

        $section = $this->sectionService->create($request->validated());

        return $this->success(
            new SectionResource($section->load(['sectionType', 'items'])),
            'Section created successfully',
            201
        );
    }

    //Create a new section for a specific page.
    public function storeForPage(StoreSectionRequest $request, Page $page): JsonResponse
    {
        $this->authorize('create', Section::class);

        $data = $request->validated();
        $data['page_id'] = $page->id;

        $section = $this->sectionService->create($data);

        return $this->success(
            new SectionResource($section->load(['sectionType', 'items'])),
            'Section created successfully',
            201
        );
    }

    //Update an existing section.
    public function update(UpdateSectionRequest $request, Section $section): JsonResponse
    {
        $this->authorize('update', $section);

        $updatedSection = $this->sectionService->update($section, $request->validated());

        return $this->success(
            new SectionResource($updatedSection->load(['sectionType', 'items'])),
            'Section updated successfully'
        );
    }

    //Delete a section (soft delete).
    public function destroy(Section $section): JsonResponse
    {
        $this->authorize('delete', $section);

        $this->sectionService->delete($section);

        return $this->success(null, 'Section deleted successfully');
    }

    //Update the content of a section.
    public function updateContent(Request $request, Section $section): JsonResponse
    {
        $this->authorize('update', $section);

        $content = $request->input('content');

        // Normalize content structure
        if (is_array($content) && isset($content['content'])) {
            $content = $content['content'];
        }

        if (!is_array($content)) {
            $content = [];
        }

        $updatedSection = $this->sectionService->updateContent($section, $content);

        return $this->success(
            new SectionResource($updatedSection->load(['sectionType', 'items'])),
            'Section content updated successfully'
        );
    }

    //Toggle the active status of a section.
    public function toggleActive(Section $section): JsonResponse
    {
        $this->authorize('update', $section);

        $updatedSection = $this->sectionService->toggleActive($section);

        return $this->success(
            new SectionResource($updatedSection->load(['sectionType', 'items'])),
            $updatedSection->is_active ? 'Section activated' : 'Section deactivated'
        );
    }

    //Reorder sections for a page.
    public function reorder(ReorderSectionsRequest $request, Page $page): JsonResponse
    {
        $this->authorize('update', $page);

        $this->sectionService->reorder($page, $request->validated()['sections']);

        return $this->success(null, 'Section order updated successfully');
    }

    //Duplicate a section.
    public function duplicate(Section $section): JsonResponse
    {
        $this->authorize('create', Section::class);

        $newSection = $this->sectionService->duplicate($section);

        return $this->success(
            new SectionResource($newSection->load(['sectionType', 'items'])),
            'Section duplicated successfully',
            201
        );
    }
}