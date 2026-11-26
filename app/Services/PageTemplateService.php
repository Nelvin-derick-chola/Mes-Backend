<?php

namespace App\Services;

use App\Models\PageTemplate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageTemplateService
{
    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get all active page templates (public).
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActive()
    {
        return Cache::remember('page_templates_active', 3600, function () {
            return PageTemplate::where('is_active', true)
                ->orderBy('name')
                ->get();
        });
    }

    /**
     * Get paginated page templates (admin).
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'page_templates_admin_' . $perPage;

        return Cache::remember($cacheKey, 3600, function () use ($perPage) {
            return PageTemplate::withCount('pages')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        });
    }

    /**
     * Get a single page template by ID.
     *
     * @param int $id
     * @return PageTemplate|null
     */
    public function getById(int $id): ?PageTemplate
    {
        return PageTemplate::withCount('pages')->find($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions)
    // ──────────────────────────────────────────────────────────────

    /**
     * Create a new page template.
     *
     * @param array<string, mixed> $data
     * @return PageTemplate
     */
    public function create(array $data): PageTemplate
    {
        $template = DB::transaction(function () use ($data) {
            $template = PageTemplate::create($data);
            $this->clearCache();
            return $template;
        });

        Log::info('Page template created', [
            'template_id' => $template->id,
            'template_name' => $template->name,
            'user_id' => auth()->id(),
        ]);

        return $template;
    }

    /**
     * Update an existing page template.
     *
     * @param PageTemplate $template
     * @param array<string, mixed> $data
     * @return PageTemplate
     */
    public function update(PageTemplate $template, array $data): PageTemplate
    {
        $updatedTemplate = DB::transaction(function () use ($template, $data) {
            $template->update($data);
            $this->clearCache();
            return $template->fresh();
        });

        Log::info('Page template updated', [
            'template_id' => $updatedTemplate->id,
            'template_name' => $updatedTemplate->name,
            'user_id' => auth()->id(),
        ]);

        return $updatedTemplate;
    }

    /**
     * Delete a page template (soft delete).
     *
     * @param PageTemplate $template
     * @return void
     */
    public function delete(PageTemplate $template): void
    {
        DB::transaction(function () use ($template) {
            $template->delete();
            $this->clearCache();
        });

        Log::info('Page template deleted', [
            'template_id' => $template->id,
            'template_name' => $template->name,
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Toggle the active status of a page template.
     *
     * @param PageTemplate $template
     * @return PageTemplate
     */
    public function toggleActive(PageTemplate $template): PageTemplate
    {
        $updatedTemplate = DB::transaction(function () use ($template) {
            $template->is_active = !$template->is_active;
            $template->save();
            $this->clearCache();
            return $template->fresh();
        });

        Log::info('Page template toggled', [
            'template_id' => $updatedTemplate->id,
            'is_active' => $updatedTemplate->is_active,
            'user_id' => auth()->id(),
        ]);

        return $updatedTemplate;
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Clear all page template-related caches.
     *
     * @return void
     */
    private function clearCache(): void
    {
        Cache::forget('page_templates_active');
        Cache::forget('page_templates_admin_*');

        if (config('cache.default') === 'redis') {
            Cache::tags(['page_templates'])->flush();
        } else {
            Cache::flush();
        }
    }
}