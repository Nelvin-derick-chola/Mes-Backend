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
        $this->command->info('🚀 Seeding sections...');

        // Get pages
        $homePage     = Page::where('slug', 'home')->first();
        $aboutPage    = Page::where('slug', 'about-us')->first();
        $servicesPage = Page::where('slug', 'services')->first();
        $contactPage  = Page::where('slug', 'contact-us')->first();
        $teamsPage    = Page::where('slug', 'teams')->first();

        // Get section types by key
        $getTypeId = function ($key) {
            $type = SectionType::where('key', $key)->first();
            return $type ? $type->id : null;
        };

        // ============================================
        // HOME PAGE SECTIONS
        // ============================================
        if ($homePage) {
            $this->seedHomePageSections($homePage, $getTypeId);
        }

        // ============================================
        // ABOUT PAGE SECTIONS
        // ============================================
        if ($aboutPage) {
            $this->seedAboutPageSections($aboutPage, $getTypeId);
        }

        // ============================================
        // SERVICES PAGE SECTIONS
        // ============================================
        if ($servicesPage) {
            $this->seedServicesPageSections($servicesPage, $getTypeId);
        }

        // ============================================
        // CONTACT PAGE SECTIONS
        // ============================================
        if ($contactPage) {
            $this->seedContactPageSections($contactPage, $getTypeId);
        }

        // ============================================
        // TEAMS PAGE SECTIONS
        // ============================================
        if ($teamsPage) {
            $this->seedTeamsPageSections($teamsPage, $getTypeId);
        }

        // ============================================
        // CLEANUP: remove partners sections from all pages
        // ============================================
        $removedPartners = Section::where('key', 'partners')->delete();
        if ($removedPartners > 0) {
            $this->command->info("   🧹 Removed {$removedPartners} partners section(s)");
        }

        $this->command->info('✅ Sections seeded successfully!');
    }

    // ============================================
    // HOME PAGE SECTIONS
    // ============================================

    private function seedHomePageSections($homePage, $getTypeId): void
    {
        $this->createHeroSection($homePage, $getTypeId('hero'));
        $this->createWhoWeAreSection($homePage, $getTypeId('who-we-are'));
        $this->createServicesSection($homePage, $getTypeId('services'));
        $this->createStatsSection($homePage, $getTypeId('stats'));
        $this->createMobileAppSection($homePage, $getTypeId('mobile-app'));
        $this->createTestimonialsSection($homePage, $getTypeId('testimonials'));
        $this->createFAQSection($homePage, $getTypeId('faq'));
        $this->createHomeCTASection($homePage, $getTypeId('services-cta'));
    }

    private function createHeroSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'hero'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'hero',
                'name'            => 'Hero Section',
                'type'            => 'hero',
                'order'           => 1,
                'is_active'       => true,
                'settings'        => json_encode([
                    'autoplay'        => true,
                    'autoplay_speed'  => 6000,
                    'overlay'         => 'dark',
                    'height'          => '100vh',
                ]),
                'content'         => json_encode([
                    'slides' => [
                        [
                            'image'       => '/images/domestic.jpg',
                            'title'       => 'REAL-TIME LOGISTICS',
                            'heading'     => 'Track your shipment',
                            'description' => 'Get instant updates on your package\'s journey.',
                        ],
                        [
                            'image'       => '/images/hero-2.jpeg',
                            'title'       => 'FAST & RELIABLE',
                            'heading'     => 'Nationwide Express Delivery',
                            'description' => 'From Lusaka to every corner of Zambia and beyond.',
                        ],
                        [
                            'image'       => '/images/hero-3.jpeg',
                            'title'       => 'GLOBAL REACH',
                            'heading'     => 'International Shipping',
                            'description' => 'Connecting Zambia to the world with secure, tracked air and sea freight solutions.',
                        ],
                    ],
                    'cta_text'           => 'Get a Quote',
                    'cta_link'           => '/quote',
                    'cta_secondary_text' => 'Track Shipment',
                    'cta_secondary_link' => '/track',
                ]),
            ]
        );

        $this->command->info('   ✅ Hero section created');
    }

    private function createWhoWeAreSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'who-we-are'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'who-we-are',
                'name'            => 'Who We Are',
                'type'            => 'who-we-are',
                'order'           => 2,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'         => 'split-2',
                    'image_position' => 'right',
                    'background'     => 'light',
                ]),
                'content'         => json_encode([
                    'section_label' => 'WHO WE ARE',
                    'title'         => 'We are your trusted delivery partner',
                    'description'   => [
                        'We are your delivery partner and we are able to deliver shipments of any kind, to any preferred place of your destination — whether by air, ocean, road (both international and local). Our shipping abilities give you our valued customers the personalised attention you need.',
                        'Our systems are trackable and traceable 24/7. We are continually improving our transportation network to give you a competitive advantage in the evolving market by getting your shipments faster and more efficiently.',
                    ],
                    'image'         => '/images/who-we-are1.png',
                    'image_alt'     => 'Mercury Express Logistics - Trusted Delivery Partner',
                    'cta_text'      => 'Read More',
                    'cta_link'      => '/about-us',
                    'caption'       => 'Effective, Efficient & Excellent',
                ]),
            ]
        );

        $this->command->info('   ✅ Who We Are section created');
    }

    private function createServicesSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'services'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'services',
                'name'            => 'Our Services',
                'type'            => 'services',
                'order'           => 3,
                'is_active'       => true,
                'settings'        => json_encode([
                    'autoplay'       => true,
                    'autoplay_speed' => 5000,
                    'layout'         => 'carousel',
                    'background'     => 'light',
                ]),
                'content'         => json_encode([
                    'title'    => 'Our Services',
                    'subtitle' => 'Comprehensive logistics solutions designed for reliability and excellence',
                ]),
            ]
        );

        $this->command->info('   ✅ Services section created');
    }

    private function createStatsSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'stats'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'stats',
                'name'            => 'Stats Section',
                'type'            => 'stats',
                'order'           => 4,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'         => 'split-2',
                    'image_position' => 'left',
                    'background'     => 'dark',
                ]),
                'content'         => json_encode([
                    'title'                => 'Delivering excellence across Zambia and beyond',
                    'description'          => 'With over two decades of logistics expertise, Mercury Express connects businesses and individuals to destinations worldwide. Our commitment to reliability and speed has made us Zambia\'s trusted shipping partner.',
                    'image'                => '/images/excellence.jpeg',
                    'image_alt'            => 'Mercury Express Fleet',
                    'primary_cta_text'     => 'Contact Us',
                    'primary_cta_link'     => '/contact-us',
                    'secondary_cta_text'   => 'Book Collection',
                    'secondary_cta_link'   => 'https://www.mercury.co.zm/mes/addshipment',
                ]),
            ]
        );

        $this->command->info('   ✅ Stats section created');
    }

    private function createMobileAppSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'mobile-app'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'mobile-app',
                'name'            => 'Mobile App Section',
                'type'            => 'mobile-app',
                'order'           => 5,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'         => 'split-2',
                    'image_position' => 'right',
                    'background'     => 'light',
                ]),
                'content'         => json_encode([
                    'title'            => 'Download the Mercury Express App',
                    'title_highlight'  => 'Mercury Express',
                    'google_play_url'  => 'https://play.google.com/store/search?q=mercury+logistics&c=apps&hl=en',
                    'app_store_url'    => 'https://apps.apple.com/us/app/mercury-logistics/id6467520534',
                    'app_image'        => '/images/mes-app.jpeg',
                    'app_image_alt'    => 'Mercury Express Mobile App',
                ]),
            ]
        );

        $this->command->info('   ✅ Mobile App section created');
    }

    private function createTestimonialsSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'testimonials'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'testimonials',
                'name'            => 'Testimonials Section',
                'type'            => 'testimonials',
                'order'           => 6,
                'is_active'       => true,
                'settings'        => json_encode([
                    'autoplay'       => true,
                    'autoplay_speed' => 5000,
                    'layout'         => 'slider',
                    'background'     => 'light',
                    'source'         => 'api',
                    'max_items'      => 10,
                ]),
                'content'         => json_encode([
                    'section_label' => 'Testimonials',
                    'title'         => 'What our customers say',
                    'subtitle'      => 'Real stories from real customers',
                ]),
            ]
        );

        $this->command->info('   ✅ Testimonials section created');
    }

    private function createFAQSection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'faq'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'faq',
                'name'            => 'FAQ Section',
                'type'            => 'faq',
                'order'           => 7,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'       => 'accordion',
                    'background'   => 'light',
                    'default_open' => true,
                ]),
                'content'         => json_encode([
                    'title'    => 'Frequently Asked Questions',
                    'subtitle' => 'Find answers to common questions about our shipping and logistics services',
                    'icon'     => 'help-circle',
                ]),
            ]
        );

        $this->command->info('   ✅ FAQ section created');
    }

    private function createHomeCTASection($page, $typeId): void
    {
        if (!$typeId) return;

        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'home-cta'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'home-cta',
                'name'            => 'Home CTA',
                'type'            => 'services-cta',
                'order'           => 8,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'     => 'full-width',
                    'background' => 'gradient',
                ]),
                'content'         => json_encode([
                    'title'              => 'Ready to Ship with Mercury Express?',
                    'subtitle'           => 'Get a free quote in minutes and let our logistics experts handle the rest — nationwide and worldwide.',
                    'cta_text'           => 'Request a Quote',
                    'cta_link'           => '/contact-us',
                    'cta_secondary_text' => 'Track Shipment',
                    'cta_secondary_link' => '/track',
                    'background_image'   => '/images/cta-bg.jpg',
                ]),
            ]
        );

        $this->command->info('   ✅ Home CTA section created');
    }

    // ============================================
    // ABOUT PAGE SECTIONS
    // ============================================

    private function seedAboutPageSections($page, $getTypeId): void
    {
        // 1. About Hero Section
        if ($typeId = $getTypeId('about-hero')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'about-hero'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'about-hero',
                    'name'            => 'About Hero',
                    'type'            => 'about-hero',
                    'order'           => 1,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'  => 'split-2',
                        'overlay' => 'dark',
                        'height'  => '60vh',
                    ]),
                    'content'         => json_encode([
                        'breadcrumb'   => [
                            ['home' => 'Home', 'current' => 'About Us'],
                        ],
                        'headline'     => 'About Mercury Express Logistics',
                        'highlight'    => 'Mercury Express Logistics',
                        'description'  => 'Proudly Zambian-owned, delivering reliable logistics solutions since 2000, evolving from a local courier service into a trusted full-service logistics provider with national and global reach.',
                        'feature_tags' => [
                            ['text' => 'Nationwide Coverage', 'icon' => '✓'],
                            ['text' => 'Global Partnerships', 'icon' => '✓'],
                            ['text' => '24/7 Tracking',       'icon' => '✓'],
                            ['text' => 'Expert Team',         'icon' => '✓'],
                        ],
                        'image'        => '/images/about-hero.png',
                        'image_alt'    => 'Mercury Express Logistics - About Us',
                    ]),
                ]
            );
            $this->command->info('   ✅ About Hero section created');
        }

        // 2. Mission & Vision Section
        if ($typeId = $getTypeId('mission-vision')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'mission-vision'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'mission-vision',
                    'name'            => 'Mission & Vision',
                    'type'            => 'mission-vision',
                    'order'           => 2,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'split-2',
                        'background' => 'light',
                    ]),
                    'content'         => json_encode([
                        'title'    => 'Our Mission & Vision',
                        'subtitle' => 'Guiding principles that drive our commitment to excellence in logistics',
                        'mission'  => 'To provide dependable, efficient, and customer-focused delivery solutions within Zambia and beyond, leveraging innovation, strategic partnerships, and operational excellence to connect businesses, people, and opportunities.',
                        'vision'   => 'To become Zambia\'s most trusted logistics provider — combining local expertise, global connectivity, and a commitment to continuous innovation to power the future of logistics in Africa.',
                    ]),
                ]
            );
            $this->command->info('   ✅ Mission & Vision section created');
        }

        // 3. Core Values Section
        if ($typeId = $getTypeId('core-values')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'core-values'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'core-values',
                    'name'            => 'Core Values',
                    'type'            => 'core-values',
                    'order'           => 3,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'grid-3',
                        'background' => 'light',
                    ]),
                    'content'         => json_encode([
                        'title'    => 'Our Core Values',
                        'subtitle' => 'The principles that guide everything we do at Mercury Express Logistics',
                        'values'   => [
                            ['title' => 'Reliability',           'description' => 'We deliver on our promises with consistency and dependability.',                'icon' => 'shield'],
                            ['title' => 'Innovation',            'description' => 'We embrace technology to enhance efficiency and transparency.',                'icon' => 'zap'],
                            ['title' => 'Customer First',        'description' => 'Our customers are at the heart of everything we do.',                          'icon' => 'users'],
                            ['title' => 'Integrity',             'description' => 'We operate with honesty, transparency, and ethical practices.',                 'icon' => 'heart'],
                            ['title' => 'Global Connectivity',   'description' => 'We connect Zambia to the world through strategic partnerships.',                'icon' => 'globe'],
                            ['title' => 'Service Excellence',    'description' => 'We strive for excellence in every delivery and interaction.',                   'icon' => 'award'],
                        ],
                    ]),
                ]
            );
            $this->command->info('   ✅ Core Values section created');
        }

        // 4. Company History Section
        if ($typeId = $getTypeId('company-history')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'company-history'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'company-history',
                    'name'            => 'Company History',
                    'type'            => 'company-history',
                    'order'           => 4,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'timeline',
                        'background' => 'white',
                    ]),
                    'content'         => json_encode([
                        'title'    => 'Our History',
                        'subtitle' => 'The journey of Mercury Express Logistics — from a local courier service to a trusted full-service logistics provider',
                        'history'  => [
                            ['year' => 1994, 'title' => 'The Beginning',            'description' => 'Mercury Courier was established with a clear mission: to provide dependable, efficient, and customer-focused delivery solutions within Zambia.', 'icon' => 'building2'],
                            ['year' => 2000, 'title' => 'Company Founded',          'description' => 'Mercury Express Logistics was officially founded, marking the beginning of our journey in the logistics industry.',                                'icon' => 'calendar'],
                            ['year' => 2004, 'title' => 'Transformation & Growth',  'description' => 'Rebranded to Mercury Express Logistics (MEL), introducing broader logistics capabilities, strategic international partnerships, and alignment with global logistics players.', 'icon' => 'trending-up'],
                            ['year' => 2008, 'title' => 'International Operations', 'description' => 'Launched international shipping services, connecting Zambia to global markets through strategic partnerships.',                                 'icon' => 'globe'],
                            ['year' => 2015, 'title' => 'Network Expansion',        'description' => 'Expanded our footprint across Zambia, developing a nationwide operational network of branches and drop centers.',                                 'icon' => 'truck'],
                            ['year' => 2018, 'title' => 'Digital Transformation',   'description' => 'Embraced technological innovation with advanced tracking systems and enhanced communication platforms.',                                          'icon' => 'zap'],
                            ['year' => 2020, 'title' => 'Service Diversification',  'description' => 'Expanded service portfolio to include freight forwarding, contract logistics, warehousing, customs clearance, and e-commerce logistics.',         'icon' => 'package'],
                            ['year' => 2024, 'title' => 'Today & Beyond',           'description' => 'Standing as one of Zambia\'s trusted logistics providers — combining local expertise, global connectivity, and continuous innovation.',          'icon' => 'users'],
                        ],
                    ]),
                ]
            );
            $this->command->info('   ✅ Company History section created');
        }

        // 5. Company Story Section
        if ($typeId = $getTypeId('company-story')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'company-story'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'company-story',
                    'name'            => 'Company Story',
                    'type'            => 'company-story',
                    'order'           => 5,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'full-width',
                        'background' => 'light',
                    ]),
                    'content'         => json_encode([
                        'title'           => 'Who We Are',
                        'first_paragraph' => 'Mercury Express Logistics is a dynamic logistics and supply chain company built on trust, innovation, and service excellence. With over 30 years of combined logistics expertise in Zambia, we understand the importance of speed, security, and consistency in every delivery.',
                        'paragraphs'      => [
                            'We are driven by a customer-first philosophy that focuses on creating dependable logistics experiences for businesses, institutions, and individuals alike. Our experienced team combines local market knowledge with global logistics capabilities to deliver solutions that are efficient, flexible, and cost-effective.',
                            'As the logistics landscape continues to evolve, we remain committed to embracing technology, strengthening partnerships, and expanding our reach to better serve our customers across Zambia and internationally.',
                        ],
                        'quote_icon'      => 'quote',
                    ]),
                ]
            );
            $this->command->info('   ✅ Company Story section created');
        }

        // 6. Team Section — hero block suppressed on this page
        if ($typeId = $getTypeId('team')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'team'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'team',
                    'name'            => 'Our Team',
                    'type'            => 'team',
                    'order'           => 6,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'grid-4',
                        'background' => 'light',
                        'hide_hero'  => true,
                    ]),
                    'content'         => json_encode([
                        'title'    => 'Meet Our Leadership Team',
                        'subtitle' => 'Dedicated professionals committed to your success',
                    ]),
                ]
            );
            $this->command->info('   ✅ Team section created (hero hidden on About page)');
        }
    }

    // ============================================
    // SERVICES PAGE SECTIONS
    // ============================================

    private function seedServicesPageSections($page, $getTypeId): void
    {
        if ($typeId = $getTypeId('services-hero'))       { $this->createServicesHeroSection($page, $typeId); }
        if ($typeId = $getTypeId('logistics-services'))  { $this->createLogisticsServicesSection($page, $typeId); }
        if ($typeId = $getTypeId('express-services'))    { $this->createExpressServicesSection($page, $typeId); }
        if ($typeId = $getTypeId('customs-locations'))   { $this->createCustomsLocationsSection($page, $typeId); }
        if ($typeId = $getTypeId('services-cta'))        { $this->createServicesCTASection($page, $typeId); }
    }

    private function createServicesHeroSection($page, $typeId): void
    {
        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'services-hero'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'services-hero',
                'name'            => 'Services Hero',
                'type'            => 'services-hero',
                'order'           => 1,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'  => 'full-width',
                    'overlay' => 'dark',
                    'height'  => '70vh',
                ]),
                'content'         => json_encode([
                    'breadcrumb' => [
                        ['home' => 'Home', 'current' => 'Services'],
                    ],
                    'title'      => 'Comprehensive Logistics',
                    'highlight'  => 'Solutions',
                    'subtitle'   => 'From express delivery to global freight forwarding, we provide end-to-end logistics services tailored to your business needs.',
                    'stats'      => [
                        ['icon' => 'package',   'label' => 'Express Delivery', 'value' => 'Same Day'],
                        ['icon' => 'plane',     'label' => 'Air Freight',      'value' => 'Global'],
                        ['icon' => 'ship',      'label' => 'Sea Freight',      'value' => 'Worldwide'],
                        ['icon' => 'truck',     'label' => 'Road Transport',   'value' => 'Regional'],
                        ['icon' => 'warehouse', 'label' => 'Warehousing',      'value' => 'Secure'],
                    ],
                ]),
            ]
        );

        $this->command->info('   ✅ Services Hero section created');
    }

    private function createLogisticsServicesSection($page, $typeId): void
    {
        $section = Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'logistics-services'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'logistics-services',
                'name'            => 'Logistics Services',
                'type'            => 'logistics-services',
                'order'           => 2,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'     => 'grid',
                    'background' => 'light',
                ]),
                'content'         => json_encode([
                    'title'    => 'Our Logistics Services',
                    'subtitle' => 'Comprehensive solutions tailored to meet your shipping and logistics needs across Zambia and beyond',
                ]),
            ]
        );

        $this->createLogisticsServiceItems($section);
        $this->command->info('   ✅ Logistics Services section created with items');
    }

    private function createExpressServicesSection($page, $typeId): void
    {
        $section = Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'express-services'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'express-services',
                'name'            => 'Express Services',
                'type'            => 'express-services',
                'order'           => 3,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'     => 'grid',
                    'background' => 'white',
                ]),
                'content'         => json_encode([
                    'title'    => 'Express Services',
                    'subtitle' => 'Fast, reliable door-to-door shipping solutions across Zambia and around the world',
                ]),
            ]
        );

        $this->createExpressServiceItems($section);
        $this->command->info('   ✅ Express Services section created with items');
    }

    private function createCustomsLocationsSection($page, $typeId): void
    {
        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'customs-locations'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'customs-locations',
                'name'            => 'Customs Locations',
                'type'            => 'customs-locations',
                'order'           => 4,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'     => 'grid',
                    'background' => 'light',
                ]),
                'content'         => json_encode([
                    'title'        => 'Customs Clearance Presence',
                    'border_posts' => ['Kazungula', 'Chirundu'],
                    'airports'     => ['Kenneth Kaunda International Airport'],
                ]),
            ]
        );

        $this->command->info('   ✅ Customs Locations section created');
    }

    private function createServicesCTASection($page, $typeId): void
    {
        Section::updateOrCreate(
            ['page_id' => $page->id, 'key' => 'services-cta'],
            [
                'uuid'            => Str::uuid(),
                'page_id'         => $page->id,
                'section_type_id' => $typeId,
                'key'             => 'services-cta',
                'name'            => 'Services CTA',
                'type'            => 'services-cta',
                'order'           => 5,
                'is_active'       => true,
                'settings'        => json_encode([
                    'layout'     => 'full-width',
                    'background' => 'gradient',
                ]),
                'content'         => json_encode([
                    'title'            => 'Ready to Get Started?',
                    'subtitle'         => 'Contact us for a free quote and let our logistics experts help you find the right solution.',
                    'cta_text'         => 'Request a Quote',
                    'cta_link'         => '/contact-us',
                    'background_image' => '/images/cta-bg.jpg',
                ]),
            ]
        );

        $this->command->info('   ✅ Services CTA section created');
    }

    private function createLogisticsServiceItems(Section $section): void
    {
        SectionItem::where('section_id', $section->id)->delete();

        $services = [
            [
                'key'  => 'air-freight',
                'name' => 'Air Freight',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Global and cost-effective air freight solutions with complete door-to-door transportation and smooth customs clearance.',
                    'features'    => ['Worldwide network coverage', 'Real-time shipment tracking', 'Door-to-door delivery', 'Customs clearance expertise'],
                    'image'       => '/images/services/air-freight.jpg',
                    'icon'        => 'plane',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'ocean-freight',
                'name' => 'Ocean Freight',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Comprehensive ocean freight forwarding including FCL, LCL, import/export, and project cargo solutions.',
                    'features'    => ['Full Container Loads (FCL)', 'Less Than Container Loads (LCL)', 'Door-to-door or door-to-port', 'Export & import clearance'],
                    'image'       => '/images/services/ocean-freight.jpg',
                    'icon'        => 'ship',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'cross-border-road-freight',
                'name' => 'Cross Border Road Freight',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Effective transportation and freight management covering Southern, Central and Eastern Africa.',
                    'features'    => ['Full Truck Load (FTL)', 'Less than Truck Load (LTL)', 'Buyer consolidation', 'Regional connectivity'],
                    'image'       => '/images/services/Cross Border Road Freight.jpeg',
                    'icon'        => 'globe',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'multimodal-freight',
                'name' => 'Multimodal Freight',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Mix modes of shipping for cost-effective and convenient delivery of your goods.',
                    'features'    => ['Air-land combinations', 'Cost-effective solutions', 'Innovative routing', 'Outstanding delivery system'],
                    'image'       => '/images/services/multimodal.jpg',
                    'icon'        => 'truck',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'road-freight',
                'name' => 'Road Freight',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'One of the largest and most advanced land freight networks in Zambia with modern truck fleets.',
                    'features'    => ['Modern truck fleets', 'Scheduled services', 'Strategic terminal hubs', 'Proof of Delivery (POD)'],
                    'image'       => '/images/services/road-freight.jpeg',
                    'icon'        => 'truck',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'warehousing',
                'name' => 'Warehousing',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Over 10,000 sqm warehousing space with comprehensive storage and cross-docking capabilities.',
                    'features'    => ['10,000+ sqm space', 'Bulk & break-bulk management', 'Nationwide distribution', 'Proof of Delivery (POD)'],
                    'image'       => '/images/services/warehousing.jpeg',
                    'icon'        => 'warehouse',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'pharmaceutical-warehousing',
                'name' => 'Pharmaceutical Warehousing',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Specialized warehousing for pharmaceutical products with temperature control and regulatory compliance.',
                    'features'    => ['Temperature controlled', 'Government compliant', 'International standards', 'Proper stock handling'],
                    'image'       => '/images/services/pharmaceutical.jpg',
                    'icon'        => 'building2',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'distribution',
                'name' => 'Distribution',
                'type' => 'logistics-service',
                'value' => json_encode([
                    'description' => 'Reliable distribution services delivering products to customers through dedicated fleet trucks.',
                    'features'    => ['Dedicated fleet trucks', 'Massive land network', 'Complete visibility', 'Proof of Delivery notes'],
                    'image'       => '/images/services/distribution.jpeg',
                    'icon'        => 'package',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
        ];

        foreach ($services as $index => $serviceData) {
            SectionItem::create([
                'uuid'       => Str::uuid(),
                'section_id' => $section->id,
                'key'        => $serviceData['key'],
                'name'       => $serviceData['name'],
                'type'       => $serviceData['type'],
                'order'      => $index + 1,
                'value'      => $serviceData['value'],
                'settings'   => $serviceData['settings'],
                'is_active'  => true,
            ]);
        }
    }

    private function createExpressServiceItems(Section $section): void
    {
        SectionItem::where('section_id', $section->id)->delete();

        $expressServices = [
            [
                'key'  => 'export-express',
                'name' => 'Export Express',
                'type' => 'express-service',
                'value' => json_encode([
                    'description' => 'Mercury Express Logistics provides global door-to-door shipping solutions for your packages. With Export Express, you can ship and send your packages, door-to-door and to anywhere in the world — all you need to do is visit an office near you.',
                    'features'    => ['Global door-to-door shipping', 'Worldwide network coverage', 'Visit any office near you'],
                    'image'       => '/images/services/export-express.jpeg',
                    'icon'        => 'globe',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'import-express',
                'name' => 'Import Express',
                'type' => 'express-service',
                'value' => json_encode([
                    'description' => 'With Import Express, we bring the world closer to your doorstep in smarter ways. Our courier service operates around the clock and throughout the year so we are always on hand to help, and do our best to transport your goods to wherever you need and at whatever time you specify.',
                    'features'    => ['24/7/365 operations', 'Doorstep delivery', 'Flexible timing options'],
                    'image'       => '/images/services/import-express.jpeg',
                    'icon'        => 'package',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
            [
                'key'  => 'domestic-express',
                'name' => 'Domestic Express',
                'type' => 'express-service',
                'value' => json_encode([
                    'description' => 'Domestic Express Services offers reliable door-to-door solutions for time-critical packages to be delivered to any city/town within Zambia or within your city. We pick up and deliver your packages within agreed delivery times.',
                    'features'    => ['Nationwide coverage', 'Pickup and delivery', 'Agreed delivery times'],
                    'image'       => '/images/services/domestic-express.jpeg',
                    'icon'        => 'truck',
                ]),
                'settings' => json_encode(['is_active' => true]),
            ],
        ];

        foreach ($expressServices as $index => $serviceData) {
            SectionItem::create([
                'uuid'       => Str::uuid(),
                'section_id' => $section->id,
                'key'        => $serviceData['key'],
                'name'       => $serviceData['name'],
                'type'       => $serviceData['type'],
                'order'      => $index + 1,
                'value'      => $serviceData['value'],
                'settings'   => $serviceData['settings'],
                'is_active'  => true,
            ]);
        }
    }

    // ============================================
    // CONTACT PAGE SECTIONS
    // ============================================

    private function seedContactPageSections($page, $getTypeId): void
    {
        if ($typeId = $getTypeId('contact-form')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'contact-form'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'contact-form',
                    'name'            => 'Contact Form',
                    'type'            => 'contact-form',
                    'order'           => 1,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'full-width',
                        'background' => 'white',
                    ]),
                    'content'         => json_encode([
                        'title'    => 'Contact Us',
                        'subtitle' => 'We are committed to processing the information in order to contact you and talk about your Shipment and Queries.',
                        'email'    => 'enquiries@mercury.co.zm',
                        'phone'    => '+260 971 269 390',
                        'address'  => 'Plot 6392 Dundudza Chididza Road, Longacres, Lusaka, Zambia',
                        'map_url'  => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3846.8074485618!2d28.3227!3d-15.3875!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x19408b3c9c9c9c9c%3A0x9c9c9c9c9c9c9c9c!2sLongacres%2C%20Lusaka!5e0!3m2!1sen!2szm!4v1620000000000',
                    ]),
                ]
            );

            $this->command->info('   ✅ Contact section created');
        }

        $page->sections()
            ->whereIn('key', ['contact-hero', 'contact-info'])
            ->delete();
    }

    // ============================================
    // TEAMS PAGE SECTIONS
    // ============================================

    private function seedTeamsPageSections($page, $getTypeId): void
    {
        if ($typeId = $getTypeId('team')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'team'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'team',
                    'name'            => 'Our Team',
                    'type'            => 'team',
                    'order'           => 1,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'grid-4',
                        'background' => 'light',
                    ]),
                    'content'         => json_encode([
                        'title'    => 'Meet Our Leadership Team',
                        'subtitle' => 'Dedicated professionals committed to your success',
                        'breadcrumb' => [
                            ['home' => 'Home', 'current' => 'Our Team'],
                        ],
                        'icon' => 'users',
                    ]),
                ]
            );
            $this->command->info('   ✅ Team members section created');
        }

        if ($typeId = $getTypeId('services-cta')) {
            Section::updateOrCreate(
                ['page_id' => $page->id, 'key' => 'teams-cta'],
                [
                    'uuid'            => Str::uuid(),
                    'page_id'         => $page->id,
                    'section_type_id' => $typeId,
                    'key'             => 'teams-cta',
                    'name'            => 'Teams CTA',
                    'type'            => 'services-cta',
                    'order'           => 2,
                    'is_active'       => true,
                    'settings'        => json_encode([
                        'layout'     => 'full-width',
                        'background' => 'gradient',
                    ]),
                    'content'         => json_encode([
                        'title'            => 'Want to Join Our Team?',
                        'subtitle'         => 'We\'re always looking for talented people to join the Mercury Express family. Get in touch with us today.',
                        'cta_text'         => 'Contact Us',
                        'cta_link'         => '/contact-us',
                        'background_image' => '/images/cta-bg.jpg',
                    ]),
                ]
            );
            $this->command->info('   ✅ Teams CTA section created');
        }

        $deleted = $page->sections()
            ->where('key', 'teams-hero')
            ->delete();

        if ($deleted > 0) {
            $this->command->info('   🧹 Removed redundant teams-hero section');
        }
    }
}