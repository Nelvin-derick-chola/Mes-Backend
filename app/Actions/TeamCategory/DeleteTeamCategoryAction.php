<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;

class DeleteTeamCategoryAction
{
    public function execute(TeamCategory $category): bool
    {
        return $category->delete();
    }
}