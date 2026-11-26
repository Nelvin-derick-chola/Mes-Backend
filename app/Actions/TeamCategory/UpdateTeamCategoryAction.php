<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;
use Illuminate\Support\Str;

class UpdateTeamCategoryAction
{
    public function execute(TeamCategory $category, array $data): TeamCategory
    {
        //Prepare the data
        $data = $this->prepareData($category, $data);

        //Update the category
        $category->update($data);

        return $category->refresh();
    }

    //Prepare the data before updating the category.
    protected function prepareData(TeamCategory $category, array $data): array
    {
        //Auto-generate slug from name if name changed and slug not provided
        if (isset($data['name']) && (empty($data['slug']) || !isset($data['slug']))) {
            $data['slug'] = Str::slug($data['name']);
        }

        //Normalize description (empty string → null)
        if (isset($data['description']) && trim($data['description']) === '') {
            $data['description'] = null;
        }

        //Remove any fields that shouldn't be mass-assigned
        unset($data['uuid'], $data['team_members_count'], $data['team_members']);

        return $data;
    }
}