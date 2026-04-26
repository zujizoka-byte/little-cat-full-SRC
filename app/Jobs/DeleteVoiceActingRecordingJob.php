<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/**
 * Xóa file công khai theo lịch; trước dispatch sau lưu voice acting. Giữ cho dùng lại.
 */
class DeleteVoiceActingRecordingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $disk,
        public string $key
    ) {
    }

    public function handle(): void
    {
        try {
            Storage::disk($this->disk)->delete($this->key);
        } catch (\Throwable $e) {
            // Best-effort delete; ignore failures.
        }
    }
}

