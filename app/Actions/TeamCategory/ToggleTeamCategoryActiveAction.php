<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;

class ToggleTeamCategoryActiveAction
{
    //Execute the action to toggle the active status of a team category.
    public function execute(TeamCategory $category): TeamCategory
    {
        //Toggle the active flag
        $category->is_active = !$category->is_active;
        $category->save();

        //Return a fresh model so the caller gets the updated state
        return $category->refresh();
    }
}