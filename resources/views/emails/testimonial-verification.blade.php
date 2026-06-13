<!DOCTYPE html>
<html>
<head>
    <title>Verify Your Testimonial</title>
</head>
<body>
    <h2>Thank you for your feedback!</h2>
    <p>Dear {{ $testimonial->name }},</p>
    <p>Thank you for sharing your experience with Mercury Express Logistics.</p>
    <p>Please click the link below to verify your testimonial:</p>
    <p>
        <a href="{{ url('/api/v1/testimonials/verify?token=' . $token) }}">
            Verify My Testimonial
        </a>
    </p>
    <p>This link will expire in 7 days.</p>
    <p>If you did not submit this testimonial, please ignore this email.</p>
    <br>
    <p>Best regards,<br>Mercury Express Logistics Team</p>
</body>
</html>