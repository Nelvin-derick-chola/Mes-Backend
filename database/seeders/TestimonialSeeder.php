<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;
use Illuminate\Support\Str;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'John Mwamba',
                'position' => 'CEO',
                'company' => 'Zambezi Enterprises',
                'content' => 'Mercury Express has been our trusted logistics partner for over 5 years. Their reliable delivery and excellent customer service have helped us grow our business.',
                'rating' => 5,
                'is_featured' => true,
                'is_verified' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Sarah Banda',
                'position' => 'Operations Manager',
                'company' => 'Copperbelt Industries',
                'content' => 'Fast, reliable, and professional. Their tracking system is top-notch and customer support is always responsive.',
                'rating' => 5,
                'is_featured' => true,
                'is_verified' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Michael Phiri',
                'position' => 'Director',
                'company' => 'Lusaka Retail Solutions',
                'content' => 'Great service! They delivered our urgent shipment ahead of schedule. Highly recommended for anyone needing reliable logistics.',
                'rating' => 4,
                'is_featured' => false,
                'is_verified' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Grace Tembo',
                'position' => 'Logistics Coordinator',
                'company' => 'Harvest Foods Ltd',
                'content' => 'Excellent customer service and very competitive pricing. Our go-to logistics provider in Zambia.',
                'rating' => 5,
                'is_featured' => true,
                'is_verified' => true,
                'sort_order' => 4,
            ],
        ];
        
        foreach ($testimonials as $testimonial) {
            Testimonial::create([
                'uuid' => Str::uuid(),
                'name' => $testimonial['name'],
                'position' => $testimonial['position'],
                'company' => $testimonial['company'],
                'content' => $testimonial['content'],
                'rating' => $testimonial['rating'],
                'is_featured' => $testimonial['is_featured'],
                'is_verified' => $testimonial['is_verified'],
                'sort_order' => $testimonial['sort_order'],
                'is_active' => true,
            ]);
        }
    }
}