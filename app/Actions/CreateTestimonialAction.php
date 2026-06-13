<?php

namespace App\Actions;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateTestimonialAction
{
    public function execute(array $data): Testimonial
    {
        // Handle avatar upload
        if (isset($data['avatar']) && $data['avatar']) {
            $data['avatar'] = $this->uploadAvatar($data['avatar']);
        }
        
        // Generate verification token if email provided
        if (isset($data['email']) && $data['email']) {
            $testimonial = Testimonial::create($data);
            $testimonial->generateVerificationToken();
            return $testimonial;
        }
        
        return Testimonial::create($data);
    }
    
    private function uploadAvatar($avatar): string
    {
        $filename = time() . '_' . uniqid() . '.' . $avatar->getClientOriginalExtension();
        $path = 'testimonials/avatars/' . date('Y/m/d');
        return $avatar->storeAs($path, $filename, 'public');
    }
}