<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageRevision;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageRevisionService
{
    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get paginated revisions for a specific page.
     *
     * @param Page $page
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getRevisionsForPage(Page $page, int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'page_revisions_page_' . $page->id . '_' . $perPage;

        return Cache::remember($cacheKey, 3600, function () use ($page, $perPage) {
            return $page->revisions()
                ->with('creator')
                ->orderBy('version', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Get a specific revision by ID.
     *
     * @param int $id
     * @return PageRevision|null
     */
    public function getById(int $id): ?PageRevision
    {
        return PageRevision::with('page', 'creator')->find($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions)
    // ──────────────────────────────────────────────────────────────

    /**
     * Restore a page to the state of a specific revision.
     *
     * @param Page $page
     * @param PageRevision $revision
     * @return Page
     */
    public function restore(Page $page, PageRevision $revision): Page
    {
        return DB::transaction(function () use ($page, $revision) {
            // 🔥 Get the data from the revision
            $data = $revision->data;

            // 🔥 Remove any fields that shouldn't be mass-assigned
            unset($data['id'], $data['uuid'], $data['created_at'], $data['updated_at'], $data['deleted_at']);

            // 🔥 Update the page with the revision data
            $page->update($data);

            // 🔥 Create a new revision for the restore action
            $page->createRevision('Restored from revision #' . $revision->version);

            // 🔥 Clear cache for this page's revisions
            $this->clearCache($page->id);

            Log::info('Page restored from revision', [
                'page_id' => $page->id,
                'revision_id' => $revision->id,
                'revision_version' => $revision->version,
                'user_id' => auth()->id(),
            ]);

            return $page->refresh();
        });
    }

    /**
     * Compare two revisions of a page.
     *
     * @param PageRevision $revision1
     * @param PageRevision $revision2
     * @return array
     */
    public function compare(PageRevision $revision1, PageRevision $revision2): array
    {
        // 🔥 Ensure both revisions belong to the same page (already checked in controller)
        $data1 = $revision1->data;
        $data2 = $revision2->data;

        $diff = [];

        // Check for changes: fields added, removed, or modified
        $allKeys = array_unique(array_merge(array_keys($data1), array_keys($data2)));

        foreach ($allKeys as $key) {
            $oldValue = $data1[$key] ?? null;
            $newValue = $data2[$key] ?? null;

            // Convert arrays to JSON for comparison
            $oldString = is_array($oldValue) ? json_encode($oldValue) : $oldValue;
            $newString = is_array($newValue) ? json_encode($newValue) : $newValue;

            if ($oldString !== $newString) {
                $diff[$key] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        // 🔥 Add metadata for context
        return [
            'metadata' => [
                'revision1' => [
                    'id' => $revision1->id,
                    'version' => $revision1->version,
                    'created_at' => $revision1->created_at?->toISOString(),
                    'created_by' => $revision1->creator?->name,
                ],
                'revision2' => [
                    'id' => $revision2->id,
                    'version' => $revision2->version,
                    'created_at' => $revision2->created_at?->toISOString(),
                    'created_by' => $revision2->creator?->name,
                ],
            ],
            'differences' => $diff,
            'changes_count' => count($diff),
        ];
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Clear page revision-related caches.
     *
     * @param int|null $pageId
     * @return void
     */
    private function clearCache(?int $pageId = null): void
    {
        if ($pageId) {
            Cache::forget('page_revisions_page_' . $pageId . '_*');
        }

        if (config('cache.default') === 'redis') {
            Cache::tags(['page_revisions'])->flush();
        } else {
            Cache::flush();
        }
    }
}