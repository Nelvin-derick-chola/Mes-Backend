<?php

namespace App\Services;

use App\Models\Section;
use App\Actions\CreateSectionAction;
use App\Actions\UpdateSectionAction;
use App\Actions\ReorderSectionsAction;
use App\Events\SectionCreated;
use App\Events\SectionUpdated;
use App\Events\SectionDeleted;
use App\Exceptions\SectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SectionService
{
    public function __construct(
        private CreateSectionAction $createAction,
        private UpdateSectionAction $updateAction,
        private ReorderSectionsAction $reorderAction
    ) {}
    
    public function create(array $data): Section
    {
        try {
            DB::beginTransaction();
            
            $section = $this->createAction->execute($data);
            
            DB::commit();
            
            event(new SectionCreated($section));
            
            Log::channel('pages')->info('Section created', [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'page_id' => $section->page_id,
                'user_id' => auth()->id()
            ]);
            
            return $section;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create section', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
    
    public function update(Section $section, array $data): Section
    {
        try {
            DB::beginTransaction();
            
            $oldData = $section->toArray();
            $section = $this->updateAction->execute($section, $data);
            
            DB::commit();
            
            event(new SectionUpdated($section, array_diff_assoc($section->toArray(), $oldData)));
            
            return $section;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function delete(Section $section): bool
    {
        try {
            DB::beginTransaction();
            
            // Delete all section items first
            $section->items()->delete();
            $result = $section->delete();
            
            DB::commit();
            
            event(new SectionDeleted($section));
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function reorder(array $sections): void
    {
        $this->reorderAction->execute($sections);
    }
    
    public function duplicate(Section $section): Section
    {
        try {
            DB::beginTransaction();
            
            // Create new section with copied data
            $newSection = $section->replicate();
            $newSection->uuid = (string) \Illuminate\Support\Str::uuid();
            $newSection->name = $section->name . ' (Copy)';
            $newSection->key = $section->key . '_copy_' . time();
            $newSection->order = Section::where('page_id', $section->page_id)->max('order') + 1;
            $newSection->save();
            
            // Copy section items
            foreach ($section->items as $item) {
                $newItem = $item->replicate();
                $newItem->uuid = (string) \Illuminate\Support\Str::uuid();
                $newItem->section_id = $newSection->id;
                $newItem->save();
            }
            
            DB::commit();
            
            return $newSection->load('items');
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}