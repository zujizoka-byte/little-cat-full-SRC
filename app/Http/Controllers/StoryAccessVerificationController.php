<?php

namespace App\Http\Controllers;

use App\Mail\StoryAccessOtpMail;
use App\Models\StoryAccessEmailOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class StoryAccessVerificationController extends Controller
{
    private const SESSION_EMAIL_KEY = 'story_access_otp_email';
    private const OTP_TTL_MINUTES = 10;

    /**
     * Hiển thị form xác thực. Server quyết định step:
     * - email: chưa nhập email lần nào trong session
     * - otp: vừa gửi OTP đến email (đang chờ user nhập mã)
     * - pending_admin: user đã xác thực OTP nhưng admin chưa kích hoạt
     * - done: cả 2 điều kiện đã đáp ứng (về thẳng /stories)
     */
    public function show(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->email_verified_at !== null && $user->is_manual_verify === true) {
            return redirect()->route('stories.index');
        }

        $emailFromSession = (string) $request->session()->get(self::SESSION_EMAIL_KEY, '');

        if ($user->email_verified_at !== null) {
            $step = 'pending_admin';
            $email = $user->email;
        } elseif ($emailFromSession !== '') {
            $step = 'otp';
            $email = $emailFromSession;
        } else {
            $step = 'email';
            $email = (string) $user->email;
        }

        return Inertia::render('StoryAccess/Verify', [
            'step' => $step,
            'email' => $email,
        ]);
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->email_verified_at !== null) {
            return redirect()->route('stories-access.verify.show');
        }

        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $code = (string) random_int(100000, 999999);

        StoryAccessEmailOtp::create([
            'user_id' => $user->id,
            'email' => $validated['email'],
            'otp_code' => $code,
            'expires_at' => now()->addMinutes(self::OTP_TTL_MINUTES),
        ]);

        Mail::to($validated['email'])->send(
            new StoryAccessOtpMail($code, self::OTP_TTL_MINUTES)
        );

        $request->session()->put(self::SESSION_EMAIL_KEY, $validated['email']);

        return redirect()
            ->route('stories-access.verify.show')
            ->with('success', 'Đã gửi mã OTP đến email của bạn.');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->email_verified_at !== null) {
            return redirect()->route('stories-access.verify.show');
        }

        $email = (string) $request->session()->get(self::SESSION_EMAIL_KEY, '');

        if ($email === '') {
            return back()->withErrors([
                'otp' => 'Phiên xác thực không hợp lệ. Vui lòng nhập email lại.',
            ]);
        }

        $validated = $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $inputCode = strtoupper(trim((string) $validated['otp']));

        $otp = StoryAccessEmailOtp::query()
            ->where('user_id', $user->id)
            ->where('email', $email)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->orderByDesc('id')
            ->first();

        if ($otp === null || strcasecmp($otp->otp_code, $inputCode) !== 0) {
            return back()->withErrors([
                'otp' => 'Mã OTP không đúng hoặc đã hết hạn.',
            ]);
        }

        $otp->consumed_at = now();
        $otp->save();

        $user->email_verified_at = now();
        $user->save();

        $request->session()->forget(self::SESSION_EMAIL_KEY);

        return redirect()
            ->route('stories-access.verify.show')
            ->with('success', 'Bạn đã xác nhận đúng email.');
    }
}
