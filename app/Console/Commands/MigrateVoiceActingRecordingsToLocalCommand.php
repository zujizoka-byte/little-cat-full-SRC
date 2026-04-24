<?php

namespace App\Console\Commands;

use App\Models\VoiceActingRecording;
use App\Support\Filesystem\PublicAssetUrl;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MigrateVoiceActingRecordingsToLocalCommand extends Command
{
    protected $signature = 'voice-acting:migrate-recordings-to-local
                            {--source-disk=vietnix : Disk nguồn chứa file hiện tại}
                            {--target-disk=public : Disk đích local/public}
                            {--id=* : Chỉ migrate các recording id chỉ định}
                            {--limit= : Giới hạn số row xử lý}
                            {--delete-source : Xóa file ở disk nguồn sau khi copy thành công}
                            {--dry-run : Chỉ in kế hoạch, không copy và không update DB}';

    protected $description = 'Copy/move voice acting recordings chưa expired từ S3 về local/public và cập nhật DB.';

    public function handle(): int
    {
        $sourceDiskName = trim((string) $this->option('source-disk'));
        $targetDiskName = trim((string) $this->option('target-disk'));
        $dryRun = (bool) $this->option('dry-run');
        $deleteSource = (bool) $this->option('delete-source');
        $ids = array_values(array_filter((array) $this->option('id'), fn ($id) => trim((string) $id) !== ''));
        $limit = $this->parseNullablePositiveInt($this->option('limit'));

        if ($sourceDiskName === '' || $targetDiskName === '') {
            $this->error('source-disk và target-disk không hợp lệ.');

            return self::FAILURE;
        }

        if ($sourceDiskName === $targetDiskName) {
            $this->error('source-disk và target-disk phải khác nhau.');

            return self::FAILURE;
        }

        $sourceDisk = Storage::disk($sourceDiskName);
        $targetDisk = Storage::disk($targetDiskName);

        if (! $sourceDisk instanceof Filesystem || ! $targetDisk instanceof Filesystem) {
            $this->error('Không khởi tạo được source disk hoặc target disk.');

            return self::FAILURE;
        }

        $query = VoiceActingRecording::query()
            ->notExpired()
            ->whereNotNull('output_key')
            ->where('output_key', '!=', '')
            ->where('status', 'done')
            ->where('output_disk', $sourceDiskName)
            ->orderBy('created_at');

        if ($ids !== []) {
            $query->whereIn('id', $ids);
        }

        if ($limit !== null) {
            $query->limit($limit);
        }

        $recordings = $query->get();

        if ($recordings->isEmpty()) {
            $this->warn('Không có recording nào phù hợp để migrate.');

            return self::SUCCESS;
        }

        $this->info('Source disk: '.$sourceDiskName);
        $this->info('Target disk: '.$targetDiskName);
        $this->line('Rows to process: '.$recordings->count());
        $this->line($dryRun ? 'Mode: DRY RUN' : 'Mode: COPY + UPDATE DB');
        if ($deleteSource) {
            $this->warn('Delete source: enabled');
        }
        $this->newLine();

        $copied = 0;
        $updated = 0;
        $skipped = 0;
        $failed = 0;
        $deleted = 0;

        foreach ($recordings as $recording) {
            $key = $this->normalizePath((string) $recording->output_key);
            $this->line("Recording {$recording->id}");
            $this->line(" - key: {$key}");

            if ($key === '') {
                $this->warn(' - skip: output_key rỗng.');
                $skipped++;
                continue;
            }

            if (! $sourceDisk->exists($key)) {
                $this->error(" - fail: không tìm thấy file trên disk nguồn '{$sourceDiskName}'.");
                $failed++;
                continue;
            }

            $targetUrl = PublicAssetUrl::forDisk($targetDiskName, $key);

            if ($dryRun) {
                $this->line(" - [DRY] copy {$sourceDiskName}:{$key} -> {$targetDiskName}:{$key}");
                $this->line(" - [DRY] update output_disk={$targetDiskName}, output_url={$targetUrl}");
                if ($deleteSource) {
                    $this->line(" - [DRY] delete source {$sourceDiskName}:{$key}");
                }
                $copied++;
                $updated++;
                if ($deleteSource) {
                    $deleted++;
                }
                continue;
            }

            $readStream = $sourceDisk->readStream($key);
            if (! is_resource($readStream)) {
                $this->error(' - fail: không mở được read stream từ disk nguồn.');
                $failed++;
                continue;
            }

            try {
                $written = $targetDisk->put($key, $readStream, [
                    'visibility' => 'public',
                    'ContentType' => 'video/mp4',
                ]);
            } finally {
                fclose($readStream);
            }

            if ($written === false) {
                $this->error(' - fail: copy sang disk đích thất bại.');
                $failed++;
                continue;
            }

            try {
                $targetDisk->setVisibility($key, 'public');
            } catch (\Throwable) {
                // Best-effort.
            }

            $copied++;

            DB::transaction(function () use ($recording, $targetDiskName, $key, $targetUrl): void {
                $recording->forceFill([
                    'output_disk' => $targetDiskName,
                    'output_key' => $key,
                    'output_url' => $targetUrl,
                ])->save();
            });

            $updated++;
            $this->info(" - updated DB -> {$targetDiskName}");

            if ($deleteSource) {
                try {
                    $sourceDisk->delete($key);
                    $deleted++;
                    $this->line(' - deleted source file.');
                } catch (\Throwable $e) {
                    $this->warn(' - source delete failed: '.$e->getMessage());
                }
            }
        }

        $this->newLine();
        $this->info('Done.');
        $this->line("Copied: {$copied}");
        $this->line("Updated DB: {$updated}");
        $this->line("Deleted source: {$deleted}");
        $this->line("Skipped: {$skipped}");
        $this->line("Failed: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function normalizePath(string $path): string
    {
        return ltrim(str_replace('\\', '/', trim($path)), '/');
    }

    private function parseNullablePositiveInt(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        $parsed = (int) $value;

        return $parsed > 0 ? $parsed : null;
    }
}
