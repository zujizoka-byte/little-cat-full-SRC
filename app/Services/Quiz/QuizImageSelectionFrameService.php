<?php

namespace App\Services\Quiz;

use App\Models\Video;
use App\Services\ImageWebpConverter;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class QuizImageSelectionFrameService
{
    public function __construct(
        private readonly ImageWebpConverter $webpConverter,
    ) {}

    public function buildStorageKey(int $questionId, string $optionId): string
    {
        $baseKey = trim((string) config('vietnix.crawler_upload_base_key', 'Stories/littlefox'), '/');
        $safeOptionId = preg_replace('/[^a-zA-Z0-9_-]+/', '_', $optionId) ?: 'option';

        return $baseKey.'/quiz-frames/'.$questionId.'/'.$safeOptionId.'.webp';
    }

    public function resolvePublicUrl(string $imagePath): ?string
    {
        if ($imagePath === '') {
            return null;
        }

        if (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
            return $imagePath;
        }

        if (app()->environment('local') && Storage::disk('public')->exists($imagePath)) {
            return Storage::disk('public')->url($imagePath);
        }

        return Storage::disk('vietnix')->url($imagePath);
    }

    /**
     * @param  array<string, mixed>  $questionData
     * @return array<string, mixed>
     */
    public function enrichQuestionData(array $questionData): array
    {
        $options = $questionData['options'] ?? [];
        if (! is_array($options)) {
            return $questionData;
        }

        foreach ($options as $index => $option) {
            if (! is_array($option)) {
                continue;
            }

            $imagePath = (string) ($option['image_path'] ?? '');
            if ($imagePath !== '') {
                $options[$index]['image_url'] = $this->resolvePublicUrl($imagePath);
            }
        }

        $questionData['options'] = $options;

        return $questionData;
    }

    public function frameExists(string $storageKey): bool
    {
        return Storage::disk($this->targetDisk())->exists($storageKey);
    }

    public function extractAndStore(Video $video, string $startTime, string $storageKey, int $width = 640): void
    {
        [$localVideoPath, $cleanup] = $this->resolveVideoPath($video);

        try {
            $frameBinary = $this->extractFramePng($localVideoPath, $startTime, $width);
            $webp = $this->webpConverter->fromBinary($frameBinary);

            Storage::disk($this->targetDisk())->put(
                $storageKey,
                $webp['content'],
                'public'
            );
        } finally {
            $cleanup();
        }
    }

    public function timeToSeconds(string $timeStr): float
    {
        $timeStr = trim($timeStr);
        if ($timeStr === '') {
            return 0.0;
        }

        if (is_numeric($timeStr)) {
            return (float) $timeStr;
        }

        $parts = explode(':', $timeStr);
        $seconds = 0.0;

        if (count($parts) === 3) {
            $seconds += (int) $parts[0] * 3600;
            $seconds += (int) $parts[1] * 60;
            $seconds += (float) $parts[2];
        } elseif (count($parts) === 2) {
            $seconds += (int) $parts[0] * 60;
            $seconds += (float) $parts[1];
        } else {
            $seconds = (float) $timeStr;
        }

        return max(0.0, $seconds);
    }

    /**
     * @return array{0: string, 1: callable(): void}
     */
    private function resolveVideoPath(Video $video): array
    {
        $filePath = (string) ($video->file_path ?? '');
        if ($filePath === '') {
            throw new \RuntimeException('Video '.$video->id.' has no file_path.');
        }

        if (app()->environment('local') && Storage::disk('public')->exists($filePath)) {
            return [Storage::disk('public')->path($filePath), static fn () => null];
        }

        $disk = Storage::disk('vietnix');
        if (! $disk->exists($filePath)) {
            throw new \RuntimeException('Video file not found on storage: '.$filePath);
        }

        $tempDir = storage_path('app/temp/quiz-frames');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION) ?: 'mp4';
        $tempPath = $tempDir.'/'.$video->id.'.'.$extension;

        $stream = $disk->readStream($filePath);
        if ($stream === false) {
            throw new \RuntimeException('Cannot read video stream: '.$filePath);
        }

        $out = fopen($tempPath, 'wb');
        if ($out === false) {
            fclose($stream);
            throw new \RuntimeException('Cannot create temp video file: '.$tempPath);
        }

        stream_copy_to_stream($stream, $out);
        fclose($stream);
        fclose($out);

        return [
            $tempPath,
            static function () use ($tempPath): void {
                if (is_file($tempPath)) {
                    unlink($tempPath);
                }
            },
        ];
    }

    private function extractFramePng(string $videoPath, string $startTime, int $width): string
    {
        $seconds = $this->formatFfmpegTimestamp($this->timeToSeconds($startTime));
        $scale = 'scale='.$width.':-2';

        $process = new Process([
            'ffmpeg',
            '-y',
            '-hide_banner',
            '-loglevel',
            'error',
            '-ss',
            $seconds,
            '-i',
            $videoPath,
            '-frames:v',
            '1',
            '-vf',
            $scale,
            '-f',
            'image2pipe',
            '-vcodec',
            'png',
            'pipe:1',
        ]);

        $process->setTimeout(120.0);
        $process->run();

        if (! $process->isSuccessful()) {
            throw new \RuntimeException(trim($process->getErrorOutput()) ?: 'ffmpeg frame extraction failed.');
        }

        $output = $process->getOutput();
        if ($output === '') {
            throw new \RuntimeException('ffmpeg returned empty frame output.');
        }

        return $output;
    }

    private function formatFfmpegTimestamp(float $seconds): string
    {
        return rtrim(rtrim(sprintf('%.3f', max(0.0, $seconds)), '0'), '.');
    }

    private function targetDisk(): string
    {
        if (app()->environment('local') && ! filled((string) config('filesystems.disks.vietnix.key'))) {
            return 'public';
        }

        return 'vietnix';
    }
}
