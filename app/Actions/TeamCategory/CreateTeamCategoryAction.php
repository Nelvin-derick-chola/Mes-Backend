<?php

namespace App\Actions\TeamCategory;

use App\Models\TeamCategory;
use Illuminate\Support\Str;

class CreateTeamCategoryAction
{
    public function execute(array $data): TeamCategory
    {
        return TeamCategory::create([
            'uuid' => (string) Str::uuid(),
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
            'order' => $data['order'] ?? TeamCategory::max('order') + 1,
            'is_active' => $data['is_active'] ?? true,
            'show_on_homepage' => $data['show_on_homepage'] ?? false,
        ]);
    }
}