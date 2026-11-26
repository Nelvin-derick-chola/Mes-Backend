<?php

namespace App\Actions;

use App\Models\Page;
use App\Models\Section;
use Illuminate\Support\Facades\Log;

class ReorderSectionsAction
{
    /**
     * Execute the action to reorder sections for a page.
     *
     * @param Page $page
     * @param array<int, array{id: int, order: int}> $sections
     * @return void
     */
    public function execute(Page $page, array $sections): void
    {
        // 🔥 Update each section's order
        foreach ($sections as $sectionData) {
            Section::where('id', $sectionData['id'])
                ->where('page_id', $page->id)
                ->update(['order' => $sectionData['order']]);
        }

        // 🔥 Log the reorder action
        Log::channel('pages')->info('Sections reordered', [
            'page_id' => $page->id,
            'section_count' => count($sections),
            'user_id' => auth()->id(),
        ]);
    }
}