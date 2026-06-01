<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function show()
    {
        return Inertia::render('Auth/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Always use "remember me" so users stay logged in across session idle expiry
        // (session cookie lifetime is controlled by SESSION_LIFETIME; remember token restores login).
        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();

            // Tạm tắt — cho phép đăng nhập nhiều thiết bị (không giới hạn 1 session).
            // Auth::logoutOtherDevices($request->password);

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
