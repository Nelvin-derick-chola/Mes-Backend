<?php

namespace App\Services;

use App\Models\Section;
use App\Models\Page;
use App\Actions\CreateSectionAction;
use App\Actions\UpdateSectionAction;
use App\Actions\DeleteSectionAction;
use App\Actions\ReorderSectionsAction;
use App\Actions\DuplicateSectionAction;
use App\Events\SectionCreated;
use App\Events\SectionUpdated;
use App\Events\SectionDeleted;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SectionService
{
    public function __construct(
        private CreateSectionAction $createAction,
        private UpdateSectionAction $updateAction,
        private DeleteSectionAction $deleteAction,
        private ReorderSectionsAction $reorderAction,
        private DuplicateSectionAction $duplicateAction,
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get paginated sections (admin).
     */
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'sections_admin_' . $perPage;

        return Cache::remember($cacheKey, 3600, function () use ($perPage) {
            return Section::with(['page', 'sectionType', 'items'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Get sections by page ID.
     */
    public function getByPage(int $pageId): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = 'sections_page_' . $pageId;

        return Cache::remember($cacheKey, 3600, function () use ($pageId) {
            return Section::with(['sectionType', 'items'])
                ->where('page_id', $pageId)
                ->orderBy('order')
                ->get();
        });
    }

    /**
     * Get active sections by page ID (public).
     */
    public function getActiveByPage(int $pageId): \Illuminate\Database\Eloquent\Collection
    {
        $cacheKey = 'sections_page_active_' . $pageId;

        return Cache::remember($cacheKey, 3600, function () use ($pageId) {
            return Section::with(['sectionType', 'items'])
                ->where('page_id', $pageId)
                ->where('is_active', true)
                ->orderBy('order')
                ->get();
        });
    }

    /**
     * Get a single section by ID.
     */
    public function getById(int $id): ?Section
    {
        return Section::with(['page', 'sectionType', 'items'])->find($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions)
    // ──────────────────────────────────────────────────────────────

    /**
     * Create a new section.
     */
    public function create(array $data): Section
    {
        $section = DB::transaction(function () use ($data) {
            $section = $this->createAction->execute($data);
            $this->clearCache($section->page_id);
            return $section;
        });

        event(new SectionCreated($section));

        Log::channel('pages')->info('Section created', [
            'section_id' => $section->id,
            'section_name' => $section->name,
            'page_id' => $section->page_id,
            'user_id' => auth()->id(),
        ]);

        return $section;
    }

    /**
     * Update an existing section.
     */
    public function update(Section $section, array $data): Section
    {
        $updatedSection = DB::transaction(function () use ($section, $data) {
            $updated = $this->updateAction->execute($section, $data);
            $this->clearCache($section->page_id);
            return $updated;
        });

        event(new SectionUpdated($updatedSection));

        Log::channel('pages')->info('Section updated', [
            'section_id' => $updatedSection->id,
            'section_name' => $updatedSection->name,
            'page_id' => $updatedSection->page_id,
            'user_id' => auth()->id(),
        ]);

        return $updatedSection;
    }

    /**
     * Delete a section (soft delete).
     */
    public function delete(Section $section): bool
    {
        $result = DB::transaction(function () use ($section) {
            $result = $this->deleteAction->execute($section);
            $this->clearCache($section->page_id);
            return $result;
        });

        if ($result) {
            event(new SectionDeleted($section));
            Log::channel('pages')->info('Section deleted', [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'page_id' => $section->page_id,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    /**
     * Update section content.
     */
    public function updateContent(Section $section, array $content): Section
    {
        return DB::transaction(function () use ($section, $content) {
            $section->content = $content;
            $section->save();
            $this->clearCache($section->page_id);
            return $section->refresh();
        });
    }

    /**
     * Toggle the active status of a section.
     */
    public function toggleActive(Section $section): Section
    {
        return DB::transaction(function () use ($section) {
            $section->is_active = !$section->is_active;
            $section->save();
            $this->clearCache($section->page_id);
            return $section->refresh();
        });
    }

    /**
     * Reorder sections for a page.
     */
    public function reorder(Page $page, array $sections): void
    {
        DB::transaction(function () use ($page, $sections) {
            $this->reorderAction->execute($page, $sections);
            $this->clearCache($page->id);
        });
    }

    /**
     * Duplicate a section.
     */
    public function duplicate(Section $section): Section
    {
        $newSection = DB::transaction(function () use ($section) {
            $newSection = $this->duplicateAction->execute($section);
            $this->clearCache($section->page_id);
            return $newSection;
        });

        Log::channel('pages')->info('Section duplicated', [
            'original_section_id' => $section->id,
            'new_section_id' => $newSection->id,
            'page_id' => $section->page_id,
            'user_id' => auth()->id(),
        ]);

        return $newSection;
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Clear all section-related caches.
     */
    private function clearCache(?int $pageId = null): void
    {
        // Clear specific page cache if provided
        if ($pageId) {
            Cache::forget('sections_page_' . $pageId);
            Cache::forget('sections_page_active_' . $pageId);
        }

        // Clear admin list cache
        Cache::forget('sections_admin_*'); // Wildcard not supported with file cache

        // For Redis, use tags
        if (config('cache.default') === 'redis') {
            Cache::tags(['sections'])->flush();
        } else {
            // For file/database, we need to flush all or use a prefix approach
            // Flushing all is safe for now
            Cache::flush();
        }
    }
}