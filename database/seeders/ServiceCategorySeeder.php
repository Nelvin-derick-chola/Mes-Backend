<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Air Freight',
                'description' => 'Fast and reliable air freight solutions for time-sensitive shipments',
                'icon' => 'plane',
                'color' => '#3b82f6',
                'sort_order' => 1,
                'is_active' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Ocean Freight',
                'description' => 'Cost-effective ocean freight for large volume shipments',
                'icon' => 'ship',
                'color' => '#06b6d4',
                'sort_order' => 2,
                'is_active' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Road Freight',
                'description' => 'Nationwide road transport with modern fleet',
                'icon' => 'truck',
                'color' => '#22c55e',
                'sort_order' => 3,
                'is_active' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Warehousing',
                'description' => 'Secure storage and inventory management',
                'icon' => 'warehouse',
                'color' => '#f59e0b',
                'sort_order' => 4,
                'is_active' => true,
                'show_on_homepage' => false,
            ],
            [
                'name' => 'Distribution',
                'description' => 'Last-mile delivery and distribution services',
                'icon' => 'package',
                'color' => '#ef4444',
                'sort_order' => 5,
                'is_active' => true,
                'show_on_homepage' => false,
            ],
        ];
        
        foreach ($categories as $category) {
            ServiceCategory::create([
                'uuid' => Str::uuid(),
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'icon' => $category['icon'],
                'color' => $category['color'],
                'sort_order' => $category['sort_order'],
                'is_active' => $category['is_active'],
                'show_on_homepage' => $category['show_on_homepage'],
            ]);
        }
    }
}