<?php

namespace App\Console\Commands;

use App\Models\VoiceActingRecording;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ExpireVoiceActingRecordingsCommand extends Command
{
    protected $signature = 'voice-acting:expire-recordings {--dry-run : Chỉ liệt kê, không xóa file hay cập nhật DB}';

    protected $description = 'Xóa file lồng tiếng WebM/MP4 (đĩa output) và đánh dấu expired cho bản ghi done quá retention_days.';

    public function handle(): int
    {
        $days = max(1, (int) config('services.voice_acting.retention_days', 2));
        $threshold = now()->subDays($days);

        $dryRun = (bool) $this->option('dry-run');

        $query = VoiceActingRecording::query()
            ->where('status', 'done')
            ->where('created_at', '<', $threshold);

        $total = (clone $query)->count();

        if ($total === 0) {
            $this->info('Không có bản ghi nào cần expire (done, created_at < '.$threshold->toDateTimeString().').');

            return self::SUCCESS;
        }

        $this->info("Tìm thấy {$total} bản ghi (retention: {$days} ngày).");

        $processed = 0;

        $query->orderBy('id')->chunkById(100, function ($recordings) use ($dryRun, &$processed) {
            foreach ($recordings as $rec) {
                /** @var VoiceActingRecording $rec */
                if ($dryRun) {
                    $this->line("[dry-run] {$rec->id} created_at={$rec->created_at}");
                    $processed++;

                    continue;
                }

                $this->deleteStoredFiles($rec);

                $now = now();
                $rec->update([
                    'status' => 'expired',
                    'expires_at' => $now,
                    'output_key' => null,
                    'output_url' => null,
                    'output_webm_key' => null,
                    'tmp_webm_path' => null,
                ]);

                $processed++;
            }
        });

        if ($dryRun) {
            $this->warn("Dry-run: {$processed} bản ghi sẽ được xử lý khi chạy không có --dry-run.");
        } else {
            $this->info("Đã xử lý {$processed} bản ghi.");
        }

        return self::SUCCESS;
    }

    private function deleteStoredFiles(VoiceActingRecording $rec): void
    {
        $disk = trim((string) ($rec->output_disk ?? ''));
        if ($disk !== '') {
            foreach (array_unique(array_filter(array_map('trim', [
                (string) ($rec->output_webm_key ?? ''),
                (string) ($rec->output_key ?? ''),
            ]))) as $key) {
                if ($key === '') {
                    continue;
                }
                try {
                    Storage::disk($disk)->delete($key);
                } catch (\Throwable) {
                    //
                }
            }
        }

        $tmp = trim((string) ($rec->tmp_webm_path ?? ''));
        if ($tmp !== '') {
            try {
                Storage::disk('local')->delete($tmp);
            } catch (\Throwable) {
                //
            }
        }
    }
}
