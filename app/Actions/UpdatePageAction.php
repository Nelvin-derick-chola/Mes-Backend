<?php

namespace App\Actions;

use App\Models\Page;
use App\Models\PageRevision;
use Illuminate\Support\Str;

class UpdatePageAction
{
    public function execute(Page $page, array $data): Page
    {
        // Create revision before update
        $this->createRevision($page);
        
        if (isset($data['slug']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name'] ?? $page->name);
        }
        
        $page->update($data);
        
        return $page->fresh();
    }
    
    private function createRevision(Page $page): void
    {
        $latestVersion = PageRevision::where('page_id', $page->id)->max('version') ?? 0;
        
        PageRevision::create([
            'uuid' => (string) Str::uuid(),
            'page_id' => $page->id,
            'version' => $latestVersion + 1,
            'data' => $page->toArray(),
            'change_summary' => request()->input('change_summary'),
            'created_by' => auth()->id(),
        ]);
    }
}