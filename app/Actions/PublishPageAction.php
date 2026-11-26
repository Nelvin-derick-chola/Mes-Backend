<?php

namespace App\Actions;

use App\Models\Page;
use Illuminate\Support\Str;

class PublishPageAction
{
    public function execute(Page $page, array $data): Page
    {
        $page->is_published = true;
        
        if (isset($data['published_at'])) {
            $page->published_at = $data['published_at'];
        } else {
            $page->published_at = now();
        }
        
        $page->save();
        
        // Create a revision for the publish action
        if (method_exists($page, 'createRevision')) {
            $page->createRevision('Page published');
        }
        
        return $page->refresh();
    }
}