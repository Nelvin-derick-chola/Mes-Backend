<?php

namespace App\Actions;

use App\Models\Service;

class ToggleServiceActiveAction
{
    public function execute(Service $service): Service
    {
        $service->is_active = !$service->is_active;
        $service->save();

        return $service->refresh();
    }
}