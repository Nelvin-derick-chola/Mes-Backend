<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionItem\StoreSectionItemRequest;
use App\Http\Requests\SectionItem\UpdateSectionItemRequest;
use App\Http\Resources\SectionItemResource;
use App\Services\SectionItemService;
use App\Models\SectionItem;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class SectionItemController extends Controller
{
    use ApiResponseTrait;
    
    public function __construct(
        private SectionItemService $sectionItemService
    ) {}
    
    public function store(StoreSectionItemRequest $request): JsonResponse
    {
        $item = $this->sectionItemService->create($request->validated());
        return $this->success(
            new SectionItemResource($item),
            'Section item created successfully',
            201
        );
    }
    
    public function update(UpdateSectionItemRequest $request, SectionItem $sectionItem): JsonResponse
    {
        $item = $this->sectionItemService->update($sectionItem, $request->validated());
        return $this->success(
            new SectionItemResource($item),
            'Section item updated successfully'
        );
    }
    
    public function destroy(SectionItem $sectionItem): JsonResponse
    {
        $this->sectionItemService->delete($sectionItem);
        return $this->success(null, 'Section item deleted successfully');
    }
    
    public function updateOrder(Request $request): JsonResponse
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:section_items,id',
            'items.*.order' => 'required|integer|min:0',
        ]);
        
        $this->sectionItemService->reorder($request->items);
        
        return $this->success(null, 'Section items order updated successfully');
    }
}