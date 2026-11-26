<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\StorePageRequest;
use App\Http\Requests\Page\UpdatePageRequest;
use App\Http\Requests\Page\PublishPageRequest;
use App\Http\Resources\PageResource;
use App\Http\Resources\PageCollection;
use App\Models\Page;
use App\Services\PageService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private PageService $pageService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get a page by slug (public endpoint).
     */
    public function showBySlug(string $slug): JsonResponse
    {
        // 🔥 Find by slug (no authorization needed – public)
        $page = Page::where('slug', $slug)->first();

        if (!$page) {
            return $this->error('Page not found', [], 404);
        }

        // ✅ Only show published pages to public
        if (!$page->isPublished()) {
            return $this->error('Page not available', [], 404);
        }

        // ✅ Load active sections
        $page->load(['sections' => function ($query) {
            $query->where('is_active', true)->orderBy('order');
        }]);

        return $this->success(
            new PageResource($page),
            'Page retrieved successfully'
        );
    }

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all pages (admin endpoint).
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Page::class);

        $perPage = min($request->get('per_page', 20), 100);
        $pages = $this->pageService->getPaginated($perPage);

        return $this->success(
            new PageCollection($pages),
            'Pages retrieved successfully'
        );
    }

    /**
     * Get a single page by ID (admin endpoint).
     */
    public function show(Page $page): JsonResponse
    {
        $this->authorize('view', $page);

        // ✅ Load sections for admin (all, including inactive)
        $page->load(['sections' => function ($query) {
            $query->orderBy('order');
        }]);

        return $this->success(
            new PageResource($page),
            'Page retrieved successfully'
        );
    }

    /**
     * Create a new page.
     */
    public function store(StorePageRequest $request): JsonResponse
    {
        $this->authorize('create', Page::class);

        $page = $this->pageService->create($request->validated());

        return $this->success(
            new PageResource($page->load('sections')),
            'Page created successfully',
            201
        );
    }

    /**
     * Update an existing page.
     */
    public function update(UpdatePageRequest $request, Page $page): JsonResponse
    {
        $this->authorize('update', $page);

        $updatedPage = $this->pageService->update($page, $request->validated());

        return $this->success(
            new PageResource($updatedPage->load('sections')),
            'Page updated successfully'
        );
    }

    /**
     * Delete a page (soft delete).
     */
    public function destroy(Page $page): JsonResponse
    {
        $this->authorize('delete', $page);

        $this->pageService->delete($page);

        return $this->success(null, 'Page deleted successfully');
    }

    /**
     * Publish a page.
     */
    public function publish(PublishPageRequest $request, Page $page): JsonResponse
    {
        $this->authorize('update', $page);

        $publishedPage = $this->pageService->publish($page, $request->validated());

        return $this->success(
            new PageResource($publishedPage->load('sections')),
            'Page published successfully'
        );
    }
}