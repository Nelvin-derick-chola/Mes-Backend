<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Section\StoreSectionRequest;
use App\Http\Requests\Section\UpdateSectionRequest;
use App\Http\Resources\SectionResource;
use App\Services\SectionService;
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
    
    public function store(StoreSectionRequest $request): JsonResponse
    {
        $section = $this->sectionService->create($request->validated());
        return $this->success(
            new SectionResource($section->load('type', 'items')),
            'Section created successfully',
            201
        );
    }
    
    public function show(Section $section): JsonResponse
    {
        return $this->success(
            new SectionResource($section->load('type', 'items')),
            'Section retrieved successfully'
        );
    }
    
    public function update(UpdateSectionRequest $request, Section $section): JsonResponse
    {
        $section = $this->sectionService->update($section, $request->validated());
        return $this->success(
            new SectionResource($section->load('type', 'items')),
            'Section updated successfully'
        );
    }
    
    public function destroy(Section $section): JsonResponse
    {
        $this->sectionService->delete($section);
        return $this->success(null, 'Section deleted successfully');
    }
    
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'sections' => 'required|array',
            'sections.*.id' => 'required|exists:sections,id',
            'sections.*.order' => 'required|integer|min:0',
        ]);
        
        $this->sectionService->reorder($request->sections);
        
        return $this->success(null, 'Section order updated successfully');
    }
    
    public function duplicate(Section $section): JsonResponse
    {
        $newSection = $this->sectionService->duplicate($section);
        return $this->success(
            new SectionResource($newSection->load('type', 'items')),
            'Section duplicated successfully',
            201
        );
    }
}