<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;

class ToggleTeamCategoryActiveAction
{
    public function execute(TeamCategory $category): TeamCategory
    {
        $category->is_active = !$category->is_active;
        $category->save();
        
        return $category;
    }
}