<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class UserDashboardController extends Controller
{
    /**
     * GET /api/user/profile
     * Return the authenticated user's profile.
     */
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * PUT /api/user/profile
     * Update the authenticated user's profile (editable fields only).
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'address'     => 'nullable|string|max:500',
            'bio'         => 'nullable|string|max:1000',
            'country'     => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'tax_id'      => 'nullable|string|max:50',
        ]);

        $user->update($validated);

        return response()->json($user->fresh());
    }

    /**
     * POST /api/user/avatar
     * Upload/update avatar (frontend sends multipart with _method=PUT).
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $user = $request->user();

        if ($request->hasFile('avatar')) {
            // Delete old avatar if it exists on disk
            if ($user->avatar && !filter_var($user->avatar, FILTER_VALIDATE_URL)) {
                if (Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $path]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Avatar updated successfully',
            'avatar'  => $user->fresh()->avatar,
        ]);
    }

    /**
     * POST /api/user/change-password
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password'          => 'required|string',
            'new_password'              => ['required', 'string', 'confirmed', Password::min(8)],
            'new_password_confirmation' => 'required|string',
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.',
                'errors'  => ['current_password' => ['Current password is incorrect.']],
            ], 422);
        }

        $user->update(['password' => $validated['new_password']]);

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully.',
        ]);
    }
}
