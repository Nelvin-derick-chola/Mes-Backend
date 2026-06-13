<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\StorePageRequest;
use App\Http\Requests\Page\UpdatePageRequest;
use App\Http\Resources\PageCollection;
use App\Http\Resources\PageResource;
use App\Services\PageService;
use App\Models\Page;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    use ApiResponseTrait;
    
    public function __construct(
        private PageService $pageService
    ) {}
    
    public function index(): JsonResponse
    {
        $pages = $this->pageService->getPaginated();
        return $this->success(
            new PageCollection($pages),
            'Pages retrieved successfully'
        );
    }
    
    public function store(StorePageRequest $request): JsonResponse
    {
        $page = $this->pageService->create($request->validated());
        return $this->success(
            new PageResource($page->load('sections')),
            'Page created successfully',
            201
        );
    }
    
    public function show(Page $page): JsonResponse
    {
        return $this->success(
            new PageResource($page->load(['sections' => function($query) {
                $query->where('is_active', true)->orderBy('order');
            }, 'sections.type', 'sections.items'])),
            'Page retrieved successfully'
        );
    }
    
    public function showBySlug(string $slug): JsonResponse
    {
        $page = $this->pageService->getBySlug($slug);
        
        if (!$page) {
            return $this->error('Page not found', [], 404);
        }
        
        return $this->success(
            new PageResource($page),
            'Page retrieved successfully'
        );
    }
    
    public function update(UpdatePageRequest $request, Page $page): JsonResponse
    {
        $page = $this->pageService->update($page, $request->validated());
        return $this->success(
            new PageResource($page->load('sections')),
            'Page updated successfully'
        );
    }
    
    public function destroy(Page $page): JsonResponse
    {
        $this->pageService->delete($page);
        return $this->success(null, 'Page deleted successfully');
    }
    
    public function publish(Page $page, PublishPageRequest $request): JsonResponse
    {
        $page = $this->pageService->publish($page, $request->validated());
        return $this->success(
            new PageResource($page),
            'Page published successfully'
        );
    }
}