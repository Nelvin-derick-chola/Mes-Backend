<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SettingService
{
    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    public function all(): array
    {
        return Cache::remember('settings_all_admin', 3600, function () {
            return Setting::all()->mapWithKeys(function ($setting) {
                return [$setting->key => $setting->typed_value];
            })->toArray();
        });
    }

    public function getByKey(string $key): ?Setting
    {
        return Setting::where('key', $key)->first();
    }

    public function getValue(string $key, $default = null)
    {
        $setting = $this->getByKey($key);

        return $setting ? $setting->typed_value : $default;
    }


    public function getByGroup(string $group): array
    {
        $cacheKey = 'settings_group_' . $group;

        return Cache::remember($cacheKey, 3600, function () use ($group) {
            return Setting::byGroup($group)->get()->mapWithKeys(function ($setting) {
                return [$setting->key => $setting->typed_value];
            })->toArray();
        });
    }


    public function getPublic(): array
    {
        return Cache::remember('settings_public', 3600, function () {
            return Setting::public()->get()->mapWithKeys(function ($setting) {
                return [$setting->key => $setting->typed_value];
            })->toArray();
        });
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions and cache clearing)
    // ──────────────────────────────────────────────────────────────

    public function update(string $key, $value, string $group = 'general'): Setting
    {
        $setting = DB::transaction(function () use ($key, $value, $group) {
            $setting = Setting::set($key, $value, $group);
            $this->clearCache();
            return $setting;
        });

        Log::info('Setting updated', [
            'key' => $setting->key,
            'group' => $setting->group,
            'user_id' => auth()->id(),
        ]);

        return $setting;
    }


    public function bulkUpdate(array $settings): void
    {
        DB::transaction(function () use ($settings) {
            foreach ($settings as $item) {
                if (!isset($item['key'])) {
                    continue;
                }

                Setting::set(
                    $item['key'],
                    $item['value'] ?? null,
                    $item['group'] ?? 'general'
                );
            }

            $this->clearCache();
        });

        Log::info('Settings bulk updated', [
            'count' => count($settings),
            'keys' => array_column($settings, 'key'),
            'user_id' => auth()->id(),
        ]);
    }


    public function delete(string $key): bool
    {
        $result = DB::transaction(function () use ($key) {
            $deleted = Setting::forget($key);
            $this->clearCache();
            return $deleted;
        });

        if ($result) {
            Log::info('Setting deleted', [
                'key' => $key,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    private function clearCache(): void
    {
        Cache::forget('settings_all');
        Cache::forget('settings_all_admin');
        Cache::forget('settings_public');

        if (config('cache.default') === 'redis') {
            Cache::tags(['settings'])->flush();
        }
    }
}