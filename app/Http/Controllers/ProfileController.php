<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * ProfileController
 *
 * Protected by AuthMiddleware ('auth.portal').
 * Provides authenticated user-specific pages:
 * - Personal Dashboard (/profile/dashboard)
 * - Profile & Account Settings (/profile/settings)
 * - Password Management (/profile/password)
 */
class ProfileController extends Controller
{
    /**
     * Show the authenticated user's personal dashboard (GET /profile/dashboard).
     */
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = User::with([
            'applications.jobPosting',
            'jobPostings.applications',
            'events',
        ])->findOrFail(Auth::id());

        return view('profile.dashboard', compact('user'));
    }

    /**
     * Show the authenticated user's profile & account settings page (GET /profile/settings).
     */
    public function settings()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('profile.settings', compact('user'));
    }

    /**
     * Update the authenticated user's own profile information (PUT /profile/settings).
     * Strictly prevents role self-escalation.
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name'            => ['required', 'string', 'min:2', 'max:191'],
            'email'           => ['required', 'string', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            'department'      => ['required', 'string', 'max:191'],
            'graduation_year' => ['nullable', 'integer', 'min:1950', 'max:2035'],
            'current_company' => ['nullable', 'string', 'max:191'],
            'job_title'       => ['nullable', 'string', 'max:191'],
            'linkedin_url'    => ['nullable', 'url', 'max:255'],
            'skills'          => ['nullable', 'string', 'max:500'],
        ], [
            'name.required'       => 'Full name is required.',
            'email.required'      => 'Email address is required.',
            'email.email'         => 'Please enter a valid email address.',
            'email.unique'        => 'This email address is already in use by another account.',
            'department.required' => 'Faculty / Department is required.',
            'linkedin_url.url'    => 'Please enter a valid LinkedIn profile URL (https://...).',
        ]);

        // Never allow client-side role mutation from profile settings
        $user->update([
            'name'            => trim($validated['name']),
            'email'           => strtolower(trim($validated['email'])),
            'department'      => trim($validated['department']),
            'graduation_year' => $validated['graduation_year'] ?? null,
            'current_company' => !empty($validated['current_company']) ? trim($validated['current_company']) : null,
            'job_title'       => !empty($validated['job_title']) ? trim($validated['job_title']) : null,
            'linkedin_url'    => !empty($validated['linkedin_url']) ? trim($validated['linkedin_url']) : null,
            'skills'          => $validated['skills'] ?? null,
        ]);

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile settings updated successfully.',
                'data'    => $user->fresh()->toArray(),
            ]);
        }

        return redirect('/profile/settings')
            ->with('success', 'Your profile settings have been updated successfully.');
    }

    /**
     * Update the authenticated user's password (PATCH /profile/password).
     */
    public function updatePassword(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $rules = [
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        if (!empty($user->password)) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validate($rules, [
            'current_password.required' => 'Please enter your current password.',
            'password.required'         => 'New password is required.',
            'password.min'              => 'Your new password must be at least 8 characters long.',
            'password.confirmed'        => 'New password and password confirmation do not match.',
        ]);

        if (!empty($user->password) && !Hash::check($validated['current_password'], $user->password)) {
            if ($request->wantsJson() || $request->isJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Current password is incorrect.',
                ], 422);
            }

            return back()->with('error', 'The current password you entered is incorrect.');
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully.',
            ]);
        }

        return redirect('/profile/settings')
            ->with('success', 'Your account password has been updated securely.');
    }

    /**
     * Upload or replace the authenticated user's profile avatar via Cloudinary (POST /profile/avatar).
     */
    public function uploadAvatar(Request $request, ImageService $imageService)
    {
        $request->validate([
            'avatar' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
        ], [
            'avatar.required' => 'Please select a profile photo to upload.',
            'avatar.image'    => 'The selected file must be a valid image.',
            'avatar.mimes'    => 'Supported image formats: JPG, JPEG, PNG, WEBP, or GIF.',
            'avatar.max'      => 'Profile photo size must not exceed 5 MB.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $result = $imageService->uploadUserAvatar($user, $request->file('avatar'));

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => (bool) ($result['uploaded'] ?? false),
                'message' => ($result['uploaded'] ?? false)
                    ? 'Your profile photo has been uploaded to Cloudinary successfully.'
                    : 'Failed to upload image: ' . ($result['error'] ?? 'Unknown error'),
                'data'    => $result,
            ], ($result['uploaded'] ?? false) ? 200 : 422);
        }

        if (!($result['uploaded'] ?? false)) {
            return redirect('/profile/settings')
                ->with('error', 'Failed to upload profile photo: ' . ($result['error'] ?? 'Please check your Cloudinary configuration.'));
        }

        return redirect('/profile/settings')
            ->with('success', 'Your profile photo has been updated via Cloudinary.');
    }

    /**
     * Delete the authenticated user's profile avatar from Cloudinary (DELETE /profile/avatar).
     */
    public function deleteAvatar(Request $request, ImageService $imageService)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $result = $imageService->deleteUserAvatar($user);

        if ($request->wantsJson() || $request->isJson()) {
            return response()->json([
                'success' => (bool) ($result['deleted'] ?? false),
                'message' => 'Your profile photo has been removed.',
                'data'    => $result,
            ]);
        }

        return redirect('/profile/settings')
            ->with('success', 'Your profile photo has been removed successfully.');
    }
}
