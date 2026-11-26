<?php

namespace App\Services;

use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SectionItemService
{
    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

     //Get items for a specific section with caching.
     //@param Section $section
    // @param bool $activeOnly
     //@return Collection
    public function getItemsBySection(Section $section, bool $activeOnly = false): Collection
    {
        $cacheKey = $activeOnly
            ? 'section_items_active_section_' . $section->id
            : 'section_items_section_' . $section->id;

        return Cache::remember($cacheKey, 3600, function () use ($section, $activeOnly) {
            $query = $section->items()->orderBy('order');

            if ($activeOnly) {
                $query->where('settings->is_active', true);
            }

            return $query->get();
        });
    }

   //Get a single section item by ID.
     //@param int $id
     //@return SectionItem|null
    public function getById(int $id): ?SectionItem
    {
        return SectionItem::with('section')->find($id);
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions)
    // ──────────────────────────────────────────────────────────────

    /**
     * Create a new section item for a specific section.
     *
     * @param Section $section
     * @param array<string, mixed> $data
     * @return SectionItem
     */
    public function createForSection(Section $section, array $data): SectionItem
    {
        $item = DB::transaction(function () use ($section, $data) {
            // 🔥 Get the next order number
            $order = $section->items()->max('order') + 1;

            // 🔥 Prepare settings
            $settings = $data['settings'] ?? [];
            if (!isset($settings['is_active'])) {
                $settings['is_active'] = true;
            }

            // 🔥 Create the item
            $item = SectionItem::create([
                'section_id' => $section->id,
                'key' => $data['key'] ?? Str::slug($data['name']),
                'name' => $data['name'],
                'type' => $data['type'],
                'order' => $order,
                'value' => $data['value'] ?? null,
                'settings' => $settings,
            ]);

            $this->clearCache($section->id);

            return $item;
        });

        Log::info('Section item created', [
            'item_id' => $item->id,
            'item_name' => $item->name,
            'section_id' => $section->id,
            'user_id' => auth()->id(),
        ]);

        return $item;
    }

    //Update a section item.
     //@param SectionItem $item
     //@param array<string, mixed> $data
     //@return SectionItem
    public function update(SectionItem $item, array $data): SectionItem
    {
        $updatedItem = DB::transaction(function () use ($item, $data) {
            $item->update($data);
            $this->clearCache($item->section_id);
            return $item->fresh();
        });

        Log::info('Section item updated', [
            'item_id' => $updatedItem->id,
            'item_name' => $updatedItem->name,
            'section_id' => $updatedItem->section_id,
            'user_id' => auth()->id(),
        ]);

        return $updatedItem;
    }

    //Delete a section item (soft delete).
     //@param SectionItem $item
     //@return void
    public function delete(SectionItem $item): void
    {
        DB::transaction(function () use ($item) {
            $sectionId = $item->section_id;
            $item->delete();
            $this->clearCache($sectionId);
        });

        Log::info('Section item deleted', [
            'item_id' => $item->id,
            'item_name' => $item->name,
            'section_id' => $item->section_id,
            'user_id' => auth()->id(),
        ]);
    }

    //Toggle active status of a section item.
     //@param SectionItem $item
     //@return SectionItem
    public function toggleActive(SectionItem $item): SectionItem
    {
        $updatedItem = DB::transaction(function () use ($item) {
            $item->is_active = !$item->is_active;
            $item->save();
            $this->clearCache($item->section_id);
            return $item->fresh();
        });

        Log::info('Section item toggled', [
            'item_id' => $updatedItem->id,
            'is_active' => $updatedItem->is_active,
            'user_id' => auth()->id(),
        ]);

        return $updatedItem;
    }


    // Duplicate a section item.
     //@param SectionItem $item
     //@return SectionItem
    public function duplicate(SectionItem $item): SectionItem
    {
        $newItem = DB::transaction(function () use ($item) {
            //Replicate the item
            $newItem = $item->replicate();

            //Set new values
            $newItem->key = $this->generateUniqueKey($item->key);
            $newItem->name = $item->name . ' (Copy)';
            $newItem->order = $item->section->items()->max('order') + 1;
            $newItem->save();

            $this->clearCache($item->section_id);

            return $newItem;
        });

        Log::info('Section item duplicated', [
            'original_item_id' => $item->id,
            'new_item_id' => $newItem->id,
            'section_id' => $item->section_id,
            'user_id' => auth()->id(),
        ]);

        return $newItem;
    }

    //Reorder section items (detailed format with id and order).
     //@param array<int, array{id: int, order: int}> $items
     //@return void
    public function reorder(array $items): void
    {
        DB::transaction(function () use ($items) {
            $sectionId = null;

            foreach ($items as $itemData) {
                // 🔥 Use update() instead of find + save for performance
                $updated = SectionItem::where('id', $itemData['id'])
                    ->update(['order' => $itemData['order']]);

                if ($updated && !$sectionId) {
                    $sectionId = SectionItem::find($itemData['id'])?->section_id;
                }
            }

            if ($sectionId) {
                $this->clearCache($sectionId);
            }
        });

        Log::info('Section items reordered', [
            'count' => count($items),
            'user_id' => auth()->id(),
        ]);
    }

    //Reorder section items (simple format - array of IDs).
     //@param array<int> $order
     //@return void
    public function reorderSimple(array $order): void
    {
        DB::transaction(function () use ($order) {
            $sectionId = null;

            foreach ($order as $position => $itemId) {
                $updated = SectionItem::where('id', $itemId)
                    ->update(['order' => $position + 1]);

                if ($updated && !$sectionId) {
                    $sectionId = SectionItem::find($itemId)?->section_id;
                }
            }

            if ($sectionId) {
                $this->clearCache($sectionId);
            }
        });

        Log::info('Section items reordered (simple)', [
            'count' => count($order),
            'user_id' => auth()->id(),
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    //Generate a unique key for a duplicated item.
     //@param string $baseKey
     //@return string
    private function generateUniqueKey(string $baseKey): string
    {
        $newKey = $baseKey . '_copy_' . time();
        $originalKey = $newKey;
        $counter = 1;

        while (SectionItem::where('key', $newKey)->exists()) {
            $newKey = $originalKey . '_' . $counter;
            $counter++;
        }

        return $newKey;
    }

    //Clear all section item-related caches.
     //@param int|null $sectionId
     //@return void
    private function clearCache(?int $sectionId = null): void
    {
        if ($sectionId) {
            Cache::forget('section_items_section_' . $sectionId);
            Cache::forget('section_items_active_section_' . $sectionId);
        }

        if (config('cache.default') === 'redis') {
            Cache::tags(['section_items'])->flush();
        } else {
            Cache::flush();
        }
    }
}