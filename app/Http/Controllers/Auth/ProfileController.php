<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Order;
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

    public function orders(Request $request): Response
    {
        $user = $request->user();

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with('orderable')
            ->latest('created_at')
            ->limit(50)
            ->get([
                'id',
                'user_id',
                'orderable_type',
                'orderable_id',
                'invoice_number',
                'status',
                'currency',
                'amount',
                'meta',
                'paid_at',
                'expires_at',
                'plan_expires_at',
                'created_at',
            ]);

        $orders->each(function (Order $order) {
            // Reduce payload for known orderable types.
            if ($order->orderable instanceof \App\Models\Game) {
                $order->orderable->setVisible(['id', 'slug', 'name', 'component_name']);
            }
        });

        return Inertia::render('Auth/ProfileOrders', [
            'user' => $user,
            'orders' => $orders,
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

            // Handle base64 avatar upload
            if ($request->has('avatar') && $request->avatar) {
                // Delete old avatar if exists
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                // Process base64 image
                $avatarPath = $this->saveBase64Image($request->avatar, $user->id);
                if ($avatarPath) {
                    $data['avatar'] = $avatarPath;
                }
            }

            // Update user profile
            $user->name = $data['name'];
            $user->phone = $data['phone'] ?? null;
            $user->address = $data['address'] ?? null;
            $user->province_id = $data['province_id'] ?? null;
            $user->ward_id = $data['ward_id'] ?? null;
            $user->child_name = $data['child_name'] ?? null;
            $user->child_birth_year = $data['child_birth_year'] ?? null;
            $user->child_learning_goals = ! empty($data['child_learning_goals'])
                ? array_values($data['child_learning_goals'])
                : null;

            if (isset($data['avatar'])) {
                $user->avatar = $data['avatar'];
            }

            $user->save();

            return redirect()->route('profile.show')->with('success', 'Cập nhật thông tin thành công!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi cập nhật thông tin. Vui lòng thử lại.']);
        }
    }

    /**
     * Save base64 image to storage
     */
    private function saveBase64Image($base64String, $userId)
    {
        try {
            // Check if it's a valid base64 image
            if (preg_match('/^data:image\/(\w+);base64,/', $base64String, $type)) {
                $data = substr($base64String, strpos($base64String, ',') + 1);
                $data = base64_decode($data);
                $type = strtolower($type[1]);

                // Validate image type
                if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    return null;
                }

                // Generate unique filename
                $filename = 'avatar_' . $userId . '_' . time() . '.' . $type;
                $path = 'avatars/' . $filename;

                // Save to storage
                if (Storage::disk('public')->put($path, $data)) {
                    return $path;
                }
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
