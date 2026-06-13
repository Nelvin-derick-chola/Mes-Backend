<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PageTemplate;
use Illuminate\Support\Str;

class PageTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Default Template',
                'slug' => 'default',
                'description' => 'Standard page template with full-width layout',
                'settings' => ['layout' => 'full-width', 'container' => true],
            ],
            [
                'name' => 'Landing Page',
                'slug' => 'landing',
                'description' => 'Marketing landing page template',
                'settings' => ['layout' => 'full-width', 'container' => false],
            ],
            [
                'name' => 'With Sidebar',
                'slug' => 'with-sidebar',
                'description' => 'Page template with right sidebar',
                'settings' => ['layout' => 'with-sidebar', 'sidebar_position' => 'right'],
            ],
        ];
        
        foreach ($templates as $template) {
            PageTemplate::create([
                'uuid' => Str::uuid(),
                'name' => $template['name'],
                'slug' => $template['slug'],
                'description' => $template['description'],
                'settings' => $template['settings'],
                'is_active' => true,
            ]);
        }
    }
}