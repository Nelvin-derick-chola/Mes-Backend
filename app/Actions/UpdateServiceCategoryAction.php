<?php
namespace App\Actions;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class UpdateServiceCategoryAction
{
    public function execute(ServiceCategory $category, array $data): ServiceCategory
    {
        // Generate slug if name changed and slug not provided
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        
        $category->update($data);
        
        return $category->fresh();
    }
}