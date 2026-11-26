<?php

namespace App\Services;

use App\Models\SectionType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SectionTypeService
{
    // ──────────────────────────────────────────────────────────────
    // READ METHODS
    // ──────────────────────────────────────────────────────────────

    public function getActive()
    {
        return Cache::remember('section_types_active', 3600, function () {
            return SectionType::where('is_active', true)
                ->orderBy('name')
                ->get();
        });
    }

    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return Cache::remember('section_types_admin_' . $perPage, 3600, function () use ($perPage) {
            return SectionType::orderBy('created_at', 'desc')
                ->paginate($perPage);
        });
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS
    // ──────────────────────────────────────────────────────────────

    public function create(array $data): SectionType
    {
        $type = DB::transaction(function () use ($data) {
            $type = SectionType::create($data);
            $this->clearCache();
            return $type;
        });

        Log::info('Section type created', [
            'type_id' => $type->id,
            'type_name' => $type->name,
            'user_id' => auth()->id(),
        ]);

        return $type;
    }

    public function update(SectionType $type, array $data): SectionType
    {
        $updatedType = DB::transaction(function () use ($type, $data) {
            $type->update($data);
            $this->clearCache();
            return $type->fresh();
        });

        Log::info('Section type updated', [
            'type_id' => $updatedType->id,
            'type_name' => $updatedType->name,
            'user_id' => auth()->id(),
        ]);

        return $updatedType;
    }

    public function delete(SectionType $type): void
    {
        DB::transaction(function () use ($type) {
            $type->delete();
            $this->clearCache();
        });

        Log::info('Section type deleted', [
            'type_id' => $type->id,
            'type_name' => $type->name,
            'user_id' => auth()->id(),
        ]);
    }

    public function toggleActive(SectionType $type): SectionType
    {
        return DB::transaction(function () use ($type) {
            $type->is_active = !$type->is_active;
            $type->save();
            $this->clearCache();
            return $type->fresh();
        });
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    private function clearCache(): void
    {
        Cache::forget('section_types_active');
        Cache::forget('section_types_admin_*');

        if (config('cache.default') === 'redis') {
            Cache::tags(['section_types'])->flush();
        } else {
            Cache::flush();
        }
    }
}