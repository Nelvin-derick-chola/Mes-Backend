<?php

namespace App\Actions;

use App\Models\Page;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CreatePageAction
{
    /**
     * Execute the action to create a new page.
     *
     * @param array<string, mixed> $data
     * @return Page
     * @throws \Exception
     */
    public function execute(array $data): Page
    {
        // 🔥 Prepare the data
        $data = $this->prepareData($data);

        // 🔥 Create the page
        return Page::create($data);
    }

    /**
     * Prepare the data before creating the page.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(array $data): array
    {
        // 🔥 Auto-generate slug from name if not provided
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        // 🔥 Ensure slug is URL-friendly
        if (isset($data['slug'])) {
            $data['slug'] = Str::slug($data['slug']);
        }

        // 🔥 Set default values if not provided
        if (!isset($data['is_published'])) {
            $data['is_published'] = false;
        }

        // 🔥 Ensure settings is an array (JSON)
        if (!isset($data['settings']) || !is_array($data['settings'])) {
            $data['settings'] = [];
        }

        // 🔥 Handle publication date
        if (empty($data['published_at']) && isset($data['is_published']) && $data['is_published']) {
            $data['published_at'] = now();
        }

        // 🔥 Remove any fields that shouldn't be mass-assigned
        unset($data['created_by'], $data['updated_by']);

        return $data;
    }

    /**
     * Generate a unique slug from the given name.
     *
     * @param string $name
     * @return string
     */
    protected function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        // 🔥 Check if slug already exists and append counter if needed
        while (Page::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}