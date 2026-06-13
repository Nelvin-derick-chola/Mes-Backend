<?php

namespace App\Services;

use App\Models\Testimonial;
use App\Actions\CreateTestimonialAction;
use App\Actions\UpdateTestimonialAction;
use App\Actions\VerifyTestimonialAction;
use App\Events\TestimonialCreated;
use App\Events\TestimonialUpdated;
use App\Events\TestimonialDeleted;
use App\Events\TestimonialVerified;
use App\Exceptions\TestimonialException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class TestimonialService
{
    public function __construct(
        private CreateTestimonialAction $createAction,
        private UpdateTestimonialAction $updateAction,
        private VerifyTestimonialAction $verifyAction
    ) {}
    
    public function create(array $data): Testimonial
    {
        try {
            DB::beginTransaction();
            
            // Check for duplicate email if email exists
            if (isset($data['email']) && $data['email']) {
                $exists = Testimonial::where('email', $data['email'])->exists();
                if ($exists) {
                    throw TestimonialException::duplicateEmail($data['email']);
                }
            }
            
            $testimonial = $this->createAction->execute($data);
            
            DB::commit();
            
            // Fire event
            event(new TestimonialCreated($testimonial));
            
            return $testimonial;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create testimonial', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            throw $e;
        }
    }
    
    public function update(Testimonial $testimonial, array $data): Testimonial
    {
        try {
            DB::beginTransaction();
            
            $oldData = $testimonial->toArray();
            $testimonial = $this->updateAction->execute($testimonial, $data);
            
            DB::commit();
            
            // Fire event with changes
            $changes = array_diff_assoc($testimonial->toArray(), $oldData);
            event(new TestimonialUpdated($testimonial, $changes));
            
            return $testimonial;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update testimonial', [
                'testimonial_id' => $testimonial->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    public function delete(Testimonial $testimonial): bool
    {
        try {
            DB::beginTransaction();
            
            // Delete avatar if exists
            if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
                Storage::disk('public')->delete($testimonial->avatar);
            }
            
            $result = $testimonial->delete();
            
            DB::commit();
            
            // Fire event
            event(new TestimonialDeleted($testimonial));
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete testimonial', [
                'testimonial_id' => $testimonial->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        return Testimonial::ordered()->paginate($perPage);
    }
    
    public function getActiveForFrontend(): Collection
    {
        return Testimonial::active()
            ->verified()
            ->ordered()
            ->get();
    }
    
    public function getFeatured(): Collection
    {
        return Testimonial::active()
            ->verified()
            ->featured()
            ->ordered()
            ->take(6)
            ->get();
    }
    
    public function getByRating(int $minRating = 4): Collection
    {
        return Testimonial::active()
            ->verified()
            ->byRating($minRating)
            ->ordered()
            ->get();
    }
    
    public function toggleActive(Testimonial $testimonial): Testimonial
    {
        $testimonial->update(['is_active' => !$testimonial->is_active]);
        return $testimonial;
    }
    
    public function toggleFeatured(Testimonial $testimonial): Testimonial
    {
        $testimonial->update(['is_featured' => !$testimonial->is_featured]);
        return $testimonial;
    }
    
    public function verify(Testimonial $testimonial, string $method = 'admin'): Testimonial
    {
        if ($testimonial->is_verified) {
            throw TestimonialException::alreadyVerified();
        }
        
        $testimonial = $this->verifyAction->execute($testimonial, $method);
        
        // Fire verification event
        event(new TestimonialVerified($testimonial, $method));
        
        return $testimonial;
    }
    
    public function sendVerificationEmail(Testimonial $testimonial): void
    {
        if (!$testimonial->email) {
            throw TestimonialException::missingEmail();
        }
        
        if ($testimonial->is_verified) {
            throw TestimonialException::alreadyVerified();
        }
        
        $this->verifyAction->sendVerificationEmail($testimonial);
    }
    
    public function verifyByToken(string $token): ?Testimonial
    {
        $testimonial = $this->verifyAction->verifyByToken($token);
        
        if (!$testimonial) {
            throw TestimonialException::invalidToken();
        }
        
        return $testimonial;
    }
    
    public function getStats(): array
    {
        return [
            'total' => Testimonial::count(),
            'active' => Testimonial::active()->count(),
            'verified' => Testimonial::verified()->count(),
            'featured' => Testimonial::featured()->count(),
            'average_rating' => (float) Testimonial::active()->verified()->avg('rating') ?? 0,
            'ratings_distribution' => [
                5 => Testimonial::where('rating', 5)->count(),
                4 => Testimonial::where('rating', 4)->count(),
                3 => Testimonial::where('rating', 3)->count(),
                2 => Testimonial::where('rating', 2)->count(),
                1 => Testimonial::where('rating', 1)->count(),
            ],
        ];
    }
}