<?php

namespace App\Actions;

use App\Models\Page;
use Illuminate\Support\Str;

class CreatePageAction
{
    public function execute(array $data): Page
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        return Page::create($data);
    }
}