<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait UuidTrait
{
    /**
     * Boot the trait and generate UUID for the 'uuid' field
     */
    protected static function bootUuidTrait()
    {
        static::creating(function ($model) {
            // Generate UUID for the 'uuid' column, not the primary key
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Use 'uuid' for route model binding instead of 'id'
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }
}