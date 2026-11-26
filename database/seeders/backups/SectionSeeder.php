<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SectionType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        // Get pages
        $homePage = Page::where('slug', 'home')->first();
        $aboutPage = Page::where('slug', 'about-us')->first();
        $servicesPage = Page::where('slug', 'services')->first();
        $contactPage = Page::where('slug', 'contact-us')->first();

        // Get section types by key
        $getTypeId = function($key) {
            $type = SectionType::where('key', $key)->first();
            return $type ? $type->id : null;
        };

        $heroTypeId = $getTypeId('hero');
        $featuresTypeId = $getTypeId('features');
        $statsTypeId = $getTypeId('stats');
        $missionVisionTypeId = $getTypeId('mission-vision');
        $teamTypeId = $getTypeId('team');
        $servicesGridTypeId = $getTypeId('services-grid');
        $ctaTypeId = $getTypeId('cta');
        $contactInfoTypeId = $getTypeId('contact-info');
        $contactFormTypeId = $getTypeId('contact-form');
        $testimonialsTypeId = $getTypeId('testimonials');
        $faqTypeId = $getTypeId('faq');
        $logosTypeId = $getTypeId('logos');

        // ============================================
        // HOME PAGE SECTIONS
        // ============================================
        if ($homePage) {
            // 1. Hero Section
            if ($heroTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $homePage->id,
                    'section_type_id' => $heroTypeId,
                    'key' => 'hero',
                    'name' => 'Hero Section',
                    'type' => 'hero',
                    'order' => 1,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'overlay' => 'dark',
                        'height' => '100vh',
                    ]),
                    'content' => json_encode([
                        'title' => 'Mercury Express Logistics',
                        'subtitle' => 'Your Trusted Logistics Partner in Zambia',
                        'description' => 'Connecting Zambia to the world with reliable, secure, and efficient logistics solutions.',
                        'cta_text' => 'Get a Quote',
                        'cta_link' => '/quote',
                        'cta_secondary_text' => 'Track Shipment',
                        'cta_secondary_link' => '/track',
                        'background_image' => '/images/hero-bg.jpg',
                    ]),
                ]);
            }

            // 2. Features Section
            if ($featuresTypeId) {
                $featuresSection = Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $homePage->id,
                    'section_type_id' => $featuresTypeId,
                    'key' => 'features',
                    'name' => 'Features Section',
                    'type' => 'features',
                    'order' => 2,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'grid-3',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'title' => 'Why Choose Mercury Express',
                        'subtitle' => 'We deliver excellence in every shipment',
                    ]),
                ]);

                $features = [
                    ['icon' => '🚚', 'title' => 'Fast Delivery', 'description' => 'Same-day and next-day delivery options across Zambia.'],
                    ['icon' => '🛡️', 'title' => 'Secure Shipping', 'description' => 'Fully insured shipments with real-time tracking.'],
                    ['icon' => '🌍', 'title' => 'Global Reach', 'description' => 'International shipping to over 200 countries worldwide.'],
                    ['icon' => '💬', 'title' => '24/7 Support', 'description' => 'Dedicated customer support available round the clock.'],
                    ['icon' => '📦', 'title' => 'Warehousing', 'description' => 'Secure storage solutions for businesses of all sizes.'],
                    ['icon' => '⚡', 'title' => 'Express Services', 'description' => 'Priority handling for time-sensitive shipments.'],
                ];

                foreach ($features as $index => $feature) {
                    SectionItem::create([
                        'uuid' => Str::uuid(),
                        'section_id' => $featuresSection->id,
                        'key' => 'feature_' . ($index + 1),
                        'name' => $feature['title'],
                        'type' => 'feature',
                        'order' => $index + 1,
                        'value' => $feature['description'],
                        'settings' => json_encode([
                            'icon' => $feature['icon'],
                            'title' => $feature['title'],
                            'description' => $feature['description'],
                            'is_active' => true,
                        ]),
                    ]);
                }
            }

            // 3. Stats Section
            if ($statsTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $homePage->id,
                    'section_type_id' => $statsTypeId,
                    'key' => 'stats',
                    'name' => 'Stats Section',
                    'type' => 'stats',
                    'order' => 3,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'grid-4',
                        'background' => 'dark',
                    ]),
                    'content' => json_encode([
                        'stats' => [
                            ['number' => '500+', 'label' => 'Happy Clients'],
                            ['number' => '10,000+', 'label' => 'Parcels Delivered'],
                            ['number' => '50+', 'label' => 'Cities Covered'],
                            ['number' => '98%', 'label' => 'On-Time Delivery'],
                        ],
                    ]),
                ]);
            }

            // 4. Testimonials Section (Homepage)
            if ($testimonialsTypeId) {
                $testimonialsSection = Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $homePage->id,
                    'section_type_id' => $testimonialsTypeId,
                    'key' => 'testimonials',
                    'name' => 'Testimonials Section',
                    'type' => 'testimonials',
                    'order' => 4,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'slider',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'title' => 'What Our Clients Say',
                        'subtitle' => 'Real stories from real customers',
                    ]),
                ]);

                $testimonials = [
                    ['name' => 'John Mulenga', 'position' => 'CEO, Zambia Traders', 'content' => 'Mercury Express has transformed our logistics operations. Reliable and efficient!', 'rating' => 5],
                    ['name' => 'Sarah Banda', 'position' => 'Operations Manager', 'content' => 'The best courier service in Zambia. Always on time and very professional.', 'rating' => 5],
                    ['name' => 'Michael Phiri', 'position' => 'Small Business Owner', 'content' => 'Affordable rates and excellent customer service. Highly recommended!', 'rating' => 4],
                ];

                foreach ($testimonials as $index => $testimonial) {
                    SectionItem::create([
                        'uuid' => Str::uuid(),
                        'section_id' => $testimonialsSection->id,
                        'key' => 'testimonial_' . ($index + 1),
                        'name' => $testimonial['name'],
                        'type' => 'testimonial',
                        'order' => $index + 1,
                        'value' => $testimonial['content'],
                        'settings' => json_encode([
                            'name' => $testimonial['name'],
                            'position' => $testimonial['position'],
                            'content' => $testimonial['content'],
                            'rating' => $testimonial['rating'],
                            'avatar' => null,
                            'is_active' => true,
                        ]),
                    ]);
                }
            }

            // 5. Call to Action Section
            if ($ctaTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $homePage->id,
                    'section_type_id' => $ctaTypeId,
                    'key' => 'cta',
                    'name' => 'Call to Action',
                    'type' => 'cta',
                    'order' => 5,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'background' => 'gradient',
                    ]),
                    'content' => json_encode([
                        'title' => 'Ready to Ship?',
                        'subtitle' => 'Get a free quote today',
                        'cta_text' => 'Contact Us Now',
                        'cta_link' => '/contact-us',
                        'background_image' => '/images/cta-bg.jpg',
                    ]),
                ]);
            }
        }

        // ============================================
        // ABOUT PAGE SECTIONS
        // ============================================
        if ($aboutPage) {
            // 1. Hero Section
            if ($heroTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $aboutPage->id,
                    'section_type_id' => $heroTypeId,
                    'key' => 'about-hero',
                    'name' => 'About Hero',
                    'type' => 'hero',
                    'order' => 1,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'overlay' => 'dark',
                        'height' => '60vh',
                    ]),
                    'content' => json_encode([
                        'title' => 'About Mercury Express Logistics',
                        'subtitle' => 'Your Trusted Logistics Partner Since 2010',
                        'description' => 'We are a leading logistics and courier company in Zambia, committed to delivering excellence in every shipment.',
                    ]),
                ]);
            }

            // 2. Mission & Vision
            if ($missionVisionTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $aboutPage->id,
                    'section_type_id' => $missionVisionTypeId,
                    'key' => 'mission-vision',
                    'name' => 'Mission & Vision',
                    'type' => 'mission-vision',
                    'order' => 2,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'split-2',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'mission' => 'To deliver innovative and reliable logistics solutions that exceed customer expectations.',
                        'vision' => 'To be the preferred logistics partner in Africa, recognized for excellence, reliability, and innovation.',
                        'values' => [
                            ['title' => 'Integrity', 'description' => 'We act with honesty and transparency in all our dealings.', 'icon' => '🤝'],
                            ['title' => 'Excellence', 'description' => 'We strive for the highest quality in everything we do.', 'icon' => '⭐'],
                            ['title' => 'Innovation', 'description' => 'We embrace technology to continuously improve our services.', 'icon' => '💡'],
                            ['title' => 'Customer Focus', 'description' => 'We put our customers at the heart of everything we do.', 'icon' => '❤️'],
                            ['title' => 'Reliability', 'description' => 'We deliver on our promises, every time.', 'icon' => '✅'],
                            ['title' => 'Teamwork', 'description' => 'We work together to achieve great results.', 'icon' => '🤝'],
                        ],
                    ]),
                ]);
            }

            // 3. Our Team
            if ($teamTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $aboutPage->id,
                    'section_type_id' => $teamTypeId,
                    'key' => 'team',
                    'name' => 'Our Team',
                    'type' => 'team',
                    'order' => 3,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'grid-4',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'title' => 'Meet Our Leadership Team',
                        'subtitle' => 'Dedicated professionals committed to your success',
                    ]),
                ]);
            }

            // 4. Our Partners / Logos
            if ($logosTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $aboutPage->id,
                    'section_type_id' => $logosTypeId,
                    'key' => 'partners',
                    'name' => 'Our Partners',
                    'type' => 'logos',
                    'order' => 4,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'grid-6',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'title' => 'Our Trusted Partners',
                        'subtitle' => 'Working with the best in the industry',
                        'logos' => [
                            ['name' => 'Partner 1', 'image' => '/images/partners/partner-1.png'],
                            ['name' => 'Partner 2', 'image' => '/images/partners/partner-2.png'],
                            ['name' => 'Partner 3', 'image' => '/images/partners/partner-3.png'],
                            ['name' => 'Partner 4', 'image' => '/images/partners/partner-4.png'],
                            ['name' => 'Partner 5', 'image' => '/images/partners/partner-5.png'],
                            ['name' => 'Partner 6', 'image' => '/images/partners/partner-6.png'],
                        ],
                    ]),
                ]);
            }
        }

        // ============================================
        // SERVICES PAGE SECTIONS
        // ============================================
        if ($servicesPage) {
            // 1. Hero Section
            if ($heroTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $servicesPage->id,
                    'section_type_id' => $heroTypeId,
                    'key' => 'services-hero',
                    'name' => 'Services Hero',
                    'type' => 'hero',
                    'order' => 1,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'overlay' => 'dark',
                        'height' => '60vh',
                    ]),
                    'content' => json_encode([
                        'title' => 'Our Services',
                        'subtitle' => 'Comprehensive Logistics Solutions',
                        'description' => 'From domestic courier to international freight, we offer a full range of logistics services tailored to your needs.',
                    ]),
                ]);
            }

            // 2. Services Grid
            if ($servicesGridTypeId) {
                $servicesGridSection = Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $servicesPage->id,
                    'section_type_id' => $servicesGridTypeId,
                    'key' => 'services-grid',
                    'name' => 'Services Grid',
                    'type' => 'services-grid',
                    'order' => 2,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'grid-3',
                        'background' => 'light',
                        'show_icons' => true,
                    ]),
                    'content' => json_encode([
                        'title' => 'What We Offer',
                        'subtitle' => 'Tailored solutions for your logistics needs',
                    ]),
                ]);

                $services = [
                    ['title' => 'Express Delivery', 'description' => 'Same-day and next-day delivery across Zambia.', 'icon' => '🚀'],
                    ['title' => 'International Shipping', 'description' => 'Global shipping to over 200 countries.', 'icon' => '🌍'],
                    ['title' => 'Warehousing', 'description' => 'Secure storage and inventory management.', 'icon' => '🏠'],
                    ['title' => 'Freight Forwarding', 'description' => 'Air and sea freight solutions.', 'icon' => '📦'],
                    ['title' => 'Customs Clearance', 'description' => 'Expert handling of customs documentation.', 'icon' => '📄'],
                    ['title' => 'Supply Chain Management', 'description' => 'End-to-end supply chain solutions.', 'icon' => '⚙️'],
                ];

                foreach ($services as $index => $service) {
                    SectionItem::create([
                        'uuid' => Str::uuid(),
                        'section_id' => $servicesGridSection->id,
                        'key' => 'service_' . ($index + 1),
                        'name' => $service['title'],
                        'type' => 'service',
                        'order' => $index + 1,
                        'value' => $service['description'],
                        'settings' => json_encode([
                            'title' => $service['title'],
                            'description' => $service['description'],
                            'icon' => $service['icon'],
                            'is_active' => true,
                        ]),
                    ]);
                }
            }

            // 3. Features Section
            if ($featuresTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $servicesPage->id,
                    'section_type_id' => $featuresTypeId,
                    'key' => 'why-choose-us',
                    'name' => 'Why Choose Us',
                    'type' => 'features',
                    'order' => 3,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'grid-4',
                        'background' => 'dark',
                    ]),
                    'content' => json_encode([
                        'title' => 'Why Choose Mercury Express',
                        'subtitle' => 'We deliver reliability, speed, and peace of mind',
                    ]),
                ]);
            }

            // 4. Call to Action
            if ($ctaTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $servicesPage->id,
                    'section_type_id' => $ctaTypeId,
                    'key' => 'services-cta',
                    'name' => 'Services CTA',
                    'type' => 'cta',
                    'order' => 4,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'background' => 'gradient',
                    ]),
                    'content' => json_encode([
                        'title' => 'Ready to Get Started?',
                        'subtitle' => 'Contact us for a free quote',
                        'cta_text' => 'Request a Quote',
                        'cta_link' => '/contact-us',
                    ]),
                ]);
            }
        }

        // ============================================
        // CONTACT PAGE SECTIONS
        // ============================================
        if ($contactPage) {
            // 1. Hero Section
            if ($heroTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $contactPage->id,
                    'section_type_id' => $heroTypeId,
                    'key' => 'contact-hero',
                    'name' => 'Contact Hero',
                    'type' => 'hero',
                    'order' => 1,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'overlay' => 'dark',
                        'height' => '40vh',
                    ]),
                    'content' => json_encode([
                        'title' => 'Contact Us',
                        'subtitle' => 'We\'d Love to Hear From You',
                        'description' => 'Have questions or need a quote? Reach out to our team today.',
                    ]),
                ]);
            }

            // 2. Contact Information
            if ($contactInfoTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $contactPage->id,
                    'section_type_id' => $contactInfoTypeId,
                    'key' => 'contact-info',
                    'name' => 'Contact Information',
                    'type' => 'contact-info',
                    'order' => 2,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'split-2',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'address' => 'Plot 6392 Dundudza Chididza Road, Longacres, Lusaka, Zambia',
                        'phone' => '+260 971 269 390',
                        'email' => 'enquiries@mercury.co.zm',
                        'hours' => 'Monday - Friday: 07:45 AM - 17:15 PM',
                        'map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3846.8074485618!2d28.3227!3d-15.3875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19408b3c9c9c9c9c%3A0x9c9c9c9c9c9c9c9c!2sLongacres%2C%20Lusaka!5e0!3m2!1sen!2szm!4v1620000000000',
                    ]),
                ]);
            }

            // 3. Contact Form
            if ($contactFormTypeId) {
                Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $contactPage->id,
                    'section_type_id' => $contactFormTypeId,
                    'key' => 'contact-form',
                    'name' => 'Contact Form',
                    'type' => 'contact-form',
                    'order' => 3,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'full-width',
                        'background' => 'white',
                    ]),
                    'content' => json_encode([
                        'title' => 'Send Us a Message',
                        'subtitle' => 'We\'ll get back to you within 24 hours',
                    ]),
                ]);
            }

            // 4. FAQ Section (Contact page)
            if ($faqTypeId) {
                $faqSection = Section::create([
                    'uuid' => Str::uuid(),
                    'page_id' => $contactPage->id,
                    'section_type_id' => $faqTypeId,
                    'key' => 'faq',
                    'name' => 'Frequently Asked Questions',
                    'type' => 'faq',
                    'order' => 4,
                    'is_active' => true,
                    'settings' => json_encode([
                        'layout' => 'accordion',
                        'background' => 'light',
                    ]),
                    'content' => json_encode([
                        'title' => 'Frequently Asked Questions',
                        'subtitle' => 'Find answers to common questions',
                    ]),
                ]);

                $faqs = [
                    ['question' => 'How long does delivery take?', 'answer' => 'Delivery times vary by location. Domestic deliveries typically take 1-3 business days. International deliveries take 3-7 business days.'],
                    ['question' => 'Do you offer international shipping?', 'answer' => 'Yes, we offer international shipping to over 200 countries worldwide with competitive rates.'],
                    ['question' => 'How can I track my shipment?', 'answer' => 'You can track your shipment using your waybill number on our tracking page.'],
                    ['question' => 'What payment methods do you accept?', 'answer' => 'We accept bank transfers, mobile money (MTN, Airtel), and cash payments.'],
                    ['question' => 'Do you offer insurance for shipments?', 'answer' => 'Yes, we offer comprehensive insurance coverage for all shipments to protect your valuable items.'],
                ];

                foreach ($faqs as $index => $faq) {
                    SectionItem::create([
                        'uuid' => Str::uuid(),
                        'section_id' => $faqSection->id,
                        'key' => 'faq_' . ($index + 1),
                        'name' => 'FAQ ' . ($index + 1),
                        'type' => 'faq',
                        'order' => $index + 1,
                        'value' => $faq['answer'],
                        'settings' => json_encode([
                            'question' => $faq['question'],
                            'answer' => $faq['answer'],
                            'is_active' => true,
                        ]),
                    ]);
                }
            }
        }

        $this->command->info('Sections seeded successfully!');
    }
}