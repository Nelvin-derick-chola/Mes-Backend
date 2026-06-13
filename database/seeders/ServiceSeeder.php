<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ServiceCategory::get()->keyBy('slug');
        
        $services = [
            [
                'name' => 'Air Freight Express',
                'category_slug' => 'air-freight',
                'short_description' => 'Fast and reliable air freight solutions',
                'description' => 'Global and cost-effective air freight solutions with complete door-to-door transportation and smooth customs clearance.',
                'icon' => 'plane',
                'features' => [
                    'Worldwide network coverage',
                    'Real-time shipment tracking',
                    'Door-to-door delivery',
                    'Customs clearance expertise',
                    '24/7 customer support',
                    'Insurance coverage available',
                ],
                'sort_order' => 1,
                'is_featured' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Ocean Freight',
                'category_slug' => 'ocean-freight',
                'short_description' => 'Comprehensive ocean freight solutions',
                'description' => 'Comprehensive ocean freight forwarding including FCL, LCL, import/export, and project cargo solutions.',
                'icon' => 'ship',
                'features' => [
                    'Full Container Loads (FCL)',
                    'Less Than Container Loads (LCL)',
                    'Door-to-door or door-to-port',
                    'Export & import clearance',
                    'Warehousing at ports',
                    'Customs brokerage',
                ],
                'sort_order' => 2,
                'is_featured' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Road Freight',
                'category_slug' => 'road-freight',
                'short_description' => 'Nationwide road transport',
                'description' => 'One of the largest and most advanced land freight networks in Zambia with modern truck fleets.',
                'icon' => 'truck',
                'features' => [
                    'Modern truck fleets',
                    'Scheduled services',
                    'Strategic terminal hubs',
                    'Proof of Delivery (POD)',
                    'GPS tracking',
                    'Temperature-controlled options',
                ],
                'sort_order' => 3,
                'is_featured' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Express Courier',
                'category_slug' => 'road-freight',
                'short_description' => 'Same-day and next-day delivery',
                'description' => 'Fast and reliable courier services for urgent documents and small parcels within Zambia.',
                'icon' => 'zap',
                'features' => [
                    'Same-day delivery in major cities',
                    'Real-time tracking',
                    'SMS notifications',
                    'Signature on delivery',
                    'Saturday delivery available',
                ],
                'sort_order' => 4,
                'is_featured' => true,
                'show_on_homepage' => true,
            ],
            [
                'name' => 'Warehousing',
                'category_slug' => 'warehousing',
                'short_description' => 'Secure storage solutions',
                'description' => 'Over 10,000 sqm warehousing space with comprehensive storage and cross-docking capabilities.',
                'icon' => 'warehouse',
                'features' => [
                    '10,000+ sqm space',
                    'Bulk & break-bulk management',
                    'Nationwide distribution',
                    'Inventory management system',
                    '24/7 security',
                    'Climate-controlled options',
                ],
                'sort_order' => 5,
                'is_featured' => false,
                'show_on_homepage' => false,
            ],
            [
                'name' => 'Distribution',
                'category_slug' => 'distribution',
                'short_description' => 'Last-mile delivery services',
                'description' => 'Reliable distribution services delivering products to customers through dedicated fleet trucks.',
                'icon' => 'package',
                'features' => [
                    'Dedicated fleet trucks',
                    'Massive land network',
                    'Complete visibility',
                    'Proof of Delivery notes',
                    'Reverse logistics',
                    'White glove service',
                ],
                'sort_order' => 6,
                'is_featured' => false,
                'show_on_homepage' => false,
            ],
            [
                'name' => 'Cross Border Freight',
                'category_slug' => 'road-freight',
                'short_description' => 'Regional shipping across Africa',
                'description' => 'Effective transportation and freight management covering Southern, Central and Eastern Africa.',
                'icon' => 'globe',
                'features' => [
                    'Full Truck Load (FTL)',
                    'Less than Truck Load (LTL)',
                    'Buyer consolidation',
                    'Regional connectivity',
                    'Customs documentation',
                    'Transit bonds',
                ],
                'sort_order' => 7,
                'is_featured' => true,
                'show_on_homepage' => false,
            ],
            [
                'name' => 'Pharmaceutical Logistics',
                'category_slug' => 'warehousing',
                'short_description' => 'Temperature-controlled pharmaceutical shipping',
                'description' => 'Specialized warehousing and transportation for pharmaceutical products with temperature control and regulatory compliance.',
                'icon' => 'shield',
                'features' => [
                    'Temperature controlled',
                    'GDP compliant',
                    'Real-time temperature monitoring',
                    'Secure handling',
                    'Regulatory documentation',
                    'Emergency response plan',
                ],
                'sort_order' => 8,
                'is_featured' => false,
                'show_on_homepage' => false,
            ],
        ];
        
        foreach ($services as $service) {
            $category = $categories[$service['category_slug']] ?? null;
            
            if (!$category) {
                $this->command->warn("Category not found for: {$service['category_slug']}");
                continue;
            }
            
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])],
                [
                    'uuid' => Str::uuid(),
                    'name' => $service['name'],
                    'short_description' => $service['short_description'],
                    'description' => $service['description'],
                    'icon' => $service['icon'],
                    'service_category_id' => $category->id,
                    'features' => $service['features'],
                    'sort_order' => $service['sort_order'],
                    'is_featured' => $service['is_featured'],
                    'show_on_homepage' => $service['show_on_homepage'],
                    'show_on_services_page' => true,
                    'is_active' => true,
                ]
            );
        }
        
        $this->command->info('Services seeded successfully!');
    }
}