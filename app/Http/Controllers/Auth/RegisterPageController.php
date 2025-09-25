<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\Province;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class RegisterPageController extends Controller
{
    /**
     * Show the registration form.
     */
    public function show(): Response
    {
        $provinces = Province::select('id', 'name', 'short_name', 'province_code')->get();
        $wards = Ward::select('id', 'ward_code', 'name', 'province_code')->get();

        return Inertia::render('Auth/Register', [
            'provinces' => $provinces,
            'wards' => $wards
        ]);
    }

    /**
     * Handle registration.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'province_id' => $request->province_id,
                'ward_id' => $request->ward_id,
                'type' => 1, // Default to member
            ]);

            // Auto login after successful registration
            Auth::login($user);

            return redirect('/')->with('success', 'Đăng ký thành công! Bạn đã được đăng nhập tự động.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi đăng ký. Vui lòng thử lại.']);
        }
    }
}
