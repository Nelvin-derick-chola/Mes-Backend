<?php

namespace Database\Seeders;

use App\Models\PageTemplate;
use Illuminate\Database\Seeder;

class PageTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'slug'        => 'default',
                'name'        => 'Default Template',
                'description' => 'Standard page template with full-width layout',
                'settings'    => [
                    'layout'    => 'full-width',
                    'container' => true,
                ],
                'is_active'   => true,
            ],
            [
                'slug'        => 'landing',
                'name'        => 'Landing Page',
                'description' => 'Marketing landing page template',
                'settings'    => [
                    'layout'    => 'full-width',
                    'container' => false,
                ],
                'is_active'   => true,
            ],
            [
                'slug'        => 'with-sidebar',
                'name'        => 'With Sidebar',
                'description' => 'Page template with right sidebar',
                'settings'    => [
                    'layout'           => 'with-sidebar',
                    'sidebar_position' => 'right',
                ],
                'is_active'   => true,
            ],
        ];

        foreach ($templates as $template) {
            PageTemplate::updateOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }

        $this->command->info('Page templates seeded successfully (' . count($templates) . ' templates).');
    }
}