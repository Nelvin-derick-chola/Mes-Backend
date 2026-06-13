<?php
namespace App\Actions;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class CreateServiceCategoryAction
{
    public function execute(array $data): ServiceCategory
    {
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        // Set default color if not provided
        if (empty($data['color'])) {
            $data['color'] = '#22c55e';
        }
        
        return ServiceCategory::create($data);
    }
}