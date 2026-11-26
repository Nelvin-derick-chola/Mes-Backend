<?php

namespace App\Actions;

use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateTestimonialAction
{
    /**
     * Execute the action to update a testimonial.
     *
     * @param Testimonial $testimonial
     * @param array<string, mixed> $data
     * @return Testimonial
     * @throws \Exception
     */
    public function execute(Testimonial $testimonial, array $data): Testimonial
    {
        // 🔥 Prepare the data
        $data = $this->prepareData($testimonial, $data);

        // 🔥 Handle avatar upload (delete old, upload new)
        if (isset($data['avatar']) && $data['avatar']) {
            // 🔥 Delete old avatar if exists
            if ($testimonial->avatar) {
                $this->deleteAvatar($testimonial->avatar);
            }

            // 🔥 Upload new avatar
            $data['avatar'] = $this->uploadAvatar($data['avatar']);
        }

        // 🔥 Update the testimonial
        $testimonial->update($data);

        // 🔥 Refresh the model to get the latest data
        return $testimonial->refresh();
    }

    /**
     * Prepare the data before updating the testimonial.
     *
     * @param Testimonial $testimonial
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected function prepareData(Testimonial $testimonial, array $data): array
    {
        // 🔥 Remove fields that shouldn't be mass-assigned
        unset($data['avatar_file'], $data['verification_token']);

        // 🔥 If email is being updated, ensure it's normalized
        if (isset($data['email']) && $data['email']) {
            $data['email'] = strtolower(trim($data['email']));
        }

        // 🔥 If is_verified is being changed to false, clear verification data
        if (isset($data['is_verified']) && $data['is_verified'] === false) {
            $data['verified_at'] = null;
            $data['verified_by'] = null;
            $data['verification_method'] = null;
            $data['verification_token'] = null;
            $data['token_expires_at'] = null;
        }

        // 🔥 If rating is being updated, ensure it's an integer
        if (isset($data['rating'])) {
            $data['rating'] = (int) $data['rating'];
        }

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

        // 🔥 Get the configured disk
        $disk = config('filesystems.default_public', 'public');

        // 🔥 Store the file
        $storedPath = $avatar->storeAs($path, $filename, $disk);

        if (!$storedPath) {
            throw new \RuntimeException('Failed to upload avatar image.');
        }

        return $storedPath;
    }

    /**
     * Delete an avatar file.
     *
     * @param string $path
     * @return bool
     */
    protected function deleteAvatar(string $path): bool
    {
        $disk = config('filesystems.default_public', 'public');

        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }

        return false;
    }
}



