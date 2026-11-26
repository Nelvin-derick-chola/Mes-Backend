<?php

namespace App\Actions;

use App\Models\Section;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class UpdateSectionAction
{
    /**
     * Execute the action to update a section.
     *
     * @param Section $section
     * @param array<string, mixed> $data
     * @return Section
     * @throws \Exception
     */
    public function execute(Section $section, array $data): Section
    {
        // 🔥 Prepare the data before updating
        $data = $this->prepareData($section, $data);

        // 🔥 Update the section
        $section->update($data);

        // 🔥 Refresh the section to get the latest data
        return $section->fresh();
    }

    /**
     * Prepare the data before updating the section.
     *
     * @param Section $section
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(Section $section, array $data): array
    {
        // 🔥 Handle key
        if (isset($data['key'])) {
            if (empty($data['key']) && !empty($data['name'])) {
                $data['key'] = Str::slug($data['name']);
            } elseif (!empty($data['key'])) {
                $data['key'] = $this->generateUniqueKey(
                    $data['key'],
                    $section->page_id,
                    $section->id
                );
            }
        }

        // 🔥 Handle order
        if (isset($data['order']) && $data['order'] != $section->order) {
            // If order is changing, handle reordering
            $this->handleOrderChange($section, (int) $data['order']);
        }

        // 🔥 Ensure settings is an array if provided
        if (isset($data['settings']) && !is_array($data['settings'])) {
            $data['settings'] = [];
        }

        // 🔥 Ensure content is an array if provided
        if (isset($data['content']) && !is_array($data['content'])) {
            $data['content'] = [];
        }

        // 🔥 Merge content with existing content if both exist
        if (isset($data['content'])) {
            $existingContent = $section->content ?? [];
            $data['content'] = array_merge($existingContent, $data['content']);
        }

        // 🔥 Handle is_active
        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        // 🔥 Remove any fields that shouldn't be mass-assigned
        unset($data['items'], $data['default_items']);

        return $data;
    }

    /**
     * Generate a unique key for the section within the page.
     *
     * @param string $key
     * @param int $pageId
     * @param int|null $ignoreId
     * @return string
     */
    protected function generateUniqueKey(string $key, int $pageId, ?int $ignoreId = null): string
    {
        $originalKey = Str::slug($key);
        $slug = $originalKey;
        $counter = 1;

        while (Section::where('key', $slug)
            ->where('page_id', $pageId)
            ->when($ignoreId, function ($query) use ($ignoreId) {
                return $query->where('id', '!=', $ignoreId);
            })
            ->exists()
        ) {
            $slug = $originalKey . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Handle order changes by reordering other sections.
     *
     * @param Section $section
     * @param int $newOrder
     * @return void
     */
    protected function handleOrderChange(Section $section, int $newOrder): void
    {
        // 🔥 If order is being changed, shift other sections
        if ($newOrder < $section->order) {
            // Moving up: shift others down
            Section::where('page_id', $section->page_id)
                ->where('order', '>=', $newOrder)
                ->where('order', '<', $section->order)
                ->where('id', '!=', $section->id)
                ->increment('order');
        } elseif ($newOrder > $section->order) {
            // Moving down: shift others up
            Section::where('page_id', $section->page_id)
                ->where('order', '>', $section->order)
                ->where('order', '<=', $newOrder)
                ->where('id', '!=', $section->id)
                ->decrement('order');
        }
    }
}