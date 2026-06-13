<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;
use Illuminate\Support\Str;

class UpdateTeamCategoryAction
{
    public function execute(TeamCategory $category, array $data): TeamCategory
    {
        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $category->update($data);
        
        return $category->fresh();
    }
}