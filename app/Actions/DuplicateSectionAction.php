<?php

namespace App\Actions;

use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class DuplicateSectionAction
{
    /**
     * Execute the action to duplicate a section.
     *
     * @param Section $section
     * @return Section
     * @throws \Exception
     */
    public function execute(Section $section): Section
    {
        // 🔥 Replicate the section data
        $newSection = $this->replicateSection($section);

        // 🔥 Replicate the section items
        $this->replicateItems($section, $newSection);

        // 🔥 Load the items for the new section
        $newSection->load('items');

        // 🔥 Log the duplication
        Log::channel('pages')->info('Section duplicated', [
            'original_section_id' => $section->id,
            'new_section_id' => $newSection->id,
            'page_id' => $section->page_id,
            'user_id' => auth()->id(),
        ]);

        return $newSection;
    }

    /**
     * Replicate the section data with new name, key, and order.
     *
     * @param Section $section
     * @return Section
     */
    protected function replicateSection(Section $section): Section
    {
        // 🔥 Replicate the section
        $newSection = $section->replicate();

        // 🔥 Update the new section's data
        $newSection->name = $section->name . ' (Copy)';
        $newSection->key = $this->generateUniqueKey($section->key, $section->page_id);
        $newSection->order = Section::where('page_id', $section->page_id)->max('order') + 1;
        $newSection->is_active = false; // Copy is inactive by default
        $newSection->save();

        return $newSection;
    }

    /**
     * Replicate the items from the original section to the new section.
     *
     * @param Section $original
     * @param Section $newSection
     * @return void
     */
    protected function replicateItems(Section $original, Section $newSection): void
    {
        foreach ($original->items as $item) {
            $newItem = $item->replicate();
            $newItem->section_id = $newSection->id;
            $newItem->save();
        }
    }

    /**
     * Generate a unique key for the new section.
     *
     * @param string $baseKey
     * @param int $pageId
     * @return string
     */
    protected function generateUniqueKey(string $baseKey, int $pageId): string
    {
        $slug = Str::slug($baseKey . '-copy');
        $originalSlug = $slug;
        $counter = 1;

        while (Section::where('key', $slug)
            ->where('page_id', $pageId)
            ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}