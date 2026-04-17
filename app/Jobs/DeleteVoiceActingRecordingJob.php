<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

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

