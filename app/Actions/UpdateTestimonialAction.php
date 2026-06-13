<?php

namespace App\Actions;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage; 

class UpdateTestimonialAction
{
    public function execute(Testimonial $testimonial, array $data): Testimonial
    {
        // Handle avatar upload
        if (isset($data['avatar']) && $data['avatar']) {
            // Delete old avatar
            if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
                Storage::disk('public')->delete($testimonial->avatar);
            }
            $data['avatar'] = $this->uploadAvatar($data['avatar']);
        }
        
        $testimonial->update($data);
        
        return $testimonial->fresh();
    }
    
    private function uploadAvatar($avatar): string
    {
        $filename = time() . '_' . uniqid() . '.' . $avatar->getClientOriginalExtension();
        $path = 'testimonials/avatars/' . date('Y/m/d');
        return $avatar->storeAs($path, $filename, 'public');
    }
}