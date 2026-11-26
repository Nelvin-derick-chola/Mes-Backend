<?php

namespace App\Actions;

use App\Models\Setting;

class CreateSettingAction
{
    public function execute(array $data): Setting
    {
        return Setting::updateOrCreate(
            ['key' => $data['key']],
            [
                'value' => $data['value'] ?? '',
                'group' => $data['group'] ?? 'general',
            ]
        );
    }
}