<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageRevision;
use App\Services\PageRevisionService;
use App\Http\Resources\PageRevisionResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class PageRevisionController extends Controller
{
    use ApiResponseTrait;
    
    public function __construct(
        private PageRevisionService $revisionService
    ) {}
    
    public function index(Page $page): JsonResponse
    {
        $revisions = $page->revisions()->with('creator')->orderBy('version', 'desc')->paginate(20);
        return $this->success(
            PageRevisionResource::collection($revisions),
            'Page revisions retrieved successfully'
        );
    }
    
    public function show(Page $page, PageRevision $revision): JsonResponse
    {
        if ($revision->page_id !== $page->id) {
            return $this->error('Revision not found for this page', [], 404);
        }
        
        return $this->success(
            new PageRevisionResource($revision),
            'Revision retrieved successfully'
        );
    }
    
    public function restore(Page $page, PageRevision $revision): JsonResponse
    {
        if ($revision->page_id !== $page->id) {
            return $this->error('Revision not found for this page', [], 404);
        }
        
        $restoredPage = $this->revisionService->restore($page, $revision);
        
        return $this->success(
            new PageResource($restoredPage),
            'Page restored from revision successfully'
        );
    }
    
    public function diff(Page $page, PageRevision $revision1, PageRevision $revision2): JsonResponse
    {
        $diff = $this->revisionService->compare($revision1, $revision2);
        return $this->success($diff, 'Revision comparison retrieved successfully');
    }
}