<?php

namespace Database\Seeders;

use App\Models\SectionType;
use Illuminate\Database\Seeder;

class SectionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            // Home Page Sections
            [
                'key' => 'hero',
                'name' => 'Hero',
                'description' => 'Hero carousel section with slides',
                'icon' => '🏠',
                'fields' => [
                    'slides' => 'array',
                ],
                'settings' => [
                    'autoplay' => 'boolean',
                    'autoplay_speed' => 'integer',
                    'overlay' => 'string',
                    'height' => 'string',
                ],
            ],
            [
                'key' => 'who-we-are',
                'name' => 'Who We Are',
                'description' => 'About the company section with image and description',
                'icon' => '👤',
                'fields' => [
                    'section_label' => 'string',
                    'title' => 'string',
                    'description' => 'array',
                    'image' => 'string',
                    'image_alt' => 'string',
                    'cta_text' => 'string',
                    'cta_link' => 'string',
                    'caption' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'image_position' => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key' => 'services',
                'name' => 'Services',
                'description' => 'Services carousel/grid section with individual items',
                'icon' => '📦',
                'fields' => [
                    'title' => 'string',
                    'subtitle' => 'string',
                ],
                'settings' => [
                    'autoplay' => 'boolean',
                    'autoplay_speed' => 'integer',
                    'layout' => 'string',
                    'background' => 'string',
                ],
                'item_fields' => [
                    'name' => 'string',
                    'value' => 'string',
                    'settings' => [
                        'image' => 'string',
                        'slug' => 'string',
                        'icon' => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key' => 'stats',
                'name' => 'Stats',
                'description' => 'Statistics section with individual stat items',
                'icon' => '📊',
                'fields' => [
                    'title' => 'string',
                    'description' => 'string',
                    'image' => 'string',
                    'image_alt' => 'string',
                    'primary_cta_text' => 'string',
                    'primary_cta_link' => 'string',
                    'secondary_cta_text' => 'string',
                    'secondary_cta_link' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'image_position' => 'string',
                    'background' => 'string',
                ],
                'item_fields' => [
                    'name' => 'string',
                    'value' => 'string',
                    'settings' => [
                        'number' => 'string',
                        'label' => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key' => 'mobile-app',
                'name' => 'Mobile App',
                'description' => 'Mobile app promotion section with individual feature items',
                'icon' => '📱',
                'fields' => [
                    'title' => 'string',
                    'title_highlight' => 'string',
                    'google_play_url' => 'string',
                    'app_store_url' => 'string',
                    'app_image' => 'string',
                    'app_image_alt' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'image_position' => 'string',
                    'background' => 'string',
                ],
                'item_fields' => [
                    'name' => 'string',
                    'value' => 'string',
                    'settings' => [
                        'icon' => 'string',
                        'title' => 'string',
                        'description' => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key' => 'testimonials',
                'name' => 'Testimonials',
                'description' => 'Customer testimonials section (data comes from testimonials API)',
                'icon' => '⭐',
                'fields' => [
                    'section_label' => 'string',
                    'title' => 'string',
                    'subtitle' => 'string',
                ],
                'settings' => [
                    'autoplay' => 'boolean',
                    'autoplay_speed' => 'integer',
                    'layout' => 'string',
                    'background' => 'string',
                    'source' => 'string',
                    'max_items' => 'integer',
                ],
            ],
            [
                'key' => 'faq',
                'name' => 'FAQ',
                'description' => 'Frequently asked questions section with individual FAQ items',
                'icon' => '❓',
                'fields' => [
                    'title' => 'string',
                    'subtitle' => 'string',
                    'icon' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                    'default_open' => 'boolean',
                ],
                'item_fields' => [
                    'name' => 'string',
                    'value' => 'string',
                    'settings' => [
                        'question' => 'string',
                        'answer' => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            // Other Page Sections (For other pages)
            [
                'key' => 'mission-vision',
                'name' => 'Mission & Vision',
                'description' => 'Mission and vision section',
                'icon' => '🎯',
                'fields' => [
                    'mission' => 'string',
                    'vision' => 'string',
                    'values' => 'array',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key' => 'team',
                'name' => 'Team',
                'description' => 'Team members section',
                'icon' => '👥',
                'fields' => [
                    'title' => 'string',
                    'subtitle' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key' => 'logos',
                'name' => 'Logos/Partners',
                'description' => 'Partner logos section',
                'icon' => '🤝',
                'fields' => [
                    'title' => 'string',
                    'subtitle' => 'string',
                    'logos' => 'array',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key' => 'contact-info',
                'name' => 'Contact Information',
                'description' => 'Contact information section',
                'icon' => '📞',
                'fields' => [
                    'address' => 'string',
                    'phone' => 'string',
                    'email' => 'string',
                    'hours' => 'string',
                    'map_url' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key' => 'contact-form',
                'name' => 'Contact Form',
                'description' => 'Contact form section',
                'icon' => '📝',
                'fields' => [
                    'title' => 'string',
                    'subtitle' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key' => 'cta',
                'name' => 'Call to Action',
                'description' => 'Call to action section',
                'icon' => '🚀',
                'fields' => [
                    'title' => 'string',
                    'subtitle' => 'string',
                    'cta_text' => 'string',
                    'cta_link' => 'string',
                    'background_image' => 'string',
                ],
                'settings' => [
                    'layout' => 'string',
                    'background' => 'string',
                ],
            ],
        ];

        foreach ($types as $typeData) {
            SectionType::updateOrCreate(
                ['key' => $typeData['key']],
                [
                    'name' => $typeData['name'],
                    'description' => $typeData['description'],
                    'icon' => $typeData['icon'],
                    'fields' => json_encode($typeData['fields'] ?? []),
                    'settings' => json_encode($typeData['settings'] ?? []),
                    'item_fields' => json_encode($typeData['item_fields'] ?? []),
                ]
            );
        }

        $this->command->info('✅ Section types seeded successfully!');
    }
}