<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRevision\DiffPageRevisionRequest;
use App\Http\Resources\PageRevisionResource;
use App\Http\Resources\PageResource;
use App\Models\Page;
use App\Models\PageRevision;
use App\Services\PageRevisionService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageRevisionController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private PageRevisionService $revisionService
    ) {}

    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all revisions for a specific page.
     *
     * @param Request $request
     * @param Page $page
     * @return JsonResponse
     */
    public function index(Request $request, Page $page): JsonResponse
    {
        $this->authorize('viewAny', PageRevision::class);

        $perPage = min($request->get('per_page', 20), 100);
        $revisions = $this->revisionService->getRevisionsForPage($page, $perPage);

        return $this->success(
            PageRevisionResource::collection($revisions),
            'Page revisions retrieved successfully'
        );
    }

    /**
     * Get a specific revision for a page.
     *
     * @param Page $page
     * @param PageRevision $revision
     * @return JsonResponse
     */
    public function show(Page $page, PageRevision $revision): JsonResponse
    {
        // 🔥 Ensure revision belongs to the page
        if ($revision->page_id !== $page->id) {
            return $this->error('Revision not found for this page', [], 404);
        }

        $this->authorize('view', $revision);

        return $this->success(
            new PageRevisionResource($revision->load('creator')),
            'Revision retrieved successfully'
        );
    }

    /**
     * Restore a page to a specific revision.
     *
     * @param Page $page
     * @param PageRevision $revision
     * @return JsonResponse
     */
    public function restore(Page $page, PageRevision $revision): JsonResponse
    {
        // 🔥 Ensure revision belongs to the page
        if ($revision->page_id !== $page->id) {
            return $this->error('Revision not found for this page', [], 404);
        }

        $this->authorize('update', $page);

        $restoredPage = $this->revisionService->restore($page, $revision);

        return $this->success(
            new PageResource($restoredPage->load('sections')),
            'Page restored from revision successfully'
        );
    }

    /**
     * Compare two revisions of a page.
     *
     * @param Page $page
     * @param PageRevision $revision1
     * @param PageRevision $revision2
     * @return JsonResponse
     */
    public function diff(Page $page, PageRevision $revision1, PageRevision $revision2): JsonResponse
    {
        // 🔥 Ensure revisions belong to the page
        if ($revision1->page_id !== $page->id || $revision2->page_id !== $page->id) {
            return $this->error('One or more revisions do not belong to this page', [], 404);
        }

        $this->authorize('viewAny', PageRevision::class);

        $diff = $this->revisionService->compare($revision1, $revision2);

        return $this->success($diff, 'Revision comparison retrieved successfully');
    }
}