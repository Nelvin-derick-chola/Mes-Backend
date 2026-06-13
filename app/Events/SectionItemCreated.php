<?php

namespace App\Events;

use App\Models\SectionItem;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SectionItemCreated
{
    use Dispatchable, SerializesModels;
    
    public function __construct(public SectionItem $item)
    {
    }
}