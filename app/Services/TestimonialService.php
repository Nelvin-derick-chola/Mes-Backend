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
use Illuminate\Support\Facades\Cache;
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

    // ──────────────────────────────────────────────────────────────
    // READ METHODS (with caching)
    // ──────────────────────────────────────────────────────────────

    /**
     * Get paginated testimonials (admin).
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginated(int $perPage = 20): LengthAwarePaginator
    {
        $cacheKey = 'testimonials_admin_' . $perPage;

        return Cache::remember($cacheKey, 3600, function () use ($perPage) {
            return Testimonial::ordered()->paginate($perPage);
        });
    }

    /**
     * Get active testimonials for frontend.
     *
     * @return Collection
     */
    public function getActiveForFrontend(): Collection
    {
        return Cache::remember('testimonials_active', 3600, function () {
            return Testimonial::active()
                ->verified()
                ->ordered()
                ->get();
        });
    }

    /**
     * Get featured testimonials.
     *
     * @return Collection
     */
    public function getFeatured(): Collection
    {
        return Cache::remember('testimonials_featured', 3600, function () {
            return Testimonial::active()
                ->verified()
                ->featured()
                ->ordered()
                ->take(6)
                ->get();
        });
    }

    /**
     * Get testimonials by minimum rating.
     *
     * @param int $minRating
     * @return Collection
     */
    public function getByRating(int $minRating = 4): Collection
    {
        $cacheKey = 'testimonials_rating_' . $minRating;

        return Cache::remember($cacheKey, 3600, function () use ($minRating) {
            return Testimonial::active()
                ->verified()
                ->byRating($minRating)
                ->ordered()
                ->get();
        });
    }

    /**
     * Get testimonial statistics.
     *
     * @return array
     */
    public function getStats(): array
    {
        return Cache::remember('testimonials_stats', 3600, function () {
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
        });
    }

    // ──────────────────────────────────────────────────────────────
    // WRITE METHODS (with transactions and events)
    // ──────────────────────────────────────────────────────────────

    /**
     * Create a new testimonial.
     *
     * @param array<string, mixed> $data
     * @return Testimonial
     */
    public function create(array $data): Testimonial
    {
        // 🔥 Check for duplicate email before transaction
        if (isset($data['email']) && $data['email']) {
            $exists = Testimonial::where('email', $data['email'])->exists();
            if ($exists) {
                throw TestimonialException::duplicateEmail($data['email']);
            }
        }

        $testimonial = DB::transaction(function () use ($data) {
            $testimonial = $this->createAction->execute($data);
            $this->clearCache();
            return $testimonial;
        });

        event(new TestimonialCreated($testimonial));

        Log::info('Testimonial created', [
            'testimonial_id' => $testimonial->id,
            'name' => $testimonial->name,
            'email' => $testimonial->email,
            'user_id' => auth()->id(),
        ]);

        return $testimonial;
    }

    /**
     * Update an existing testimonial.
     *
     * @param Testimonial $testimonial
     * @param array<string, mixed> $data
     * @return Testimonial
     */
    public function update(Testimonial $testimonial, array $data): Testimonial
    {
        $oldData = $testimonial->toArray();

        $updatedTestimonial = DB::transaction(function () use ($testimonial, $data) {
            $updated = $this->updateAction->execute($testimonial, $data);
            $this->clearCache();
            return $updated;
        });

        // 🔥 Compute changes
        $changes = array_diff_assoc($updatedTestimonial->toArray(), $oldData);

        event(new TestimonialUpdated($updatedTestimonial, $changes));

        Log::info('Testimonial updated', [
            'testimonial_id' => $updatedTestimonial->id,
            'name' => $updatedTestimonial->name,
            'changes' => array_keys($changes),
            'user_id' => auth()->id(),
        ]);

        return $updatedTestimonial;
    }

    /**
     * Delete a testimonial (soft delete).
     *
     * @param Testimonial $testimonial
     * @return bool
     */
    public function delete(Testimonial $testimonial): bool
    {
        $result = DB::transaction(function () use ($testimonial) {
            // 🔥 Delete avatar if exists
            if ($testimonial->avatar && Storage::disk('public')->exists($testimonial->avatar)) {
                Storage::disk('public')->delete($testimonial->avatar);
            }

            $result = $testimonial->delete();
            $this->clearCache();
            return $result;
        });

        if ($result) {
            event(new TestimonialDeleted($testimonial));

            Log::info('Testimonial deleted', [
                'testimonial_id' => $testimonial->id,
                'name' => $testimonial->name,
                'user_id' => auth()->id(),
            ]);
        }

        return $result;
    }

    /**
     * Toggle active status.
     *
     * @param Testimonial $testimonial
     * @return Testimonial
     */
    public function toggleActive(Testimonial $testimonial): Testimonial
    {
        return DB::transaction(function () use ($testimonial) {
            $testimonial->is_active = !$testimonial->is_active;
            $testimonial->save();
            $this->clearCache();
            return $testimonial->refresh();
        });
    }

    /**
     * Toggle featured status.
     *
     * @param Testimonial $testimonial
     * @return Testimonial
     */
    public function toggleFeatured(Testimonial $testimonial): Testimonial
    {
        return DB::transaction(function () use ($testimonial) {
            $testimonial->is_featured = !$testimonial->is_featured;
            $testimonial->save();
            $this->clearCache();
            return $testimonial->refresh();
        });
    }

    /**
     * Verify testimonial (admin).
     *
     * @param Testimonial $testimonial
     * @param string $method
     * @return Testimonial
     */
    public function verify(Testimonial $testimonial, string $method = 'admin'): Testimonial
    {
        if ($testimonial->is_verified) {
            throw TestimonialException::alreadyVerified();
        }

        $verifiedTestimonial = DB::transaction(function () use ($testimonial, $method) {
            $verified = $this->verifyAction->execute($testimonial, $method);
            $this->clearCache();
            return $verified;
        });

        event(new TestimonialVerified($verifiedTestimonial, $method));

        Log::info('Testimonial verified', [
            'testimonial_id' => $verifiedTestimonial->id,
            'name' => $verifiedTestimonial->name,
            'method' => $method,
            'user_id' => auth()->id(),
        ]);

        return $verifiedTestimonial;
    }

    /**
     * Verify testimonial by email token (public).
     *
     * @param string $token
     * @return Testimonial|null
     */
    public function verifyByToken(string $token): ?Testimonial
    {
        $testimonial = $this->verifyAction->verifyByToken($token);

        if (!$testimonial) {
            throw TestimonialException::invalidToken();
        }

        // 🔥 Clear cache after verification
        $this->clearCache();

        Log::info('Testimonial verified by token', [
            'testimonial_id' => $testimonial->id,
            'name' => $testimonial->name,
            'email' => $testimonial->email,
        ]);

        return $testimonial;
    }

    /**
     * Send verification email.
     *
     * @param Testimonial $testimonial
     * @return void
     */
    public function sendVerificationEmail(Testimonial $testimonial): void
    {
        if (!$testimonial->email) {
            throw TestimonialException::missingEmail();
        }

        if ($testimonial->is_verified) {
            throw TestimonialException::alreadyVerified();
        }

        $this->verifyAction->sendVerificationEmail($testimonial);

        Log::info('Verification email sent', [
            'testimonial_id' => $testimonial->id,
            'email' => $testimonial->email,
            'user_id' => auth()->id(),
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    // PRIVATE HELPERS
    // ──────────────────────────────────────────────────────────────

    /**
     * Clear all testimonial-related caches.
     *
     * @return void
     */
    private function clearCache(): void
    {
        Cache::forget('testimonials_admin_*');
        Cache::forget('testimonials_active');
        Cache::forget('testimonials_featured');
        Cache::forget('testimonials_rating_*');
        Cache::forget('testimonials_stats');

        if (config('cache.default') === 'redis') {
            Cache::tags(['testimonials'])->flush();
        } else {
            // 🔥 For file/database, flush all (or use a prefix approach)
            Cache::flush();
        }
    }
}