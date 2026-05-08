<?php

namespace App\Jobs;

use App\Mail\StoryAccessOtpMail;
use App\Models\StoryAccessEmailOtp;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Gửi OTP xác thực truy cập Stories qua email.
 *
 * Job chạy trên queue worker. Trước khi gọi SMTP, kiểm tra lại record OTP gốc trong DB:
 *   - Nếu đã bị xoá (do user submit OTP mới hơn → record cũ bị xoá ở controller) → skip.
 *   - Nếu đã verify (consumed_at != null) → skip.
 *
 * Mục đích: tiết kiệm SMTP quota khi user spam submit hoặc verify trước
 * khi worker rút job ra. Mailable không còn implement ShouldQueue —
 * Job này là entry point duy nhất cho việc queue mail OTP.
 */
class SendStoryAccessOtpJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $otpId,
        public string $recipientEmail,
        public int $expiresInMinutes,
        public ?string $defaultPassword = null,
    ) {
        $this->onQueue('otp');
    }

    public function handle(): void
    {
        $otp = StoryAccessEmailOtp::query()->find($this->otpId);

        if ($otp === null) {
            Log::info('SendStoryAccessOtpJob: bỏ qua vì OTP đã bị thay thế (record không tồn tại).', [
                'otp_id' => $this->otpId,
                'recipient' => $this->recipientEmail,
            ]);

            return;
        }

        if ($otp->consumed_at !== null) {
            Log::info('SendStoryAccessOtpJob: bỏ qua vì user đã verify OTP trước khi worker xử lý job.', [
                'otp_id' => $this->otpId,
                'user_id' => $otp->user_id,
                'consumed_at' => $otp->consumed_at?->toIso8601String(),
            ]);

            return;
        }

        Mail::to($this->recipientEmail)->send(
            new StoryAccessOtpMail(
                code: $otp->otp_code,
                expiresInMinutes: $this->expiresInMinutes,
                defaultPassword: $this->defaultPassword,
            )
        );
    }
}
