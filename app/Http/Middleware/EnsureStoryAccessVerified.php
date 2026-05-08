<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoryAccessVerified
{
    /**
     * Áp dụng cho các route có prefix /stories/* (trừ trang xác thực).
     * - Bắt buộc user đã đăng nhập, đã xác thực email (email_verified_at != null)
     *   và đã được admin kích hoạt thủ công (is_manual_verify = true).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        if ($user->email_verified_at === null || $user->is_manual_verify !== true) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Tài khoản chưa được xác thực để truy cập mục Stories.',
                ], 403);
            }

            return redirect()->route('stories-access.verify.show');
        }

        return $next($request);
    }
}
