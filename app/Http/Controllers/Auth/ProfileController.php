<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Province;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Show the profile form.
     */
    public function show(): Response
    {
        $user = Auth::user();
        $provinces = Province::select('id', 'name', 'short_name', 'province_code')->get();
        $wards = Ward::select('id', 'ward_code', 'name', 'province_code')->get();

        return Inertia::render('Auth/Profile', [
            'user' => $user,
            'provinces' => $provinces,
            'wards' => $wards,
        ]);
    }

    /**
     * Update the user's profile.
     */
    public function updateProfile(ProfileUpdateRequest $request): RedirectResponse
    {
        try {
            $user = Auth::user();
            $data = $request->validated();

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $data['avatar'] = $avatarPath;
            }

            // Update user profile
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->phone = $data['phone'] ?? null;
            $user->address = $data['address'] ?? null;
            $user->province_id = $data['province_id'] ?? null;
            $user->ward_id = $data['ward_id'] ?? null;

            if (isset($data['avatar'])) {
                $user->avatar = $data['avatar'];
            }

            $user->save();

            return redirect()->route('profile.show')->with('success', 'Cập nhật thông tin thành công!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi cập nhật thông tin. Vui lòng thử lại.']);
        }
    }
}
