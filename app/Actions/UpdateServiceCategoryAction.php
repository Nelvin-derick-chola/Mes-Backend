<?php

namespace App\Actions;

use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class UpdateServiceCategoryAction
{
    /**
     * Execute the action to update a service category.
     *
     * @param ServiceCategory $category
     * @param array<string, mixed> $data
     * @return ServiceCategory
     */
    public function execute(ServiceCategory $category, array $data): ServiceCategory
    {
        // 🔥 Prepare the data
        $data = $this->prepareData($category, $data);

        // 🔥 Update the category
        $category->update($data);

        return $category->refresh();
    }

    /**
     * Prepare the data before updating the category.
     *
     * @param ServiceCategory $category
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(ServiceCategory $category, array $data): array
    {
        // 🔥 Generate slug from name if slug not provided
        if (isset($data['name']) && (empty($data['slug']) || !isset($data['slug']))) {
            $data['slug'] = Str::slug($data['name']);
        }

        // 🔥 Ensure meta_data is an array if provided
        if (isset($data['meta_data']) && !is_array($data['meta_data'])) {
            $data['meta_data'] = [];
        }

        // 🔥 Remove any fields that shouldn't be mass-assigned
        unset($data['services_count'], $data['icon_url']);

        return $data;
    }
}