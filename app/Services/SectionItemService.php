<?php

namespace App\Services;

use App\Models\SectionItem;
use App\Events\SectionItemCreated;
use App\Events\SectionItemUpdated;
use App\Events\SectionItemDeleted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SectionItemService
{
    public function create(array $data): SectionItem
    {
        try {
            DB::beginTransaction();
            
            if (!isset($data['order'])) {
                $data['order'] = SectionItem::where('section_id', $data['section_id'])->max('order') + 1;
            }
            
            $item = SectionItem::create($data);
            
            DB::commit();
            
            event(new SectionItemCreated($item));
            
            return $item;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create section item', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
    
    public function update(SectionItem $item, array $data): SectionItem
    {
        try {
            DB::beginTransaction();
            
            $item->update($data);
            
            DB::commit();
            
            event(new SectionItemUpdated($item));
            
            return $item;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function delete(SectionItem $item): bool
    {
        try {
            DB::beginTransaction();
            
            $result = $item->delete();
            
            DB::commit();
            
            event(new SectionItemDeleted($item));
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function reorder(array $items): void
    {
        foreach ($items as $itemData) {
            SectionItem::where('id', $itemData['id'])->update(['order' => $itemData['order']]);
        }
    }
}