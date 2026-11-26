<?php

namespace App\Actions;

use App\Models\Testimonial;

class ToggleTestimonialFeaturedAction
{
    /**
     * Execute the action to toggle the featured status of a testimonial.
     *
     * @param Testimonial $testimonial
     * @return Testimonial
     */
    public function execute(Testimonial $testimonial): Testimonial
    {
        $testimonial->is_featured = !$testimonial->is_featured;
        $testimonial->save();

        return $testimonial->refresh();
    }
}