<?php

namespace App\Actions;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestimonialVerificationMail;

class VerifyTestimonialAction
{
    public function execute(Testimonial $testimonial, string $method = 'admin'): Testimonial
    {
        $testimonial->markAsVerified($method);
        
        return $testimonial->fresh();
    }
    
    public function sendVerificationEmail(Testimonial $testimonial): void
    {
        $token = $testimonial->generateVerificationToken();
        
        Mail::to($testimonial->email)->send(new TestimonialVerificationMail($testimonial, $token));
    }
    
    public function verifyByToken(string $token): ?Testimonial
    {
        $testimonial = Testimonial::where('verification_token', $token)
            ->where('token_expires_at', '>', now())
            ->first();
        
        if (!$testimonial) {
            return null;
        }
        
        $testimonial->markAsVerified('email');
        
        return $testimonial;
    }
}