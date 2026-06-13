<?php

namespace App\Events;

use App\Models\TeamCategory;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TeamCategoryCreated
{
    use Dispatchable, SerializesModels;

    public TeamCategory $category;

    public function __construct(TeamCategory $category)
    {
        $this->category = $category;
    }
}