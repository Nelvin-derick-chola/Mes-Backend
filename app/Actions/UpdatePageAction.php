<?php

namespace App\Actions;

use App\Models\Page;
use App\Models\PageRevision;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UpdatePageAction
{
    //Execute the action to update a page.
    public function execute(Page $page, array $data): Page
    {
        //Prepare the data before updating
        $data = $this->prepareData($page, $data);

        //Create a revision before updating (if page exists)
        if ($page->exists) {
            $this->createRevision($page, $data['change_summary'] ?? null);
        }

        //Update the page
        $page->update($data);

        //Refresh the page to get the latest data
        $page->refresh();

        return $page;
    }

    //Prepare the data before updating the page.
    protected function prepareData(Page $page, array $data): array
    {
        // Handle slug
        if (isset($data['slug'])) {
            if (empty($data['slug'])) {
                // If slug is empty, generate from name or fallback to current slug
                $data['slug'] = $this->generateUniqueSlug(
                    $data['name'] ?? $page->name,
                    $page->id
                );
            } else {
                // Ensure slug is URL-friendly and unique
                $data['slug'] = $this->generateUniqueSlug(
                    $data['slug'],
                    $page->id
                );
            }
        }

        // Ensure settings is an array (JSON)
        if (isset($data['settings'])) {
            if (!is_array($data['settings'])) {
                $data['settings'] = [];
            }
        }

        // Handle publication date
        if (isset($data['is_published'])) {
            if ($data['is_published'] && empty($data['published_at'])) {
                $data['published_at'] = now();
            } elseif (!$data['is_published']) {
                $data['published_at'] = null;
            }
        }

        // Remove any fields that shouldn't be mass-assigned
        unset($data['created_by'], $data['updated_by'], $data['change_summary']);

        return $data;
    }

    //Generate a unique slug from the given string.
    protected function generateUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $slug = Str::slug($slug);
        $originalSlug = $slug;
        $counter = 1;

        //Check if slug already exists (excluding the current page)
        while (Page::where('slug', $slug)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                return $query->where('id', '!=', $ignoreId);
            })
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    //Create a revision of the page before updating.
    protected function createRevision(Page $page, ?string $changeSummary = null): void
{
    try {
        $userId = Auth::id();

        // Get next version (ignore's page's loaded relations)
        $latestVersion = PageRevision::where('page_id', $page->id)
            ->max('version') ?? 0;

        // ⚠️ Only store the page's own attributes — NOT relations,
        // NOT accessors, NOT sections. This keeps revision rows small
        // and avoids accidentally serializing huge graphs.
        $pageData = $page->only([
            'id', 'slug', 'name', 'title',
            'meta_description', 'meta_keywords', 'og_image',
            'settings', 'is_published', 'published_at',
            'template_id', 'created_by', 'updated_by',
        ]);

        PageRevision::create([
            'page_id'        => $page->id,
            'version'        => $latestVersion + 1,
            'data'           => $pageData,
            'change_summary' => $changeSummary ?? 'Page updated',
            'created_by'     => $userId,
        ]);

        Log::info('Page revision created', [
            'page_id' => $page->id,
            'version' => $latestVersion + 1,
            'user_id' => $userId,
        ]);
    } catch (\Throwable $e) {          // ← Throwable, not Exception
        Log::error('Failed to create page revision', [
            'page_id' => $page->id,
            'error'   => $e->getMessage(),
            'class'   => get_class($e),
        ]);
        throw $e;   // ← re-throw so DB transaction rolls back cleanly
    }
}
}