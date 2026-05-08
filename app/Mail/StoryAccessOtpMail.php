<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Mailable cho OTP xác thực Stories.
 *
 * KHÔNG implement ShouldQueue — việc đẩy lên queue được xử lý bởi
 * App\Jobs\SendStoryAccessOtpJob, vì cần kiểm tra trạng thái OTP record
 * (consumed_at) trước khi thật sự gọi SMTP. Mailable ở đây thuần là
 * template render mail.
 */
class StoryAccessOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public int $expiresInMinutes = 1440, // 24 giờ
        public ?string $defaultPassword = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mã xác thực tài khoản — Little Cat',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.story-access-otp',
            with: [
                'code' => $this->code,
                'expiresInMinutes' => $this->expiresInMinutes,
                'defaultPassword' => $this->defaultPassword,
            ],
        );
    }
}
