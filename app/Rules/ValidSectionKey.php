<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Section;

class ValidSectionKey implements ValidationRule
{
    protected $pageId;
    protected $excludeId;
    
    public function __construct($pageId, $excludeId = null)
    {
        $this->pageId = $pageId;
        $this->excludeId = $excludeId;
    }
    
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = Section::where('page_id', $this->pageId)
            ->where('key', $value);
        
        if ($this->excludeId) {
            $query->where('id', '!=', $this->excludeId);
        }
        
        if ($query->exists()) {
            $fail('The section key must be unique within this page.');
        }
    }
}