<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'name' => 'Home',
                'slug' => 'home',
                'title' => 'Welcome to Mercury Express',
                'meta_description' => 'Leading logistics and courier services in Zambia',
                'is_published' => true,  // ✅ Use is_published
            ],
            [
                'name' => 'About Us',
                'slug' => 'about-us',
                'title' => 'About Mercury Express Logistics',
                'meta_description' => 'Learn about our company and mission',
                'is_published' => true,
            ],
            [
                'name' => 'Services',
                'slug' => 'services',
                'title' => 'Our Services',
                'meta_description' => 'Comprehensive logistics solutions',
                'is_published' => true,
            ],
            [
                'name' => 'Contact Us',
                'slug' => 'contact-us',
                'title' => 'Contact Mercury Express',
                'meta_description' => 'Get in touch with our team',
                'is_published' => true,
            ],
            [
                'name' => 'FAQ',
                'slug' => 'faq',
                'title' => 'Frequently Asked Questions',
                'meta_description' => 'Common questions about our services',
                'is_published' => true,
            ],
        ];

        foreach ($pages as $pageData) {
            Page::create([
                'uuid' => Str::uuid(),
                'name' => $pageData['name'],
                'slug' => $pageData['slug'],
                'title' => $pageData['title'],
                'meta_description' => $pageData['meta_description'],
                'is_published' => $pageData['is_published'],
            ]);
        }

        $this->command->info('Pages seeded successfully!');
    }
}