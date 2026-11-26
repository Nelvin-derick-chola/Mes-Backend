<?php

namespace Database\Seeders;

use App\Models\TeamCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeamCategorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding team categories...');

        $categories = [
            [
                'slug'             => 'executive-leadership',
                'name'             => 'Executive Leadership',
                'description'      => 'Strategic leadership team driving the vision and growth of Mercury Express Logistics',
                'order'            => 1,
                'is_active'        => true,
                'show_on_homepage' => true,
            ],
            [
                'slug'             => 'operations',
                'name'             => 'Operations',
                'description'      => 'The engine room of our logistics operations, ensuring seamless delivery services',
                'order'            => 2,
                'is_active'        => true,
                'show_on_homepage' => true,
            ],
            [
                'slug'             => 'finance-administration',
                'name'             => 'Finance & Administration',
                'description'      => 'Managing financial operations and administrative functions to support business growth',
                'order'            => 3,
                'is_active'        => true,
                'show_on_homepage' => false,
            ],
            [
                'slug'             => 'sales-marketing',
                'name'             => 'Sales & Marketing',
                'description'      => 'Driving business growth through strategic sales and marketing initiatives',
                'order'            => 4,
                'is_active'        => true,
                'show_on_homepage' => false,
            ],
            [
                'slug'             => 'customer-service',
                'name'             => 'Customer Service',
                'description'      => 'Dedicated to delivering exceptional customer experiences and support',
                'order'            => 5,
                'is_active'        => true,
                'show_on_homepage' => false,
            ],
            [
                'slug'             => 'human-resources',
                'name'             => 'Human Resources',
                'description'      => 'Nurturing talent and fostering a positive work culture across the organization',
                'order'            => 6,
                'is_active'        => true,
                'show_on_homepage' => false,
            ],
            [
                'slug'             => 'it-technology',
                'name'             => 'IT & Technology',
                'description'      => 'Leveraging technology to drive innovation and operational efficiency',
                'order'            => 7,
                'is_active'        => true,
                'show_on_homepage' => false,
            ],
        ];

        $created = 0;
        $updated = 0;

        foreach ($categories as $data) {
            $category = TeamCategory::firstOrNew(['slug' => $data['slug']]);
            $isNew    = ! $category->exists;

            // ⬇ If you have a HasUuid trait on the model, DELETE these 3 lines
            if ($isNew) {
                $category->uuid = (string) Str::uuid();
            }
            // ⬆ End of optional block

            $category->fill($data);
            $category->save();

            $isNew ? $created++ : $updated++;
        }

        $this->command->info(
            "Team categories seeded: {$created} created, {$updated} updated."
        );
    }
}