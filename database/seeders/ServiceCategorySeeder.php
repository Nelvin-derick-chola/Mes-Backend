<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding service categories...');

        $categories = [
            [
                'slug'             => 'air-freight',
                'name'             => 'Air Freight',
                'description'      => 'Fast and reliable air freight solutions for time-sensitive shipments',
                'icon'             => 'plane',
                'color'            => '#3b82f6',
                'sort_order'       => 1,
                'is_active'        => true,
                'show_on_homepage' => true,
                'meta_data'        => null,
            ],
            [
                'slug'             => 'ocean-freight',
                'name'             => 'Ocean Freight',
                'description'      => 'Cost-effective ocean freight for large volume shipments',
                'icon'             => 'ship',
                'color'            => '#06b6d4',
                'sort_order'       => 2,
                'is_active'        => true,
                'show_on_homepage' => true,
                'meta_data'        => null,
            ],
            [
                'slug'             => 'road-freight',
                'name'             => 'Road Freight',
                'description'      => 'Nationwide road transport with modern fleet',
                'icon'             => 'truck',
                'color'            => '#22c55e',
                'sort_order'       => 3,
                'is_active'        => true,
                'show_on_homepage' => true,
                'meta_data'        => null,
            ],
            [
                'slug'             => 'warehousing',
                'name'             => 'Warehousing',
                'description'      => 'Secure storage and inventory management',
                'icon'             => 'warehouse',
                'color'            => '#f59e0b',
                'sort_order'       => 4,
                'is_active'        => true,
                'show_on_homepage' => false,
                'meta_data'        => null,
            ],
            [
                'slug'             => 'distribution',
                'name'             => 'Distribution',
                'description'      => 'Last-mile delivery and distribution services',
                'icon'             => 'package',
                'color'            => '#ef4444',
                'sort_order'       => 5,
                'is_active'        => true,
                'show_on_homepage' => false,
                'meta_data'        => null,
            ],
        ];

        foreach ($categories as $data) {
            $category = ServiceCategory::firstOrNew(['slug' => $data['slug']]);

            if (! $category->exists) {
                $category->uuid = (string) Str::uuid();
            }

            $category->fill($data);
            $category->save();
        }

        $this->command->info('Service categories seeded successfully: ' . count($categories) . ' categories.');
    }
}