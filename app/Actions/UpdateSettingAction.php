<?php

namespace App\Actions;

use App\Models\Setting;

class UpdateSettingAction
{
    public function execute(string $key, array $data): Setting
    {
        return Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $data['value'] ?? '',
                'group' => $data['group'] ?? 'general',
            ]
        );
    }
}