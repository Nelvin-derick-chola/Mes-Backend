<?php

namespace App\Actions;

use App\Models\Page;
use App\Events\PagePublished;

class PublishPageAction
{
    public function execute(Page $page, array $data): Page
    {
        $data['is_published'] = true;
        $data['published_at'] = $data['published_at'] ?? now();
        
        $page->update($data);
        
        event(new PagePublished($page));
        
        return $page;
    }
}

