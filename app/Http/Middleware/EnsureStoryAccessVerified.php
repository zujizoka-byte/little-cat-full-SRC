<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoryAccessVerified
{
    /**
     * Tài khoản đăng ký SAU ngày này (theo timezone app) mới yêu cầu xác thực
     * OTP + admin kích hoạt thủ công. Tài khoản đăng ký trong/trước ngày này
     * được vào /stories/* trực tiếp.
     */
    private const VERIFICATION_REQUIRED_AFTER = '2026-05-07';

    /**
     * Áp dụng cho các route có prefix /stories/* (trừ trang xác thực).
     * - Bắt buộc user đã đăng nhập.
     * - Với user đăng ký sau VERIFICATION_REQUIRED_AFTER: yêu cầu đã xác thực
     *   email (email_verified_at != null) và đã được admin kích hoạt thủ công
     *   (is_manual_verify = true). Nếu chưa, redirect sang trang xác thực.
     * - Với user đăng ký từ trước hoặc trong ngày VERIFICATION_REQUIRED_AFTER:
     *   bỏ qua bước này, đi thẳng vào controller.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('login');
        }

        $cutoff = Carbon::parse(
            self::VERIFICATION_REQUIRED_AFTER,
            config('app.timezone')
        )->endOfDay();

        $createdAt = $user->created_at;
        if ($createdAt !== null && Carbon::parse($createdAt)->lte($cutoff)) {
            return $next($request);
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
