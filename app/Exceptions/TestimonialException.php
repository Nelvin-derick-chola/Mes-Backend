<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class TestimonialException extends Exception
{
    protected $errors = [];
    protected $testimonialId;

public static function duplicateEmail(string $email): self
{
    return new self("A testimonial with email '{$email}' already exists.");
}

public static function alreadyVerified(): self
{
    return new self('This testimonial is already verified.');
}

public static function missingEmail(): self
{
    return new self('This testimonial does not have an email address.');
}

public static function invalidToken(): self
{
    return new self('Invalid or expired verification token.');
}
}