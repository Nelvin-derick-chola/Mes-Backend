<?php

namespace App\Actions\TeamCategory;

use App\Exceptions\CategoryHasMembersException;
use App\Models\TeamCategory;
use Illuminate\Support\Facades\Log;

class DeleteTeamCategoryAction
{
    public function execute(TeamCategory $category): bool
    {
        //Prevent deletion if the category has team members
        if ($category->teamMembers()->exists()) {
            throw new CategoryHasMembersException($category->name);
        }

        $result = $category->delete();

        if ($result) {
            Log::info('Team category deleted via action', [
                'category_id' => $category->id,
                'name' => $category->name,
            ]);
        }

        return $result;
    }
}