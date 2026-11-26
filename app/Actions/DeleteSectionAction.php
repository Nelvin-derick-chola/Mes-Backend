<?php

namespace App\Actions;

use App\Models\Section;
use Illuminate\Support\Facades\Log;

class DeleteSectionAction
{
    /**
     * Execute the action to delete a section (soft delete).
     *
     * @param Section $section
     * @return bool
     */
    public function execute(Section $section): bool
    {
        // 🔥 Delete all section items first (cascade delete)
        $section->items()->delete();

        // 🔥 Soft delete the section
        $result = $section->delete();

        // 🔥 Log the deletion
        Log::channel('pages')->info('Section deleted via action', [
            'section_id' => $section->id,
            'section_name' => $section->name,
            'page_id' => $section->page_id,
        ]);

        return $result;
    }

    /**
     * Execute the action to force delete a section (permanently).
     *
     * @param Section $section
     * @return bool|null
     */
    public function forceDelete(Section $section): ?bool
    {
        // 🔥 Delete all section items first (cascade delete)
        $section->items()->forceDelete();

        // 🔥 Force delete the section
        $result = $section->forceDelete();

        // 🔥 Log the force deletion
        Log::channel('pages')->info('Section force deleted via action', [
            'section_id' => $section->id,
            'section_name' => $section->name,
            'page_id' => $section->page_id,
        ]);

        return $result;
    }

    /**
     * Execute the action to restore a soft-deleted section.
     *
     * @param Section $section
     * @return bool
     */
    public function restore(Section $section): bool
    {
        $result = $section->restore();

        // 🔥 Log the restoration
        Log::channel('pages')->info('Section restored via action', [
            'section_id' => $section->id,
            'section_name' => $section->name,
            'page_id' => $section->page_id,
        ]);

        return $result;
    }
}