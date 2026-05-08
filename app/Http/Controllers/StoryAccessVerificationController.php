<?php

namespace App\Http\Controllers;

use App\Jobs\SendStoryAccessOtpJob;
use App\Models\StoryAccessEmailOtp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class StoryAccessVerificationController extends Controller
{
    private const SESSION_EMAIL_KEY = 'story_access_otp_email';
    private const OTP_TTL_MINUTES = 1440; // 24 giờ
    private const GENERATED_PASSWORD_LENGTH = 12;

    /** Người dùng đăng ký trước ngày này (theo timezone app) được kích hoạt Stories ngay sau OTP. */
    private const LEGACY_AUTO_MANUAL_VERIFY_BEFORE = '2026-05-05';

    /**
     * Render trang xác thực. Server không quản lý step — frontend tự switch
     * giữa email / otp / pending_admin theo kết quả từng request.
     * Reload trang bao giờ cũng đưa user về màn nhập email, TRỪ khi user đã
     * verify email (email_verified_at != null) — lúc đó hiện step pending_admin.
     */
    public function show(Request $request): Response|RedirectResponse
    {
        $user = $request->user();

        if ($user->email_verified_at !== null && $user->is_manual_verify === true) {
            return redirect()->route('stories.index');
        }

        // Nếu user login bằng Zalo (không có email thật) thì để input trống cho user tự nhập.
        $email = $user->zalo_id !== null
            ? ''
            : (string) $user->email;

        $verifiedEmail = null;
        if ($user->email_verified_at !== null) {
            $latestConsumed = StoryAccessEmailOtp::query()
                ->where('user_id', $user->id)
                ->whereNotNull('consumed_at')
                ->orderByDesc('consumed_at')
                ->first();

            $verifiedEmail = $latestConsumed?->email ?? $user->email;
        }

        return Inertia::render('StoryAccess/Verify', [
            'email' => $email,
            'verifiedEmail' => $verifiedEmail,
        ]);
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'email' => [
                'required', 'email', 'max:255',
                // Email phải không trùng với user khác (ignore chính tài khoản đang đăng nhập).
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'email.unique' => 'Email này đang tồn tại của user khác. Vui lòng nhập email của bạn.',
        ]);

        $code = (string) random_int(100000, 999999);
        $expiresAt = now()->addMinutes(self::OTP_TTL_MINUTES);

        // Mỗi user chỉ giữ duy nhất 1 row trong story_access_email_otps:
        // xoá toàn bộ rows cũ theo user_id rồi insert row mới. Bọc transaction
        // để đảm bảo atomic — không có trạng thái "đã xoá nhưng chưa insert".
        $otp = DB::transaction(function () use ($user, $validated, $code, $expiresAt): StoryAccessEmailOtp {
            StoryAccessEmailOtp::query()
                ->where('user_id', $user->id)
                ->delete();

            return StoryAccessEmailOtp::create([
                'user_id' => $user->id,
                'email' => $validated['email'],
                'otp_code' => $code,
                'expires_at' => $expiresAt,
            ]);
        });

        // Với user OAuth (Google/Zalo) chưa từng verify lần nào (users.email_verified_at NULL):
        // sinh password mới để họ login được bằng email + password sau khi admin kích hoạt.
        $defaultPassword = null;
        $isOauthUser = $user->google_id !== null || $user->zalo_id !== null;
        if ($isOauthUser && $user->email_verified_at === null) {
            $defaultPassword = $this->generatePassword();
            $user->password = Hash::make($defaultPassword);
            $user->save();
        }

        // Đẩy việc gửi mail vào queue qua Job. Job sẽ kiểm tra lại trạng thái OTP
        // (consumed_at, record có còn tồn tại) trước khi gọi SMTP — tránh gửi mail
        // dư thừa khi user đã verify hoặc OTP đã bị thay thế bởi lần submit mới hơn.
        SendStoryAccessOtpJob::dispatch(
            otpId: $otp->id,
            recipientEmail: $validated['email'],
            expiresInMinutes: self::OTP_TTL_MINUTES,
            defaultPassword: $defaultPassword,
        );

        $request->session()->put(self::SESSION_EMAIL_KEY, $validated['email']);

        return redirect()
            ->route('stories-access.verify.show')
            ->with('success', 'Đã gửi mã OTP đến email của bạn.');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $user = $request->user();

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

        // Race-check: giữa lúc gửi OTP và lúc verify, có thể có user khác chiếm email này.
        if (strcasecmp((string) $user->email, $email) !== 0) {
            $taken = User::query()
                ->where('email', $email)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($taken) {
                $request->session()->forget(self::SESSION_EMAIL_KEY);

                return back()->withErrors([
                    'otp' => 'Email này đang tồn tại của user khác. Vui lòng nhập email của bạn.',
                ]);
            }
        }

        $otp->consumed_at = now();
        $otp->save();

        // Lưu ý: KHÔNG cập nhật users.email tại đây. Email user đã verify được giữ ở
        // story_access_email_otps.email (record vừa consumed). Việc đẩy email này vào
        // users.email sẽ do admin thực hiện ở bước "Kích hoạt" trong trang quản lý user.
        $user->email_verified_at = now();

        $legacyCutoff = Carbon::parse(
            self::LEGACY_AUTO_MANUAL_VERIFY_BEFORE,
            config('app.timezone')
        )->startOfDay();

        if ($user->created_at !== null && Carbon::parse($user->created_at)->lt($legacyCutoff)) {
            $user->is_manual_verify = true;
        }

        $user->save();

        $request->session()->forget(self::SESSION_EMAIL_KEY);

        return redirect()
            ->route('stories-access.verify.show')
            ->with('success', 'Bạn đã xác nhận đúng email.');
    }

    /**
     * Sinh mật khẩu ngẫu nhiên cho user OAuth: chữ cái + chữ số, không symbol/space
     * để dễ copy/paste từ email và đảm bảo có ít nhất 1 chữ + 1 số.
     */
    private function generatePassword(): string
    {
        return Str::password(
            length: self::GENERATED_PASSWORD_LENGTH,
            letters: true,
            numbers: true,
            symbols: false,
            spaces: false,
        );
    }
}
