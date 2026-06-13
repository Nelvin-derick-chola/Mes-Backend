<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class TestimonialException extends Exception
{
    protected $errors = [];
    protected $testimonialId;

    public static function notFound(string $uuid): self
    {
        $exception = new static("Testimonial with UUID {$uuid} not found");
        $exception->errors = ['testimonial' => ['Testimonial not found']];
        return $exception;
    }

    public static function missingEmail(): self
    {
        $exception = new static("Cannot send verification email - no email address provided");
        $exception->errors = ['email' => ['Email address is required for verification']];
        return $exception;
    }

    public static function alreadyVerified(): self
    {
        $exception = new static("Testimonial is already verified");
        $exception->errors = ['verification' => ['This testimonial has already been verified']];
        return $exception;
    }

    public static function invalidToken(): self
    {
        $exception = new static("Invalid or expired verification token");
        $exception->errors = ['token' => ['The verification token is invalid or has expired']];
        return $exception;
    }

    public static function duplicateEmail(string $email): self
    {
        $exception = new static("A testimonial with email {$email} already exists");
        $exception->errors = ['email' => ['This email has already submitted a testimonial']];
        return $exception;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => $this->errors
        ], $this->getCode() ?: 422);
    }
}