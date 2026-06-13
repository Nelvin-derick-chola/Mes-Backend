<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;

class AttachMediaToModelAction
{
    /**
     * Attach existing media to a model
     */
    public function execute(string $mediaUuid, Model $model, string $collectionName = 'default'): Media
    {
        $media = Media::where('uuid', $mediaUuid)->firstOrFail();
        
        $media->update([
            'model_type' => get_class($model),
            'model_id' => $model->getKey(),
            'collection_name' => $collectionName,
        ]);
        
        return $media->fresh();
    }
}