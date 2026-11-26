<?php

namespace App\Actions;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateTestimonialAction
{
    /**
     * Execute the action to create a new testimonial.
     *
     * @param array<string, mixed> $data
     * @return Testimonial
     * @throws \Exception
     */
    public function execute(array $data): Testimonial
    {
        // 🔥 Prepare the data
        $data = $this->prepareData($data);

        // 🔥 Handle avatar upload
        if (isset($data['avatar']) && $data['avatar']) {
            $data['avatar'] = $this->uploadAvatar($data['avatar']);
        }

        // 🔥 Create the testimonial
        $testimonial = Testimonial::create($data);

        // 🔥 Generate verification token if email provided
        if ($testimonial->email) {
            $testimonial->generateVerificationToken();
        }

        // 🔥 Refresh the model to load any default values
        return $testimonial->refresh();
    }

    /**
     * Prepare the data before creating the testimonial.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(array $data): array
    {
        // 🔥 Set default values if not provided
        if (!isset($data['is_active'])) {
            $data['is_active'] = true;
        }

        if (!isset($data['is_featured'])) {
            $data['is_featured'] = false;
        }

        if (!isset($data['is_verified'])) {
            $data['is_verified'] = false;
        }

        if (!isset($data['rating'])) {
            $data['rating'] = 5;
        }

        // 🔥 Auto-generate sort_order if not provided
        if (!isset($data['sort_order'])) {
            $data['sort_order'] = Testimonial::max('sort_order') + 1;
        }

        // 🔥 Remove any fields that shouldn't be mass-assigned
        unset($data['avatar_file'], $data['verification_token']);

        return $data;
    }

    /**
     * Upload the avatar image.
     *
     * @param mixed $avatar
     * @return string
     * @throws \Exception
     */
    protected function uploadAvatar($avatar): string
    {
        // 🔥 Generate a unique filename
        $filename = time() . '_' . Str::random(16) . '.' . $avatar->getClientOriginalExtension();

        // 🔥 Define the storage path
        $path = 'testimonials/avatars/' . date('Y/m/d');

        // 🔥 Get the configured disk (from config/filesystems.php)
        $disk = config('filesystems.default_public', 'public');

        // 🔥 Store the file
        $storedPath = $avatar->storeAs($path, $filename, $disk);

        if (!$storedPath) {
            throw new \RuntimeException('Failed to upload avatar image.');
        }

        return $storedPath;
    }

    /**
     * Delete an avatar file (utility method).
     *
     * @param string $path
     * @return bool
     */
    public function deleteAvatar(string $path): bool
    {
        $disk = config('filesystems.default_public', 'public');

        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }
}