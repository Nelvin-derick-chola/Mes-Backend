<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class SettingsCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (empty($value)) {
            return [];
        }
        
        $decoded = json_decode($value, true);
        
        // Merge with defaults if needed
        if (method_exists($model, 'getDefaultSettings')) {
            $defaults = $model->getDefaultSettings();
            return array_merge($defaults, $decoded);
        }
        
        return $decoded ?? [];
    }
    
    public function set($model, string $key, $value, array $attributes)
    {
        return json_encode($value);
    }
}