<?php

namespace App\Actions;

use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class CreateServiceCategoryAction
{
    /**
     * Execute the action to create a new service category.
     *
     * @param array<string, mixed> $data
     * @return ServiceCategory
     */
    public function execute(array $data): ServiceCategory
    {
        // 🔥 Prepare the data
        $data = $this->prepareData($data);

        // 🔥 Create the category
        return ServiceCategory::create($data);
    }

    /**
     * Prepare the data before creating the category.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(array $data): array
    {
        // 🔥 Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // 🔥 Set default color if not provided
        if (empty($data['color'])) {
            $data['color'] = '#22c55e'; // Default green
        }

        // 🔥 Set default boolean values if not provided
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        if (!isset($data['show_on_homepage'])) {
            $data['show_on_homepage'] = false;
        }

        // 🔥 Ensure meta_data is an array
        if (!isset($data['meta_data']) || !is_array($data['meta_data'])) {
            $data['meta_data'] = [];
        }

        // 🔥 Remove any fields that shouldn't be mass-assigned
        unset($data['services_count'], $data['icon_url']);

        return $data;
    }
}