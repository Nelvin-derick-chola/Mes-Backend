<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding services...');

        $categories = ServiceCategory::get()->keyBy('slug');

        $services = [
            [
                'slug'                 => 'air-freight-express',
                'name'                 => 'Air Freight Express',
                'category_slug'        => 'air-freight',
                'short_description'    => 'Fast and reliable air freight solutions',
                'description'          => 'Global and cost-effective air freight solutions with complete door-to-door transportation and smooth customs clearance.',
                'icon'                 => 'plane',
                'features'             => [
                    'Worldwide network coverage',
                    'Real-time shipment tracking',
                    'Door-to-door delivery',
                    'Customs clearance expertise',
                    '24/7 customer support',
                    'Insurance coverage available',
                ],
                'sort_order'           => 1,
                'is_featured'          => true,
                'show_on_homepage'     => true,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'ocean-freight',
                'name'                 => 'Ocean Freight',
                'category_slug'        => 'ocean-freight',
                'short_description'    => 'Comprehensive ocean freight solutions',
                'description'          => 'Comprehensive ocean freight forwarding including FCL, LCL, import/export, and project cargo solutions.',
                'icon'                 => 'ship',
                'features'             => [
                    'Full Container Loads (FCL)',
                    'Less Than Container Loads (LCL)',
                    'Door-to-door or door-to-port',
                    'Export & import clearance',
                    'Warehousing at ports',
                    'Customs brokerage',
                ],
                'sort_order'           => 2,
                'is_featured'          => true,
                'show_on_homepage'     => true,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'road-freight',
                'name'                 => 'Road Freight',
                'category_slug'        => 'road-freight',
                'short_description'    => 'Nationwide road transport',
                'description'          => 'One of the largest and most advanced land freight networks in Zambia with modern truck fleets.',
                'icon'                 => 'truck',
                'features'             => [
                    'Modern truck fleets',
                    'Scheduled services',
                    'Strategic terminal hubs',
                    'Proof of Delivery (POD)',
                    'GPS tracking',
                    'Temperature-controlled options',
                ],
                'sort_order'           => 3,
                'is_featured'          => true,
                'show_on_homepage'     => true,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'express-courier',
                'name'                 => 'Express Courier',
                'category_slug'        => 'road-freight',
                'short_description'    => 'Same-day and next-day delivery',
                'description'          => 'Fast and reliable courier services for urgent documents and small parcels within Zambia.',
                'icon'                 => 'zap',
                'features'             => [
                    'Same-day delivery in major cities',
                    'Real-time tracking',
                    'SMS notifications',
                    'Signature on delivery',
                    'Saturday delivery available',
                ],
                'sort_order'           => 4,
                'is_featured'          => true,
                'show_on_homepage'     => true,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'warehousing',
                'name'                 => 'Warehousing',
                'category_slug'        => 'warehousing',
                'short_description'    => 'Secure storage solutions',
                'description'          => 'Over 10,000 sqm warehousing space with comprehensive storage and cross-docking capabilities.',
                'icon'                 => 'warehouse',
                'features'             => [
                    '10,000+ sqm space',
                    'Bulk & break-bulk management',
                    'Nationwide distribution',
                    'Inventory management system',
                    '24/7 security',
                    'Climate-controlled options',
                ],
                'sort_order'           => 5,
                'is_featured'          => false,
                'show_on_homepage'     => false,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'distribution',
                'name'                 => 'Distribution',
                'category_slug'        => 'distribution',
                'short_description'    => 'Last-mile delivery services',
                'description'          => 'Reliable distribution services delivering products to customers through dedicated fleet trucks.',
                'icon'                 => 'package',
                'features'             => [
                    'Dedicated fleet trucks',
                    'Massive land network',
                    'Complete visibility',
                    'Proof of Delivery notes',
                    'Reverse logistics',
                    'White glove service',
                ],
                'sort_order'           => 6,
                'is_featured'          => false,
                'show_on_homepage'     => false,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'cross-border-freight',
                'name'                 => 'Cross Border Freight',
                'category_slug'        => 'road-freight',
                'short_description'    => 'Regional shipping across Africa',
                'description'          => 'Effective transportation and freight management covering Southern, Central and Eastern Africa.',
                'icon'                 => 'globe',
                'features'             => [
                    'Full Truck Load (FTL)',
                    'Less than Truck Load (LTL)',
                    'Buyer consolidation',
                    'Regional connectivity',
                    'Customs documentation',
                    'Transit bonds',
                ],
                'sort_order'           => 7,
                'is_featured'          => true,
                'show_on_homepage'     => false,
                'show_on_services_page'=> true,
            ],
            [
                'slug'                 => 'pharmaceutical-logistics',
                'name'                 => 'Pharmaceutical Logistics',
                'category_slug'        => 'warehousing',
                'short_description'    => 'Temperature-controlled pharmaceutical shipping',
                'description'          => 'Specialized warehousing and transportation for pharmaceutical products with temperature control and regulatory compliance.',
                'icon'                 => 'shield',
                'features'             => [
                    'Temperature controlled',
                    'GDP compliant',
                    'Real-time temperature monitoring',
                    'Secure handling',
                    'Regulatory documentation',
                    'Emergency response plan',
                ],
                'sort_order'           => 8,
                'is_featured'          => false,
                'show_on_homepage'     => false,
                'show_on_services_page'=> true,
            ],
        ];

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($services as $data) {
            $category = $categories[$data['category_slug']] ?? null;

            if (! $category) {
                $this->command->warn("  Skipped '{$data['name']}': category '{$data['category_slug']}' not found");
                $skipped++;
                continue;
            }

            $service = Service::firstOrNew(['slug' => $data['slug']]);
            $isNew   = ! $service->exists;

            if ($isNew) {
                $service->uuid = (string) Str::uuid();
            }

            $service->fill([
                'name'                  => $data['name'],
                'short_description'     => $data['short_description'],
                'description'           => $data['description'],
                'icon'                  => $data['icon'],
                'service_category_id'   => $category->id,
                'features'              => $data['features'],
                'sort_order'            => $data['sort_order'],
                'is_featured'           => $data['is_featured'],
                'show_on_homepage'      => $data['show_on_homepage'],
                'show_on_services_page' => $data['show_on_services_page'],
                'is_active'             => true,
                'meta_data'             => null,
            ]);

            $service->save();

            $isNew ? $created++ : $updated++;
        }

        $this->command->info(
            "Services seeded: {$created} created, {$updated} updated, {$skipped} skipped."
        );
    }
}