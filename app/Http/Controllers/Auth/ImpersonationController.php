<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function leave(Request $request): RedirectResponse
    {
        $impersonatorId = $request->session()->pull('impersonator_id');

        if ($impersonatorId === null) {
            return redirect()->route('home.page');
        }

        $admin = User::query()->find($impersonatorId);

        if ($admin === null || ! $admin->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Phiên proxy không hợp lệ. Vui lòng đăng nhập lại.');
        }

        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã thoát proxy, quay lại tài khoản admin.');
    }
}
