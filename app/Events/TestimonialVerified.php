<?php

namespace App\Events;

use App\Models\Testimonial;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TestimonialVerified
{
    use Dispatchable, SerializesModels;

    public function __construct(public Testimonial $testimonial, public string $method)
    {
    }
}