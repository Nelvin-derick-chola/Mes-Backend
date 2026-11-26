<?php

namespace App\Actions;

use App\Models\Testimonial;
use App\Mail\TestimonialVerificationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class VerifyTestimonialAction
{
    /**
     * The number of days the verification token is valid.
     *
     * @var int
     */
    protected const TOKEN_VALID_DAYS = 7;

    /**
     * Execute the action to verify a testimonial (admin).
     *
     * @param Testimonial $testimonial
     * @param string $method
     * @return Testimonial
     */
    public function execute(Testimonial $testimonial, string $method = 'admin'): Testimonial
    {
        $testimonial->markAsVerified($method);

        Log::info('Testimonial verified via action', [
            'testimonial_id' => $testimonial->id,
            'method' => $method,
            'user_id' => auth()->id(),
        ]);

        return $testimonial->refresh();
    }

    /**
     * Send a verification email to the testimonial's email address.
     *
     * @param Testimonial $testimonial
     * @return void
     * @throws \Exception
     */
    public function sendVerificationEmail(Testimonial $testimonial): void
    {
        // 🔥 Ensure the testimonial has an email
        if (!$testimonial->email) {
            throw new \RuntimeException('Cannot send verification email: testimonial has no email address.');
        }

        // 🔥 Check if already verified
        if ($testimonial->is_verified) {
            throw new \RuntimeException('Cannot send verification email: testimonial is already verified.');
        }

        // 🔥 Generate a new verification token
        $token = $testimonial->generateVerificationToken(self::TOKEN_VALID_DAYS);

        // 🔥 Send the email
        try {
            Mail::to($testimonial->email)->send(new TestimonialVerificationMail($testimonial, $token));

            Log::info('Verification email sent via action', [
                'testimonial_id' => $testimonial->id,
                'email' => $testimonial->email,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send verification email', [
                'testimonial_id' => $testimonial->id,
                'email' => $testimonial->email,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Verify a testimonial by email token (public endpoint).
     *
     * @param string $token
     * @return Testimonial|null
     */
    public function verifyByToken(string $token): ?Testimonial
    {
        // 🔥 Find testimonial by valid token
        $testimonial = Testimonial::where('verification_token', $token)
            ->where('token_expires_at', '>', now())
            ->first();

        // 🔥 Return null if no valid testimonial found
        if (!$testimonial) {
            Log::warning('Invalid or expired verification token used', [
                'token_preview' => substr($token, 0, 10) . '...',
            ]);
            return null;
        }

        // 🔥 Mark as verified
        $testimonial->markAsVerified('email');

        Log::info('Testimonial verified via token', [
            'testimonial_id' => $testimonial->id,
            'email' => $testimonial->email,
        ]);

        return $testimonial;
    }

    /**
     * Get the token validity period in days.
     *
     * @return int
     */
    public function getTokenValidityDays(): int
    {
        return self::TOKEN_VALID_DAYS;
    }
}