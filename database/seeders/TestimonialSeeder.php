<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding testimonials...');

        // Verification is attributed to the super admin (or first admin)
        $verifier = User::where('role', 'super_admin')->first()
            ?? User::where('role', 'admin')->first();

        $testimonials = [
            [
                'name'         => 'John Mwamba',
                'email'        => 'john.mwamba@zambezi-enterprises.co.zm',
                'position'     => 'CEO',
                'company'      => 'Zambezi Enterprises',
                'content'      => 'Mercury Express has been our trusted logistics partner for over 5 years. Their reliable delivery and excellent customer service have helped us grow our business.',
                'rating'       => 5,
                'avatar'       => null,
                'is_featured'  => true,
                'is_verified'  => true,
                'sort_order'   => 1,
            ],
            [
                'name'         => 'Sarah Banda',
                'email'        => 'sarah.banda@copperbelt-industries.co.zm',
                'position'     => 'Operations Manager',
                'company'      => 'Copperbelt Industries',
                'content'      => 'Fast, reliable, and professional. Their tracking system is top-notch and customer support is always responsive.',
                'rating'       => 5,
                'avatar'       => null,
                'is_featured'  => true,
                'is_verified'  => true,
                'sort_order'   => 2,
            ],
            [
                'name'         => 'Michael Phiri',
                'email'        => 'michael.phiri@lusaka-retail.co.zm',
                'position'     => 'Director',
                'company'      => 'Lusaka Retail Solutions',
                'content'      => 'Great service! They delivered our urgent shipment ahead of schedule. Highly recommended for anyone needing reliable logistics.',
                'rating'       => 4,
                'avatar'       => null,
                'is_featured'  => false,
                'is_verified'  => true,
                'sort_order'   => 3,
            ],
            [
                'name'         => 'Grace Tembo',
                'email'        => 'grace.tembo@harvest-foods.co.zm',
                'position'     => 'Logistics Coordinator',
                'company'      => 'Harvest Foods Ltd',
                'content'      => 'Excellent customer service and very competitive pricing. Our go-to logistics provider in Zambia.',
                'rating'       => 5,
                'avatar'       => null,
                'is_featured'  => true,
                'is_verified'  => true,
                'sort_order'   => 4,
            ],
        ];

        $created = 0;
        $updated = 0;

        foreach ($testimonials as $data) {
            // email is the natural unique identifier for a person
            $testimonial = Testimonial::firstOrNew(['email' => $data['email']]);
            $isNew       = ! $testimonial->exists;

            // ⬇ If your model has a HasUuid trait, DELETE these 3 lines
            if ($isNew) {
                $testimonial->uuid = (string) Str::uuid();
            }
            // ⬆ End of optional block

            $verifiedAt = $data['is_verified'] ? now() : null;

            $testimonial->fill([
                'name'                => $data['name'],
                'position'            => $data['position'],
                'company'             => $data['company'],
                'content'             => $data['content'],
                'rating'              => $data['rating'],
                'avatar'              => $data['avatar'],
                'sort_order'          => $data['sort_order'],
                'is_active'           => true,
                'is_featured'         => $data['is_featured'],
                'is_verified'         => $data['is_verified'],
                'verified_at'         => $testimonial->verified_at ?? $verifiedAt,
                'verified_by'         => $testimonial->verified_by ?? ($data['is_verified'] ? $verifier?->id : null),
                'verification_method' => $data['is_verified'] ? 'manual' : null,
                'verification_token'  => null,
                'token_expires_at'    => null,
                'meta_data'           => null,
            ]);

            $testimonial->save();

            $isNew ? $created++ : $updated++;
        }

        $this->command->info(
            "Testimonials seeded: {$created} created, {$updated} updated."
        );
    }
}