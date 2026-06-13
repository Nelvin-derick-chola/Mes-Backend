<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Support\Collection;

class ReorderMediaAction
{
    public function execute(array $items): Collection
    {
        foreach ($items as $item) {
            Media::where('uuid', $item['uuid'])
                ->update(['order' => $item['order']]);
        }
        
        return Media::whereIn('uuid', collect($items)->pluck('uuid'))
            ->orderBy('order')
            ->get();
    }
}