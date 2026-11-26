<?php

namespace App\Actions;

use App\Models\Testimonial;

class ToggleTestimonialActiveAction
{
    /**
     * Execute the action to toggle the active status of a testimonial.
     *
     * @param Testimonial $testimonial
     * @return Testimonial
     */
    public function execute(Testimonial $testimonial): Testimonial
    {
        $testimonial->is_active = !$testimonial->is_active;
        $testimonial->save();

        return $testimonial->refresh();
    }
}