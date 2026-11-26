<?php

namespace App\Services;

use App\Models\Page;
use App\Actions\CreatePageAction;
use App\Actions\UpdatePageAction;
use App\Actions\PublishPageAction;
use App\Events\PageCreated;
use App\Events\PageUpdated;
use App\Events\PageDeleted;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageService
{
    private const CACHE_VERSION_KEY = 'pages_cache_version';
    private const CACHE_TTL         = 3600;

    public function __construct(
        private CreatePageAction $createAction,
        private UpdatePageAction $updateAction,
        private PublishPageAction $publishAction
    ) {}

    // ──────────────────────────────────────────────────────────────
    // READ METHODS
    // ──────────────────────────────────────────────────────────────

    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        $version = Cache::get(self::CACHE_VERSION_KEY, 1);
        $cacheKey = "pages_admin_v{$version}_{$perPage}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($perPage) {
            return Page::with(['template', 'creator'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        });
    }

    public function getBySlug(string $slug): ?Page
    {
        $version  = Cache::get(self::CACHE_VERSION_KEY, 1);
        $cacheKey = "page_slug_v{$version}_" . $slug;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($slug) {
            return Page::with(['sections' => function ($query) {
                $query->where('is_active', true)->orderBy('order');
            }])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->first();
        });
    }

    public function getById(int $id): ?Page
    {
        return Page::with('sections')->find($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS
    // ──────────────────────────────────────────────────────────────

    public function create(array $data): Page
    {
        $page = DB::transaction(function () use ($data) {
            $page = $this->createAction->execute($data);
            $this->bumpCacheVersion();
            return $page;
        });

        event(new PageCreated($page));

        Log::info('Page created', [
            'page_id'   => $page->id,
            'page_slug' => $page->slug,
            'user_id'   => auth()->id(),
        ]);

        return $page;
    }

    public function update(Page $page, array $data): Page
    {
        $updatedPage = DB::transaction(function () use ($page, $data) {
            $updated = $this->updateAction->execute($page, $data);
            $this->bumpCacheVersion();
            return $updated;
        });

        event(new PageUpdated($updatedPage));

        Log::info('Page updated', [
            'page_id'   => $updatedPage->id,
            'page_slug' => $updatedPage->slug,
            'user_id'   => auth()->id(),
        ]);

        return $updatedPage;
    }

    public function delete(Page $page): bool
    {
        $result = DB::transaction(function () use ($page) {
            $result = $page->delete();
            $this->bumpCacheVersion();
            return $result;
        });

        if ($result) {
            event(new PageDeleted($page));
            Log::info('Page deleted', [
                'page_id'   => $page->id,
                'page_slug' => $page->slug,
                'user_id'   => auth()->id(),
            ]);
        }

        return $result;
    }

    public function publish(Page $page, array $data): Page
    {
        $publishedPage = DB::transaction(function () use ($page, $data) {
            $published = $this->publishAction->execute($page, $data);
            $this->bumpCacheVersion();
            return $published;
        });

        Log::info('Page published', [
            'page_id'      => $publishedPage->id,
            'page_slug'    => $publishedPage->slug,
            'published_at' => $publishedPage->published_at,
            'user_id'      => auth()->id(),
        ]);

        return $publishedPage;
    }

    // ──────────────────────────────────────────────────────────────
    // CACHE INVALIDATION
    // ──────────────────────────────────────────────────────────────

    /**
     * Bump the global cache version. Every read key embeds this version,
     * so old entries are effectively orphaned and expire naturally.
     *
     * This works with ANY cache driver — file, database, redis, memcached —
     * unlike Cache::tags() which only works with drivers that support tags.
     */
    private function bumpCacheVersion(): void
    {
        Cache::increment(self::CACHE_VERSION_KEY);
    }
}