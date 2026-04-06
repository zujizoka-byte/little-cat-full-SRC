<?php

namespace App\Console\Commands;

use App\Models\Video;
use App\Models\VideoStep;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ParseLocalSubtitleVttToVideoStepsCommand extends Command
{
    protected $signature = 'video:parse-local-subtitle-vtt-steps
                            {--force : Bắt buộc chuyển đổi lại kể cả khi video_steps đã tồn tại}';

    protected $description = 'Parse file .vtt local từ videos.subtitle_vtt và thêm vào bảng video_steps';

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $videos = Video::query()
            ->whereNotNull('subtitle_vtt')
            ->where('subtitle_vtt', '!=', '')
            ->get();

        $this->info('Tìm thấy '.$videos->count().' video có subtitle_vtt.');

        foreach ($videos as $video) {
            $rawVtt = (string) $video->getRawOriginal('subtitle_vtt');
            if ($rawVtt === '') {
                continue;
            }

            if (str_starts_with(strtolower($rawVtt), 'http')) {
                $this->warn("Bỏ qua video ID {$video->id}: subtitle_vtt là URL, command này chỉ xử lý local path.");
                continue;
            }

            $resolvedPath = $this->resolveLocalPath($rawVtt);
            if ($resolvedPath === null) {
                $this->warn("Không tìm thấy file local cho video ID {$video->id}: {$rawVtt}");
                continue;
            }

            try {
                $content = File::get($resolvedPath);
            } catch (\Throwable $e) {
                $this->error("Lỗi đọc file VTT cho video ID {$video->id}: {$e->getMessage()}");
                continue;
            }

            if (trim($content) === '') {
                $this->warn("File VTT rỗng. (Video ID: {$video->id})");
                continue;
            }

            $this->line("Đang xử lý video ID {$video->id}: {$video->name}");
            $this->parseVttContent($content, $video, $force);
        }

        $this->newLine();
        $this->info('Hoàn tất parse local subtitle_vtt thành video_steps.');

        return self::SUCCESS;
    }

    private function resolveLocalPath(string $rawPath): ?string
    {
        $normalized = str_replace('\\', '/', trim($rawPath));
        if ($normalized === '') {
            return null;
        }

        $candidates = [];

        if (str_starts_with($normalized, '/')) {
            $candidates[] = $normalized;
        } else {
            $relative = ltrim($normalized, '/');
            $candidates[] = base_path($relative);
            $candidates[] = storage_path('app/'.$relative);
            $candidates[] = public_path($relative);

            if (! str_starts_with($relative, 'storage/')) {
                $candidates[] = base_path('storage/'.$relative);
            }
        }

        foreach ($candidates as $path) {
            if (File::isFile($path)) {
                return $path;
            }
        }

        return null;
    }

    private function parseVttContent(string $vttContent, Video $video, bool $force): void
    {
        if ($video->videoSteps()->count() > 0) {
            if (! $force) {
                $this->warn(' ↪ Video đã có steps. Dùng --force để ghi đè.');

                return;
            }

            $video->videoSteps()->forceDelete();
        }

        $lines = explode("\n", str_replace("\r", '', $vttContent));
        $blocks = [];
        $currentBlock = [];

        foreach ($lines as $line) {
            if (trim($line) === '') {
                if ($currentBlock !== []) {
                    $blocks[] = $currentBlock;
                    $currentBlock = [];
                }
            } else {
                $currentBlock[] = $line;
            }
        }

        if ($currentBlock !== []) {
            $blocks[] = $currentBlock;
        }

        $stepsData = [];
        $stepIndex = 1;

        foreach ($blocks as $block) {
            $timeLineIndex = -1;
            $timeMatches = null;

            foreach ($block as $idx => $line) {
                if (preg_match('/(\d{2}:\d{2}(?::\d{2})?\.\d{3})\s*-->\s*(\d{2}:\d{2}(?::\d{2})?\.\d{3})/', $line, $matches)) {
                    $timeLineIndex = $idx;
                    $timeMatches = $matches;
                    break;
                }
            }

            if ($timeLineIndex !== -1 && $timeMatches) {
                $startTime = $this->normalizeVttTime($timeMatches[1]);
                $endTime = $this->normalizeVttTime($timeMatches[2]);

                $textLines = array_slice($block, $timeLineIndex + 1);
                $text = trim(implode("\n", $textLines));

                if ($text !== '' && ! str_starts_with($text, 'WEBVTT')) {
                    $stepsData[] = [
                        'video_id' => $video->id,
                        'step' => $stepIndex++,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'content' => $text,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        if ($stepsData === []) {
            $this->warn(' ↪ Cảnh báo: VTT không có đoạn hội thoại nào.');

            return;
        }

        foreach (array_chunk($stepsData, 500) as $chunk) {
            VideoStep::insert($chunk);
        }

        $this->info(' ↪ Đã tạo '.count($stepsData).' steps thành công.');
    }

    private function normalizeVttTime(string $timeStr): string
    {
        $parts = explode(':', trim($timeStr));

        if (count($parts) === 3) {
            [$hours, $minutes, $secondsMs] = $parts;

            return sprintf('%02d:%02d:%06.3f', (int) $hours, (int) $minutes, (float) $secondsMs);
        }

        if (count($parts) === 2) {
            [$minutes, $secondsMs] = $parts;

            return sprintf('%02d:%06.3f', (int) $minutes, (float) $secondsMs);
        }

        return '00:00.000';
    }
}