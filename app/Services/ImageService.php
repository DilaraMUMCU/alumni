<?php

namespace App\Services;

use App\Models\User;
use App\OutServices\CloudinaryImageService;
use Illuminate\Http\UploadedFile;

/**
 * ImageService (Service Layer)
 *
 * Orchestrates domain-level media uploads (user avatars, company logos, event banners)
 * and delegates cloud storage & CDN delivery to CloudinaryImageService (OutServices Layer).
 */
class ImageService
{
    public function __construct(
        protected CloudinaryImageService $cloudinary
    ) {}

    /**
     * Upload and attach an optimized profile avatar for the given user.
     */
    public function uploadUserAvatar(User $user, UploadedFile $file): array
    {
        $folder = trim((string) config('services.cloudinary.upload_folder', 'alumni'), '/') . '/avatars';
        $publicId = 'user_' . $user->id . '_avatar';

        $result = $this->cloudinary->upload($file, [
            'folder'     => $folder,
            'public_id'  => $publicId,
            'overwrite'  => true,
            'invalidate' => true,
            'tags'       => ['alumni', 'avatar', 'user-' . $user->id],
        ]);

        if (!empty($result['uploaded'])) {
            $deliveryUrl = $this->cloudinary->buildOptimizedUrl(
                $result['public_id'],
                'c_fill,g_face,w_256,h_256,f_auto,q_auto'
            );

            $user->avatar_url = $deliveryUrl;
            $user->avatar_public_id = $result['public_id'];
            $user->save();

            $result['avatar_url'] = $deliveryUrl;
        }

        return $result;
    }

    /**
     * Remove the user's avatar from Cloudinary and clear database fields.
     */
    public function deleteUserAvatar(User $user): array
    {
        $publicId = $user->avatar_public_id;
        $result = ['deleted' => true, 'provider' => 'cloudinary', 'error' => null];

        if (!empty($publicId) && $this->cloudinary->isConfigured()) {
            $result = $this->cloudinary->destroy($publicId, true);
        }

        $user->avatar_url = null;
        $user->avatar_public_id = null;
        $user->save();

        return $result;
    }

    /**
     * Upload a general portal image asset (company logo, event banner, announcement image).
     */
    public function uploadMedia(UploadedFile|string $file, string $subFolder = 'media', array $tags = []): array
    {
        $baseFolder = trim((string) config('services.cloudinary.upload_folder', 'alumni'), '/');
        $folder = $baseFolder . '/' . trim($subFolder, '/');

        return $this->cloudinary->upload($file, [
            'folder'     => $folder,
            'overwrite'  => false,
            'invalidate' => true,
            'tags'       => array_merge(['alumni'], $tags),
        ]);
    }

    /**
     * Return Cloudinary provider configuration status.
     */
    public function providerStatus(): array
    {
        return $this->cloudinary->providerStatus();
    }
}
