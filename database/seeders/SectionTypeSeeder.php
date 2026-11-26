<?php

namespace Database\Seeders;

use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SectionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding section types...');

        $types = array_merge(
            $this->homePageTypes(),
            $this->aboutPageTypes(),
            $this->servicesPageTypes(),
            $this->contactPageTypes(),
        );

        foreach ($types as $data) {
            $type = SectionType::firstOrNew(['key' => $data['key']]);

            if (! $type->exists) {
                $type->uuid = (string) Str::uuid();
            }

            $type->fill([
                'key'         => $data['key'],
                'name'        => $data['name'],
                'description' => $data['description'],
                'icon'        => $data['icon'],
                'fields'      => $data['fields']      ?? [],
                'settings'    => $data['settings']    ?? [],
                'item_fields' => $data['item_fields'] ?? [],
                'is_active'   => true,
            ]);

            $type->save();
        }

        $this->command->info('Section types seeded successfully: ' . count($types) . ' types.');
    }

    // ─────────────────────────────────────────────────────────
    // Home page section types
    // ─────────────────────────────────────────────────────────

    private function homePageTypes(): array
    {
        return [
            [
                'key'         => 'hero',
                'name'        => 'Hero',
                'description' => 'Hero carousel section with slides',
                'icon'        => 'home',
                'fields'      => [
                    'slides'              => 'array',
                    'cta_text'            => 'string',
                    'cta_link'            => 'string',
                    'cta_secondary_text'  => 'string',
                    'cta_secondary_link'  => 'string',
                ],
                'settings'    => [
                    'autoplay'       => 'boolean',
                    'autoplay_speed' => 'integer',
                    'overlay'        => 'string',
                    'height'         => 'string',
                ],
            ],
            [
                'key'         => 'who-we-are',
                'name'        => 'Who We Are',
                'description' => 'About the company section with image and description',
                'icon'        => 'user',
                'fields'      => [
                    'section_label' => 'string',
                    'title'         => 'string',
                    'description'   => 'array',
                    'image'         => 'string',
                    'image_alt'     => 'string',
                    'cta_text'      => 'string',
                    'cta_link'      => 'string',
                    'caption'       => 'string',
                ],
                'settings'    => [
                    'layout'         => 'string',
                    'image_position' => 'string',
                    'background'     => 'string',
                ],
            ],
            [
                'key'         => 'services',
                'name'        => 'Services',
                'description' => 'Services carousel/grid section with individual items',
                'icon'        => 'package',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                ],
                'settings'    => [
                    'autoplay'       => 'boolean',
                    'autoplay_speed' => 'integer',
                    'layout'         => 'string',
                    'background'     => 'string',
                ],
                'item_fields' => [
                    'name'     => 'string',
                    'value'    => 'string',
                    'settings' => [
                        'image'     => 'string',
                        'slug'      => 'string',
                        'icon'      => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key'         => 'stats',
                'name'        => 'Stats',
                'description' => 'Statistics section with individual stat items',
                'icon'        => 'bar-chart',
                'fields'      => [
                    'title'                => 'string',
                    'description'          => 'string',
                    'image'                => 'string',
                    'image_alt'            => 'string',
                    'primary_cta_text'     => 'string',
                    'primary_cta_link'     => 'string',
                    'secondary_cta_text'   => 'string',
                    'secondary_cta_link'   => 'string',
                ],
                'settings'    => [
                    'layout'         => 'string',
                    'image_position' => 'string',
                    'background'     => 'string',
                ],
                'item_fields' => [
                    'name'     => 'string',
                    'value'    => 'string',
                    'settings' => [
                        'number'    => 'string',
                        'label'     => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key'         => 'mobile-app',
                'name'        => 'Mobile App',
                'description' => 'Mobile app promotion section with individual feature items',
                'icon'        => 'smartphone',
                'fields'      => [
                    'title'           => 'string',
                    'title_highlight' => 'string',
                    'google_play_url' => 'string',
                    'app_store_url'   => 'string',
                    'app_image'       => 'string',
                    'app_image_alt'   => 'string',
                ],
                'settings'    => [
                    'layout'         => 'string',
                    'image_position' => 'string',
                    'background'     => 'string',
                ],
                'item_fields' => [
                    'name'     => 'string',
                    'value'    => 'string',
                    'settings' => [
                        'icon'        => 'string',
                        'title'       => 'string',
                        'description' => 'string',
                        'is_active'   => 'boolean',
                    ],
                ],
            ],
            [
                'key'         => 'testimonials',
                'name'        => 'Testimonials',
                'description' => 'Customer testimonials section (data comes from testimonials API)',
                'icon'        => 'star',
                'fields'      => [
                    'section_label' => 'string',
                    'title'         => 'string',
                    'subtitle'      => 'string',
                ],
                'settings'    => [
                    'autoplay'       => 'boolean',
                    'autoplay_speed' => 'integer',
                    'layout'         => 'string',
                    'background'     => 'string',
                    'source'         => 'string',
                    'max_items'      => 'integer',
                ],
            ],
            [
                'key'         => 'faq',
                'name'        => 'FAQ',
                'description' => 'Frequently asked questions section with individual FAQ items',
                'icon'        => 'help-circle',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                    'icon'     => 'string',
                ],
                'settings'    => [
                    'layout'       => 'string',
                    'background'   => 'string',
                    'default_open' => 'boolean',
                ],
                'item_fields' => [
                    'name'     => 'string',
                    'value'    => 'string',
                    'settings' => [
                        'question'  => 'string',
                        'answer'    => 'string',
                        'is_active' => 'boolean',
                    ],
                ],
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────
    // About page section types
    // ─────────────────────────────────────────────────────────

    private function aboutPageTypes(): array
    {
        return [
            [
                'key'         => 'about-hero',
                'name'        => 'About Hero',
                'description' => 'Hero section for About Us page with breadcrumb and feature tags',
                'icon'        => 'book-open',
                'fields'      => [
                    'breadcrumb'   => 'array',
                    'slides'       => 'array',
                    'feature_tags' => 'array',
                ],
                'settings'    => [
                    'layout'  => 'string',
                    'overlay' => 'string',
                    'height'  => 'string',
                ],
            ],
            [
                'key'         => 'mission-vision',
                'name'        => 'Mission & Vision',
                'description' => 'Mission and Vision section with cards',
                'icon'        => 'target',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                    'mission'  => 'string',
                    'vision'   => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'core-values',
                'name'        => 'Core Values',
                'description' => 'Core values section with grid of values',
                'icon'        => 'gem',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                    'values'   => 'array',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'company-history',
                'name'        => 'Company History',
                'description' => 'Company history timeline section',
                'icon'        => 'scroll',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                    'history'  => 'array',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'company-story',
                'name'        => 'Company Story',
                'description' => 'Company story section with rich content',
                'icon'        => 'book-open',
                'fields'      => [
                    'title'           => 'string',
                    'first_paragraph' => 'string',
                    'paragraphs'      => 'array',
                    'quote_icon'      => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'team',
                'name'        => 'Team',
                'description' => 'Team members section',
                'icon'        => 'users',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'logos',
                'name'        => 'Logos/Partners',
                'description' => 'Partner logos section',
                'icon'        => 'handshake',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                    'logos'    => 'array',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────
    // Services page section types
    // ─────────────────────────────────────────────────────────

    private function servicesPageTypes(): array
    {
        return [
            [
                'key'         => 'services-hero',
                'name'        => 'Services Hero',
                'description' => 'Hero section for Services page with stats',
                'icon'        => 'package',
                'fields'      => [
                    'breadcrumb' => 'array',
                    'title'      => 'string',
                    'highlight'  => 'string',
                    'subtitle'   => 'string',
                    'stats'      => 'array',
                ],
                'settings'    => [
                    'layout'  => 'string',
                    'overlay' => 'string',
                    'height'  => 'string',
                ],
            ],
            [
                'key'         => 'logistics-services',
                'name'        => 'Logistics Services',
                'description' => 'Main logistics services grid with images and features',
                'icon'        => 'truck',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
                'item_fields' => [
                    'name'     => 'string',
                    'value'    => 'string',
                    'settings' => [
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key'         => 'express-services',
                'name'        => 'Express Services',
                'description' => 'Express services section (Export, Import, Domestic)',
                'icon'        => 'zap',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
                'item_fields' => [
                    'name'     => 'string',
                    'value'    => 'string',
                    'settings' => [
                        'is_active' => 'boolean',
                    ],
                ],
            ],
            [
                'key'         => 'customs-locations',
                'name'        => 'Customs Locations',
                'description' => 'Customs clearance locations section',
                'icon'        => 'map-pin',
                'fields'      => [
                    'title'        => 'string',
                    'border_posts' => 'array',
                    'airports'     => 'array',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'services-cta',
                'name'        => 'Services CTA',
                'description' => 'Call to action section for Services page',
                'icon'        => 'rocket',
                'fields'      => [
                    'title'            => 'string',
                    'subtitle'         => 'string',
                    'cta_text'         => 'string',
                    'cta_link'         => 'string',
                    'background_image' => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
        ];
    }

    // ─────────────────────────────────────────────────────────
    // Contact page section types
    // ─────────────────────────────────────────────────────────

    private function contactPageTypes(): array
    {
        return [
            [
                'key'         => 'contact-hero',
                'name'        => 'Contact Hero',
                'description' => 'Hero section for Contact Us page',
                'icon'        => 'phone',
                'fields'      => [
                    'title'    => 'string',
                    'subtitle' => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'contact-info',
                'name'        => 'Contact Information',
                'description' => 'Contact information section with address, phone, email, and map',
                'icon'        => 'map-pin',
                'fields'      => [
                    'email'   => 'string',
                    'phone'   => 'string',
                    'address' => 'string',
                    'map_url' => 'string',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
            [
                'key'         => 'contact-form',
                'name'        => 'Contact Form',
                'description' => 'Contact form section with form fields',
                'icon'        => 'edit',
                'fields'      => [
                    'title'       => 'string',
                    'subtitle'    => 'string',
                    'form_fields' => 'array',
                ],
                'settings'    => [
                    'layout'     => 'string',
                    'background' => 'string',
                ],
            ],
        ];
    }
}