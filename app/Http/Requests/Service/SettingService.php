<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Collection;

class SettingService
{
    public function all(): Collection
    {
        return Setting::all()->pluck('value', 'key');
    }
    
    public function getByKey(string $key): ?Setting
    {
        return Setting::where('key', $key)->first();
    }
    
    public function update(string $key, ?string $value, string $group = 'general'): Setting
    {
        return Setting::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }
    
    public function bulkUpdate(array $settings): void
    {
        foreach ($settings as $item) {
            $this->update($item['key'], $item['value'] ?? '', $item['group'] ?? 'general');
        }
    }
}