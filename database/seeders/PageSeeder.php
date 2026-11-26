<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\User;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Attribute ownership to the super admin if one exists
        $owner = User::where('role', 'super_admin')->first()
            ?? User::where('role', 'admin')->first();

        $pages = [
            [
                'slug'             => 'home',
                'name'             => 'Home Page',
                'title'            => 'Mercury Express Logistics - Home',
                'description'      => 'Welcome to Mercury Express Logistics - Your trusted logistics partner in Zambia',
                'meta_title'       => 'Mercury Express Logistics | Home',
                'meta_description' => 'Leading logistics and courier services in Zambia. Fast, reliable, and secure shipping nationwide and internationally.',
                'meta_keywords'    => 'logistics, courier, shipping, Zambia, Mercury Express, delivery',
                'is_published'     => true,
                'published_at'     => now(),
                'settings'         => [
                    'theme'  => 'default',
                    'layout' => 'full-width',
                ],
            ],
            [
                'slug'             => 'about-us',
                'name'             => 'About Us',
                'title'            => 'About Mercury Express Logistics',
                'description'      => 'Learn about our story, mission, and team',
                'meta_title'       => 'About Mercury Express Logistics',
                'meta_description' => 'Learn about Mercury Express Logistics - your trusted logistics partner in Zambia since 2010.',
                'meta_keywords'    => 'about, logistics, company, Zambia, mission, vision',
                'is_published'     => true,
                'published_at'     => now(),
                'settings'         => [
                    'theme'  => 'default',
                    'layout' => 'full-width',
                ],
            ],
            [
                'slug'             => 'services',
                'name'             => 'Our Services',
                'title'            => 'Our Logistics Services',
                'description'      => 'Comprehensive logistics solutions tailored to your needs',
                'meta_title'       => 'Logistics Services - Mercury Express',
                'meta_description' => 'Explore our comprehensive logistics services including express delivery, international shipping, and warehousing.',
                'meta_keywords'    => 'services, logistics, shipping, courier, freight',
                'is_published'     => true,
                'published_at'     => now(),
                'settings'         => [
                    'theme'  => 'default',
                    'layout' => 'full-width',
                ],
            ],
            [
                'slug'             => 'contact-us',
                'name'             => 'Contact Us',
                'title'            => 'Contact Mercury Express',
                'description'      => 'Get in touch with our team for quotes and support',
                'meta_title'       => 'Contact Mercury Express Logistics',
                'meta_description' => 'Contact us for quotes, inquiries, and support. We\'re here to help with all your logistics needs.',
                'meta_keywords'    => 'contact, support, quote, inquiries, logistics',
                'is_published'     => true,
                'published_at'     => now(),
                'settings'         => [
                    'theme'  => 'default',
                    'layout' => 'full-width',
                ],
            ],
            [
    'slug'             => 'teams',
    'name'             => 'Our Team',
    'title'            => 'Meet the Mercury Express Team',
    'description'      => 'Meet the people behind Mercury Express Logistics',
    'meta_title'       => 'Our Team | Mercury Express Logistics',
    'meta_description' => 'Get to know the dedicated team powering Mercury Express Logistics in Zambia.',
    'meta_keywords'    => 'team, staff, Mercury Express, logistics, Zambia',
    'is_published'     => true,
    'published_at'     => now(),
    'settings'         => [
        'theme'  => 'default',
        'layout' => 'full-width',
    ],
],
        ];

        foreach ($pages as $pageData) {
            // Only set the owner on create — don't overwrite manual reassignments
            $existing = Page::where('slug', $pageData['slug'])->first();

            if ($existing) {
                // Don't clobber edited content — just ensure published state
                $existing->update([
                    'is_published' => $pageData['is_published'],
                    'published_at' => $existing->published_at ?? now(),
                ]);
            } else {
                Page::create(array_merge($pageData, [
                    'created_by' => $owner?->id,
                    'updated_by' => $owner?->id,
                ]));
            }
        }

        $this->command->info('Pages seeded successfully (' . count($pages) . ' pages).');
    }
}