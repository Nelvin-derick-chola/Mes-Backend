<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;

class ToggleTeamCategoryHomepageAction
{
    //Execute the action to toggle the homepage display status of a team category.
    public function execute(TeamCategory $category): TeamCategory
    {
        //Toggle the homepage flag
        $category->show_on_homepage = !$category->show_on_homepage;
        $category->save();

        //Return a fresh model so the caller gets the updated state
        return $category->refresh();
    }
}