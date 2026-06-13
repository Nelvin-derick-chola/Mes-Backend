<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Testimonial\StoreTestimonialRequest;
use App\Http\Requests\Testimonial\UpdateTestimonialRequest;
use App\Http\Resources\TestimonialCollection;
use App\Http\Resources\TestimonialResource;
use App\Services\TestimonialService;
use App\Models\Testimonial;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TestimonialController extends Controller
{
    use ApiResponseTrait;
    
    public function __construct(
        private TestimonialService $testimonialService
    ) {}
    
    /**
     * Get paginated list for admin
     */
    public function index(): JsonResponse
    {
        $testimonials = $this->testimonialService->getPaginated();
        return $this->success(
            new TestimonialCollection($testimonials),
            'Testimonials retrieved successfully'
        );
    }
    
    /**
     * Get all active testimonials for frontend
     */
    public function all(): JsonResponse
    {
        $testimonials = $this->testimonialService->getActiveForFrontend();
        return $this->success(
            TestimonialResource::collection($testimonials),
            'Testimonials retrieved successfully'
        );
    }
    
    /**
     * Get featured testimonials
     */
    public function featured(): JsonResponse
    {
        $testimonials = $this->testimonialService->getFeatured();
        return $this->success(
            TestimonialResource::collection($testimonials),
            'Featured testimonials retrieved successfully'
        );
    }
    
    /**
     * Get testimonials by minimum rating
     */
    public function byRating(Request $request): JsonResponse
    {
        $minRating = $request->get('min', 4);
        $testimonials = $this->testimonialService->getByRating((int) $minRating);
        return $this->success(
            TestimonialResource::collection($testimonials),
            'Testimonials by rating retrieved successfully'
        );
    }
    
    /**
     * Get testimonial stats
     */
    public function stats(): JsonResponse
    {
        $stats = $this->testimonialService->getStats();
        return $this->success($stats, 'Testimonial statistics retrieved successfully');
    }
    
    /**
     * Create new testimonial
     */
    public function store(StoreTestimonialRequest $request): JsonResponse
    {
        $testimonial = $this->testimonialService->create($request->validated());
        
        // Send verification email if email provided
        if ($testimonial->email && !$testimonial->is_verified) {
            $this->testimonialService->sendVerificationEmail($testimonial);
        }
        
        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial created successfully',
            201
        );
    }
    
    /**
     * Get single testimonial
     */
    public function show(Testimonial $testimonial): JsonResponse
    {
        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial retrieved successfully'
        );
    }
    
/**
 * Update testimonial
 */
public function update(UpdateTestimonialRequest $request, $id): JsonResponse
{
    // ✅ Debug logging
    Log::info('=== UPDATE METHOD CALLED ===');
    Log::info('Received ID: ' . $id);
    
    // Try to find by UUID
    $testimonial = Testimonial::where('uuid', $id)->first();
    
    if (!$testimonial) {
        Log::error('Testimonial not found with UUID: ' . $id);
        
        // List all UUIDs for debugging
        $allUuids = Testimonial::pluck('uuid')->toArray();
        Log::info('Available UUIDs: ', $allUuids);
        
        return response()->json([
            'success' => false,
            'message' => 'Testimonial not found with UUID: ' . $id,
            'available_uuids' => $allUuids
        ], 404);
    }
    
    Log::info('Found testimonial: ' . $testimonial->id);
    
    $testimonial = $this->testimonialService->update($testimonial, $request->validated());
    
    return $this->success(
        new TestimonialResource($testimonial),
        'Testimonial updated successfully'
    );
}
    
    /**
     * Delete testimonial
     */
    public function destroy(Testimonial $testimonial): JsonResponse
    {
        $this->testimonialService->delete($testimonial);
        return $this->success(null, 'Testimonial deleted successfully');
    }
    
    /**
     * Toggle active status
     */
    public function toggleActive(Testimonial $testimonial): JsonResponse
    {
        $testimonial = $this->testimonialService->toggleActive($testimonial);
        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial status updated successfully'
        );
    }
    
    /**
     * Toggle featured status
     */
    public function toggleFeatured(Testimonial $testimonial): JsonResponse
    {
        $testimonial = $this->testimonialService->toggleFeatured($testimonial);
        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial featured status updated successfully'
        );
    }
    
    /**
     * Verify testimonial (Admin)
     */
    public function verify(Testimonial $testimonial): JsonResponse
    {
        $testimonial = $this->testimonialService->verify($testimonial, 'admin');
        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial verified successfully'
        );
    }
    
    /**
     * Verify testimonial by email token (Public)
     */
    public function verifyByToken(Request $request): JsonResponse
    {
        $token = $request->get('token');
        
        if (!$token) {
            return $this->error('Verification token required', [], 422);
        }
        
        $testimonial = $this->testimonialService->verifyByToken($token);
        
        if (!$testimonial) {
            return $this->error('Invalid or expired verification token', [], 404);
        }
        
        return $this->success(
            new TestimonialResource($testimonial),
            'Testimonial verified successfully'
        );
    }
    
    /**
     * Resend verification email
     */
    public function resendVerification(Testimonial $testimonial): JsonResponse
    {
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