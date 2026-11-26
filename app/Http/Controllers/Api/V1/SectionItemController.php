<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionItem\StoreSectionItemRequest;
use App\Http\Requests\SectionItem\UpdateSectionItemRequest;
use App\Http\Requests\SectionItem\ReorderSectionItemsRequest;
use App\Http\Resources\SectionItemResource;
use App\Services\SectionItemService;
use App\Models\Section;
use App\Models\SectionItem;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionItemController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private SectionItemService $sectionItemService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get items for a specific section (public).
     * GET /api/v1/sections/{section}/items
     */
    public function index(Section $section): JsonResponse
    {
        // 🔥 Public access – only active items
        $items = $section->items()
            ->where('settings->is_active', true)
            ->orderBy('order')
            ->get();

        return $this->success(
            SectionItemResource::collection($items),
            'Section items retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all items for a specific section (admin).
     * GET /api/v1/admin/sections/{section}/items
     */
    public function adminIndex(Section $section): JsonResponse
    {
        $this->authorize('viewAny', SectionItem::class);

        $items = $section->items()
            ->orderBy('order')
            ->get();

        return $this->success(
            SectionItemResource::collection($items),
            'Section items retrieved successfully'
        );
    }

    /**
     * Store a new item for a specific section.
     * POST /api/v1/admin/sections/{section}/items
     */
    public function store(StoreSectionItemRequest $request, Section $section): JsonResponse
    {
        $this->authorize('create', SectionItem::class);

        $item = $this->sectionItemService->createForSection($section, $request->validated());

        return $this->success(
            new SectionItemResource($item),
            'Section item created successfully',
            201
        );
    }

    /**
     * Get a single section item (admin).
     * GET /api/v1/admin/items/{item}
     */
    public function show(SectionItem $sectionItem): JsonResponse
    {
        $this->authorize('view', $sectionItem);

        return $this->success(
            new SectionItemResource($sectionItem),
            'Section item retrieved successfully'
        );
    }

    /**
     * Update a section item.
     * PUT /api/v1/admin/items/{item}
     */
    public function update(UpdateSectionItemRequest $request, SectionItem $sectionItem): JsonResponse
    {
        $this->authorize('update', $sectionItem);

        $item = $this->sectionItemService->update($sectionItem, $request->validated());

        return $this->success(
            new SectionItemResource($item),
            'Section item updated successfully'
        );
    }

    /**
     * Delete a section item.
     * DELETE /api/v1/admin/items/{item}
     */
    public function destroy(SectionItem $sectionItem): JsonResponse
    {
        $this->authorize('delete', $sectionItem);

        $this->sectionItemService->delete($sectionItem);

        return $this->success(null, 'Section item deleted successfully');
    }

    /**
     * Toggle section item active status.
     * PATCH /api/v1/admin/items/{item}/toggle
     */
    public function toggleActive(SectionItem $sectionItem): JsonResponse
    {
        $this->authorize('update', $sectionItem);

        $item = $this->sectionItemService->toggleActive($sectionItem);

        return $this->success(
            new SectionItemResource($item),
            $item->is_active ? 'Item activated' : 'Item deactivated'
        );
    }

    /**
     * Duplicate a section item.
     * POST /api/v1/admin/items/{item}/duplicate
     */
    public function duplicate(SectionItem $sectionItem): JsonResponse
    {
        $this->authorize('create', SectionItem::class);

        $newItem = $this->sectionItemService->duplicate($sectionItem);

        return $this->success(
            new SectionItemResource($newItem),
            'Section item duplicated successfully',
            201
        );
    }

    /**
     * Reorder section items.
     * POST /api/v1/admin/section-items/reorder
     */
   public function reorder(ReorderSectionItemsRequest $request): JsonResponse
{
    $this->authorize('reorder', SectionItem::class);

    $this->sectionItemService->reorder($request->validated()['items']);

    return $this->success(null, 'Section items reordered successfully');
}
}