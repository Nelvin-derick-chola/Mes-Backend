<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageTemplate\StorePageTemplateRequest;
use App\Http\Requests\PageTemplate\UpdatePageTemplateRequest;
use App\Http\Resources\PageTemplateResource;
use App\Services\PageTemplateService;
use App\Models\PageTemplate;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageTemplateController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private PageTemplateService $pageTemplateService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    public function index(): JsonResponse
    {
        $templates = $this->pageTemplateService->getActive();

        return $this->success(
            PageTemplateResource::collection($templates),
            'Page templates retrieved successfully'
        );
    }

    public function show(PageTemplate $pageTemplate): JsonResponse
    {
        return $this->success(
            new PageTemplateResource($pageTemplate),
            'Page template retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    public function adminIndex(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PageTemplate::class);

        $perPage = min($request->get('per_page', 20), 100);
        $templates = $this->pageTemplateService->getPaginated($perPage);

        return $this->success(
            PageTemplateResource::collection($templates),
            'Page templates retrieved successfully'
        );
    }

    public function store(StorePageTemplateRequest $request): JsonResponse
    {
        $this->authorize('create', PageTemplate::class);

        $template = $this->pageTemplateService->create($request->validated());

        return $this->success(
            new PageTemplateResource($template),
            'Page template created successfully',
            201
        );
    }

    public function update(UpdatePageTemplateRequest $request, PageTemplate $pageTemplate): JsonResponse
    {
        $this->authorize('update', $pageTemplate);

        $updatedTemplate = $this->pageTemplateService->update($pageTemplate, $request->validated());

        return $this->success(
            new PageTemplateResource($updatedTemplate),
            'Page template updated successfully'
        );
    }

    public function destroy(PageTemplate $pageTemplate): JsonResponse
    {
        $this->authorize('delete', $pageTemplate);

        $this->pageTemplateService->delete($pageTemplate);

        return $this->success(null, 'Page template deleted successfully');
    }

    public function toggleActive(PageTemplate $pageTemplate): JsonResponse
    {
        $this->authorize('update', $pageTemplate);

        $updatedTemplate = $this->pageTemplateService->toggleActive($pageTemplate);

        return $this->success(
            new PageTemplateResource($updatedTemplate),
            $updatedTemplate->is_active ? 'Page template activated' : 'Page template deactivated'
        );
    }
}