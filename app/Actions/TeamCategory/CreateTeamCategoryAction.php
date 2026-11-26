<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;
use Illuminate\Support\Str;

class CreateTeamCategoryAction
{
    public function execute(array $data): TeamCategory
    {
        //Prepare the data
        $data = $this->prepareData($data);

        //Create the category
        return TeamCategory::create($data);
    }

    //Prepare the data before creating the category.
    protected function prepareData(array $data): array
    {
        //Auto-generate slug from name if not provided
        if (empty($data['slug']) && !empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        //Set default order if not provided
        if (!isset($data['order'])) {
            $data['order'] = TeamCategory::max('order') + 1;
        }

        //Set default booleans if not provided
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }
        if (!isset($data['show_on_homepage'])) {
            $data['show_on_homepage'] = false;
        }

        //Ensure description is null if empty
        if (!isset($data['description']) || trim($data['description'] ?? '') === '') {
            $data['description'] = null;
        }

        //Remove any fields that shouldn't be mass-assigned
        unset($data['uuid'], $data['team_members_count'], $data['team_members']);

        return $data;
    }
}