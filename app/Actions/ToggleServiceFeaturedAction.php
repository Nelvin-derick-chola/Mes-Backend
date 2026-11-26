<?php

namespace App\Actions;

use App\Models\Service;

class ToggleServiceFeaturedAction
{
    public function execute(Service $service): Service
    {
        $service->is_featured = !$service->is_featured;
        $service->save();

        return $service->refresh();
    }
}