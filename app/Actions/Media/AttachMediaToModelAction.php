<?php

namespace App\Actions\Media;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class AttachMediaToModelAction
{
    /**
     * Execute the action to attach a media item to a model.
     *
     * @param int $mediaId
     * @param Model $model
     * @param string $collection
     * @return Media
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function execute(int $mediaId, Model $model, string $collection = 'default'): Media
    {
        $media = Media::findOrFail($mediaId);

        // 🔥 Update the polymorphic owner
        $media->model_type = get_class($model);
        $media->model_id = $model->getKey();
        $media->collection_name = $collection;

        // 🔥 If the media is being re-attached, reset the order within its new collection
        $media->order = Media::where('model_type', $media->model_type)
            ->where('model_id', $media->model_id)
            ->where('collection_name', $collection)
            ->where('id', '!=', $media->id)
            ->max('order') + 1;

        $media->save();

        Log::info('Media attached to model', [
            'media_id' => $media->id,
            'model_type' => $media->model_type,
            'model_id' => $media->model_id,
            'collection' => $collection,
        ]);

        return $media->refresh();
    }
}