<?php

namespace Database\Seeders;

use App\Models\TeamCategory;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding team members...');

        // Load all categories once, keyed by name
        $categories = TeamCategory::pluck('id', 'name');

        $members = [
            // ── Executive Leadership ────────────────────────────────
            [
                'category_name' => 'Executive Leadership',
                'name'          => 'Tigger Foden',
                'position'      => 'Managing Director',
                'bio'           => 'Leading Mercury Express Logistics with strategic vision and over two decades of industry expertise. Tigger is passionate about driving innovation in the logistics sector and building a world-class team.',
                'email'         => 'tigger@mercury.co.zm',
                'phone'         => '+260 977 301 327',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => true,
            ],
            [
                'category_name' => 'Executive Leadership',
                'name'          => 'Vikas Kumar',
                'position'      => 'Chief Executive Officer',
                'bio'           => '20+ years of experience in distribution, supply chain operations, and business leadership. Vikas brings a wealth of knowledge in driving operational excellence and business growth.',
                'email'         => 'vikas@mercury.co.zm',
                'phone'         => '+260 971 269 390',
                'order'         => 2,
                'is_active'     => true,
                'is_featured'   => true,
            ],
            [
                'category_name' => 'Executive Leadership',
                'name'          => 'Zipiwe Banda',
                'position'      => 'Finance Director',
                'bio'           => 'Overseeing financial operations and strategic financial planning with a focus on sustainable growth and profitability.',
                'email'         => 'zipiwe@mercury.co.zm',
                'phone'         => '+260 760 000 050',
                'order'         => 3,
                'is_active'     => true,
                'is_featured'   => true,
            ],

            // ── Operations ───────────────────────────────────────────
            [
                'category_name' => 'Operations',
                'name'          => 'Hlomayi Musiwa',
                'position'      => 'National Operations Manager',
                'bio'           => 'Leading national operations with focus on service excellence across Zambia. Hlomayi ensures efficient delivery operations and customer satisfaction.',
                'email'         => 'hlomayi.musiwa@mercury.co.zm',
                'phone'         => '+260 971 269 392',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => true,
            ],
            [
                'category_name' => 'Operations',
                'name'          => 'Moses Phiri',
                'position'      => 'Regional Manager - Lusaka',
                'bio'           => 'Managing operations in the Lusaka region, ensuring timely deliveries and maintaining high service standards.',
                'email'         => 'moses.phiri@mercury.co.zm',
                'phone'         => '+260 966 123 456',
                'order'         => 2,
                'is_active'     => true,
                'is_featured'   => false,
            ],
            [
                'category_name' => 'Operations',
                'name'          => 'Grace Mwansa',
                'position'      => 'Regional Manager - Copperbelt',
                'bio'           => 'Overseeing operations in the Copperbelt region, driving operational efficiency and customer satisfaction.',
                'email'         => 'grace.mwansa@mercury.co.zm',
                'phone'         => '+260 977 789 012',
                'order'         => 3,
                'is_active'     => true,
                'is_featured'   => false,
            ],

            // ── Finance & Administration ─────────────────────────────
            [
                'category_name' => 'Finance & Administration',
                'name'          => 'Sandra Mwape',
                'position'      => 'Finance Manager',
                'bio'           => 'Managing financial reporting, budgeting, and financial controls to support business decision-making.',
                'email'         => 'sandra.mwape@mercury.co.zm',
                'phone'         => '+260 966 789 012',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => false,
            ],
            [
                'category_name' => 'Finance & Administration',
                'name'          => 'Charles Banda',
                'position'      => 'Head of Administration',
                'bio'           => 'Overseeing administrative functions and facilities management to ensure smooth business operations.',
                'email'         => 'charles.banda@mercury.co.zm',
                'phone'         => '+260 977 345 678',
                'order'         => 2,
                'is_active'     => true,
                'is_featured'   => false,
            ],

            // ── Sales & Marketing ────────────────────────────────────
            [
                'category_name' => 'Sales & Marketing',
                'name'          => 'Patricia Zulu',
                'position'      => 'Head of Sales & Marketing',
                'bio'           => 'Driving business growth through strategic sales initiatives and brand development.',
                'email'         => 'patricia.zulu@mercury.co.zm',
                'phone'         => '+260 966 234 567',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => false,
            ],
            [
                'category_name' => 'Sales & Marketing',
                'name'          => 'James Mulenga',
                'position'      => 'Key Account Manager',
                'bio'           => 'Building and maintaining strong relationships with key clients and partners.',
                'email'         => 'james.mulenga@mercury.co.zm',
                'phone'         => '+260 977 456 789',
                'order'         => 2,
                'is_active'     => true,
                'is_featured'   => false,
            ],

            // ── Customer Service ─────────────────────────────────────
            [
                'category_name' => 'Customer Service',
                'name'          => 'Faith Mwansa',
                'position'      => 'Customer Service Manager',
                'bio'           => 'Leading the customer service team to deliver exceptional experiences and resolve client inquiries.',
                'email'         => 'faith.mwansa@mercury.co.zm',
                'phone'         => '+260 966 345 678',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => false,
            ],

            // ── Human Resources ──────────────────────────────────────
            [
                'category_name' => 'Human Resources',
                'name'          => 'Miriam Phiri',
                'position'      => 'Human Resources Manager',
                'bio'           => 'Managing talent acquisition, employee development, and fostering a positive workplace culture.',
                'email'         => 'miriam.phiri@mercury.co.zm',
                'phone'         => '+260 977 567 890',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => false,
            ],

            // ── IT & Technology ──────────────────────────────────────
            [
                'category_name' => 'IT & Technology',
                'name'          => 'Mubanga Mwansa',
                'position'      => 'Head of IT & Technology',
                'bio'           => 'Driving digital transformation and technology innovation across the organization.',
                'email'         => 'mubanga.mwansa@mercury.co.zm',
                'phone'         => '+260 966 456 789',
                'order'         => 1,
                'is_active'     => true,
                'is_featured'   => false,
            ],
        ];

        $created = 0;
        $updated = 0;
        $skipped = 0;

        foreach ($members as $data) {
            $categoryId = $categories[$data['category_name']] ?? null;

            if (! $categoryId) {
                $this->command->warn("  Skipped '{$data['name']}': category '{$data['category_name']}' not found");
                $skipped++;
                continue;
            }

            // Use email as the natural unique key
            $member = TeamMember::firstOrNew(['email' => $data['email']]);
            $isNew  = ! $member->exists;

            // ⬇ If your model has a HasUuid trait, DELETE these 3 lines
            if ($isNew) {
                $member->uuid = (string) Str::uuid();
            }
            // ⬆ End of optional block

            $member->fill([
                'category_id' => $categoryId,
                'name'        => $data['name'],
                'position'    => $data['position'],
                'bio'         => $data['bio'],
                'phone'       => $data['phone'],
                'photo'       => null,
                'facebook'    => null,
                'twitter'     => null,
                'linkedin'    => null,
                'instagram'   => null,
                'order'       => $data['order'],
                'is_active'   => $data['is_active'],
                'is_featured' => $data['is_featured'],
            ]);

            $member->save();

            $isNew ? $created++ : $updated++;
        }

        $this->command->info(
            "Team members seeded: {$created} created, {$updated} updated, {$skipped} skipped."
        );
    }
}