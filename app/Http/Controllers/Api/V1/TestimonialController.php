<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Testimonial\StoreTestimonialRequest;
use App\Http\Requests\Testimonial\UpdateTestimonialRequest;
use App\Http\Requests\Testimonial\VerifyTestimonialRequest;
use App\Http\Resources\TestimonialResource;
use App\Http\Resources\TestimonialCollection;
use App\Services\TestimonialService;
use App\Models\Testimonial;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private TestimonialService $testimonialService
    ) {}




    // ──────────────────────────────────────────────────────────────
    // PUBLIC METHODS (No authentication required)
    // ──────────────────────────────────────────────────────────────


    //Get all active testimonials (public endpoint).
    public function all(): JsonResponse
    {
        $testimonials = $this->testimonialService->getActiveForFrontend();

        return $this->success(
            TestimonialResource::collection($testimonials),
            'Testimonials retrieved successfully'
        );
    }

    //Get featured testimonials (public endpoint).
    public function featured(): JsonResponse
    {
        $testimonials = $this->testimonialService->getFeatured();

        return $this->success(
            TestimonialResource::collection($testimonials),
            'Featured testimonials retrieved successfully'
        );
    }

    //Get testimonials by minimum rating (public endpoint).
    public function byRating(Request $request): JsonResponse
    {
        $minRating = $request->get('min', 4);
        $testimonials = $this->testimonialService->getByRating((int) $minRating);

        return $this->success(
            TestimonialResource::collection($testimonials),
            'Testimonials by rating retrieved successfully'
        );
    }

    //Get testimonial statistics (public endpoint).
    public function stats(): JsonResponse
    {
        $stats = $this->testimonialService->getStats();

        return $this->success($stats, 'Testimonial statistics retrieved successfully');
    }

    //Get a single testimonial (public endpoint)
    public function show(Testimonial $testimonial): JsonResponse
    {
        // ✅ Only show active testimonials to the public
        if (!$testimonial->is_active || !$testimonial->is_verified) {
            return $this->error('Testimonial not available', [], 404);
        }

        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial retrieved successfully'
        );
    }

    //Verify testimonial by email token (public endpoint).
    public function verifyByToken(VerifyTestimonialRequest $request): JsonResponse
    {
        $testimonial = $this->testimonialService->verifyByToken($request->validated()['token']);

        if (!$testimonial) {
            return $this->error('Invalid or expired verification token', [], 404);
        }

        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial verified successfully'
        );
    }


    


    // ──────────────────────────────────────────────────────────────
    // ADMIN METHODS (Authentication + Authorization required)
    // ──────────────────────────────────────────────────────────────

    //Get paginated list for admin.
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Testimonial::class);

        $perPage = min($request->get('per_page', 20), 100);
        $testimonials = $this->testimonialService->getPaginated($perPage);

        return $this->success(
            new TestimonialCollection($testimonials),
            'Testimonials retrieved successfully'
        );
    }

    //Create new testimonial.
    public function store(StoreTestimonialRequest $request): JsonResponse
    {
        $this->authorize('create', Testimonial::class);

        $testimonial = $this->testimonialService->create($request->validated());

        // 🔥 Send verification email if email provided and not verified
        if ($testimonial->email && !$testimonial->is_verified) {
            $this->testimonialService->sendVerificationEmail($testimonial);
        }

        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial created successfully',
            201
        );
    }

    //Update testimonial (admin).
    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial): JsonResponse
    {
        $this->authorize('update', $testimonial);

        $updatedTestimonial = $this->testimonialService->update($testimonial, $request->validated());

        return $this->success(
            new TestimonialResource($updatedTestimonial),
            'Testimonial updated successfully'
        );
    }

    //Delete testimonial (admin).
    public function destroy(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('delete', $testimonial);

        $this->testimonialService->delete($testimonial);

        return $this->success(null, 'Testimonial deleted successfully');
    }

    //Toggle active status (admin).
    public function toggleActive(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('update', $testimonial);

        $updatedTestimonial = $this->testimonialService->toggleActive($testimonial);

        return $this->success(
            new TestimonialResource($updatedTestimonial),
            $updatedTestimonial->is_active ? 'Testimonial activated' : 'Testimonial deactivated'
        );
    }

    //Toggle featured status (admin).
    public function toggleFeatured(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('update', $testimonial);

        $updatedTestimonial = $this->testimonialService->toggleFeatured($testimonial);

        return $this->success(
            new TestimonialResource($updatedTestimonial),
            $updatedTestimonial->is_featured ? 'Testimonial featured' : 'Testimonial unfeatured'
        );
    }

    //Verify testimonial (admin).
    public function verify(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('update', $testimonial);

        $verifiedTestimonial = $this->testimonialService->verify($testimonial, 'admin');

        return $this->success(
            new TestimonialResource($verifiedTestimonial),
            'Testimonial verified successfully'
        );
    }

    //Resend verification email (admin).
    public function resendVerification(Testimonial $testimonial): JsonResponse
    {
        $this->authorize('update', $testimonial);

        if (!$testimonial->email) {
            return $this->error('No email address associated with this testimonial', [], 422);
        }

        if ($testimonial->is_verified) {
            return $this->error('Testimonial is already verified', [], 422);
        }

        $this->testimonialService->sendVerificationEmail($testimonial);

        return $this->success(null, 'Verification email sent successfully');
    }
}