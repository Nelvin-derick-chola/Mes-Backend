<?php

namespace App\Actions;

use App\Models\Section;

class ReorderSectionsAction
{
    public function execute(array $sections): void
    {
        foreach ($sections as $sectionData) {
            Section::where('id', $sectionData['id'])
                ->update(['order' => $sectionData['order']]);
        }
    }
}