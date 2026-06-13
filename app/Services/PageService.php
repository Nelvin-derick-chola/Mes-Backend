<?php

namespace App\Services;

use App\Models\Page;
use App\Actions\CreatePageAction;
use App\Actions\UpdatePageAction;
use App\Actions\PublishPageAction;
use App\Events\PageCreated;
use App\Events\PageUpdated;
use App\Events\PageDeleted;
use App\Exceptions\PageException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PageService
{
    public function __construct(
        private CreatePageAction $createAction,
        private UpdatePageAction $updateAction,
        private PublishPageAction $publishAction
    ) {}
    
    public function create(array $data): Page
    {
        try {
            DB::beginTransaction();
            
            $page = $this->createAction->execute($data);
            
            DB::commit();
            
            event(new PageCreated($page));
            $this->clearCache();
            
            Log::info('Page created', [
                'page_id' => $page->id,
                'page_slug' => $page->slug,
                'user_id' => auth()->id()
            ]);
            
            return $page;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create page', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
    
    public function update(Page $page, array $data): Page
    {
        try {
            DB::beginTransaction();
            
            $oldData = $page->toArray();
            $page = $this->updateAction->execute($page, $data);
            
            DB::commit();
            
            event(new PageUpdated($page, array_diff_assoc($page->toArray(), $oldData)));
            $this->clearCache();
            
            return $page;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function delete(Page $page): bool
    {
        try {
            DB::beginTransaction();
            
            $result = $page->delete();
            
            DB::commit();
            
            event(new PageDeleted($page));
            $this->clearCache();
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return Page::with(['template', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
    
    public function getBySlug(string $slug): ?Page
    {
        $cacheKey = "page_{$slug}";
        
        return Cache::remember($cacheKey, 3600, function () use ($slug) {
            return Page::with(['sections' => function($query) {
                $query->where('is_active', true)->orderBy('order');
            }, 'sections.type', 'sections.items'])
                ->published()
                ->bySlug($slug)
                ->first();
        });
    }
    
    public function publish(Page $page, array $data): Page
    {
        return $this->publishAction->execute($page, $data);
    }
    
    private function clearCache(): void
    {
        Cache::forget('pages_list');
        Cache::forget('pages_admin');
        
        if (config('cache.default') === 'redis') {
            Cache::tags(['pages'])->flush();
        }
    }
}