<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Support\Facades\DB;

class ReorderMediaAction
{
    /**
     * Execute the action to reorder media items.
     *
     * @param array<int, array{id: int, order: int}> $items
     * @return void
     */
    public function execute(array $items): void
    {
        if (empty($items)) {
            return;
        }

        // 🔥 Update each item in a single transaction
        foreach ($items as $item) {
            if (!isset($item['id']) || !isset($item['order'])) {
                continue;
            }

            Media::where('id', $item['id'])->update([
                'order' => (int) $item['order'],
            ]);
        }
    }

    /**
     * Execute the action to reorder media items within a collection
     * (simple format — array of IDs in the new order).
     *
     * @param array<int> $ids
     * @return void
     */
    public function reorderSimple(array $ids): void
    {
        if (empty($ids)) {
            return;
        }

        foreach ($ids as $position => $id) {
            Media::where('id', $id)->update([
                'order' => $position,
            ]);
        }
    }
}