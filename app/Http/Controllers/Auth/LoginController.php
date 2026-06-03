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
        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'password' => ['required'],
        ]);

        $login = trim($validated['email']);
        $password = $validated['password'];

        $credentials = ['password' => $password];

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $credentials['email'] = $login;
        } else {
            $phone = $this->normalizePhoneForLogin($login);
            if ($phone === null) {
                return back()->withErrors([
                    'email' => 'Số điện thoại không hợp lệ.',
                ])->onlyInput('email');
            }
            $credentials['phone'] = $phone;
        }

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

    /**
     * Chuẩn hóa SĐT VN về dạng 0 + 9 chữ số (khớp profile: ^0[0-9]{9}$).
     */
    private function normalizePhoneForLogin(string $input): ?string
    {
        $digits = preg_replace('/\D+/', '', $input);
        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '84') && strlen($digits) >= 11) {
            $digits = '0'.substr($digits, 2);
        }

        if (strlen($digits) === 9 && $digits[0] !== '0') {
            $digits = '0'.$digits;
        }

        if (preg_match('/^0[0-9]{9}$/', $digits) !== 1) {
            return null;
        }

        return $digits;
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
