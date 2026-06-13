<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SectionType;
use Illuminate\Support\Str;

class SectionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'key' => 'hero',
                'name' => 'Hero Section',
                'description' => 'Full-width hero section with title, subtitle, and CTA',
                'component' => 'HeroSection',
                'default_settings' => ['full_width' => true, 'overlay' => true],
                'allowed_fields' => ['title', 'subtitle', 'button_text', 'button_link', 'background_image'],
            ],
            [
                'key' => 'carousel',
                'name' => 'Carousel Section',
                'description' => 'Image carousel/slider section',
                'component' => 'CarouselSection',
                'default_settings' => ['autoplay' => true, 'interval' => 5000],
                'allowed_fields' => ['slides'],
            ],
            [
                'key' => 'grid',
                'name' => 'Grid Section',
                'description' => 'Content grid layout section',
                'component' => 'GridSection',
                'default_settings' => ['columns' => 3, 'gap' => 30],
                'allowed_fields' => ['title', 'subtitle', 'items'],
            ],
            [
                'key' => 'cta',
                'name' => 'Call to Action',
                'description' => 'Call to action section with buttons',
                'component' => 'CTASection',
                'default_settings' => ['alignment' => 'center'],
                'allowed_fields' => ['title', 'subtitle', 'button_text', 'button_link', 'secondary_button_text', 'secondary_button_link'],
            ],
            [
                'key' => 'stats',
                'name' => 'Statistics Section',
                'description' => 'Display statistics and numbers',
                'component' => 'StatsSection',
                'default_settings' => ['columns' => 4],
                'allowed_fields' => ['title', 'subtitle', 'stats'],
            ],
            [
                'key' => 'faq',
                'name' => 'FAQ Section',
                'description' => 'Frequently asked questions accordion',
                'component' => 'FAQSection',
                'default_settings' => ['open_first' => true],
                'allowed_fields' => ['title', 'subtitle', 'faqs'],
            ],
            [
                'key' => 'testimonials',
                'name' => 'Testimonials Section',
                'description' => 'Customer testimonials carousel',
                'component' => 'TestimonialsSection',
                'default_settings' => ['autoplay' => true, 'show_dots' => true],
                'allowed_fields' => ['title', 'subtitle', 'testimonials'],
            ],
            [
                'key' => 'contact',
                'name' => 'Contact Form',
                'description' => 'Contact form section',
                'component' => 'ContactSection',
                'default_settings' => ['show_map' => true],
                'allowed_fields' => ['title', 'subtitle', 'email', 'phone', 'address'],
            ],
        ];
        
        foreach ($types as $type) {
            SectionType::create([
                'uuid' => Str::uuid(),
                'key' => $type['key'],
                'name' => $type['name'],
                'description' => $type['description'],
                'component' => $type['component'],
                'default_settings' => $type['default_settings'],
                'allowed_fields' => $type['allowed_fields'],
                'is_active' => true,
            ]);
        }
    }
}