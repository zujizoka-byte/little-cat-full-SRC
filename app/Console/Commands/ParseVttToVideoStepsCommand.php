<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ParseVttToVideoStepsCommand extends Command
{
    private const LITTLEFOX_PREFIX = 'Stories/littlefox';
    private const EXCLUDED_PREFIX = 'Stories/littlefox/L1/L1 The Big Green Forest';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'video:parse-vtt-steps
                            {--folder= : Quét folder local hoặc prefix trên disk (ví dụ: python hoặc Stories/littlefox/L1/L1 The Big Green Forest)}
                            {--disk=local : Disk để quét --folder (local|s3|vietnix)}
                            {--vietnix= : Shorthand: chỉ định prefix trực tiếp trên disk vietnix (ví dụ: Stories/littlefox/L1)}
                            {--force : Bắt buộc chuyển đổi lại kể cả khi video_steps đã tồn tại}';

    protected $description = 'Parse nội dung file .vtt và thêm vào bảng video_steps';

    public function handle(): int
    {
        $folder = $this->option('folder');
        $disk = (string) $this->option('disk');
        $force = $this->option('force');

        // Shorthand: --vietnix="prefix" tương đương --disk=vietnix --folder="prefix"
        if ($vietnixFolder = $this->option('vietnix')) {
            $folder = $vietnixFolder;
            $disk = 'vietnix';
        }

        if ($folder) {
            if ($disk === 'local') {
                $folderPath = base_path($folder);
                if (!File::isDirectory($folderPath)) {
                    $this->error("Thư mục không tồn tại: {$folderPath}");
                    return self::FAILURE;
                }

                $vttFiles = collect(File::allFiles($folderPath))
                    ->filter(fn ($f) => strtolower($f->getExtension()) === 'vtt');

                if ($vttFiles->isEmpty()) {
                    $this->warn("Không tìm thấy file .vtt nào trong thư mục: {$folderPath}");
                    return self::SUCCESS;
                }

                foreach ($vttFiles as $file) {
                    $this->parseVttFileContentByName(
                        $file->getFilenameWithoutExtension(),
                        $file->getFilename(),
                        $file->getContents(),
                        $force
                    );
                }
            } else {
                $prefix = trim(str_replace('\\', '/', (string) $folder), '/');
                $excludedPrefix = trim(str_replace('\\', '/', self::EXCLUDED_PREFIX), '/').'/';

                $this->line("Đang quét disk '{$disk}' với prefix: {$prefix}");
                if ($prefix === self::LITTLEFOX_PREFIX) {
                    $this->line("Loại trừ prefix: {$excludedPrefix}");
                }

                try {
                    $vttKeys = collect(Storage::disk($disk)->allFiles($prefix))
                        ->filter(function (string $path) use ($prefix, $excludedPrefix) {
                            if (!Str::endsWith(Str::lower($path), '.vtt')) {
                                return false;
                            }

                            // Khi scan toàn bộ Stories/littlefox thì bỏ qua folder không mong muốn.
                            if ($prefix === self::LITTLEFOX_PREFIX && str_starts_with($path, $excludedPrefix)) {
                                return false;
                            }

                            return true;
                        })
                        ->values();
                } catch (\Throwable $e) {
                    $this->error("Không quét được disk '{$disk}': {$e->getMessage()}");
                    return self::FAILURE;
                }

                if ($vttKeys->isEmpty()) {
                    $this->warn("Không tìm thấy file .vtt nào trên disk '{$disk}' với prefix: {$prefix}");
                    return self::SUCCESS;
                }

                foreach ($vttKeys as $key) {
                    try {
                        $content = Storage::disk($disk)->get($key);
                    } catch (\Throwable $e) {
                        $this->error("Lỗi đọc file {$key} trên disk '{$disk}': {$e->getMessage()}");
                        continue;
                    }

                    $filename = basename($key);
                    $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);

                    $this->parseVttFileContentByName(
                        $nameWithoutExt,
                        $filename,
                        $content,
                        $force
                    );
                }
            }
        } else {
            $videos = \App\Models\Video::whereNotNull('subtitle_vtt')->get();
            $this->info("Tìm thấy {$videos->count()} video có subtitle_vtt.");

            foreach ($videos as $video) {
                $rawVtt = $video->getRawOriginal('subtitle_vtt');
                if (empty($rawVtt)) continue;

                $this->line("Đang tải nội dung VTT cho: {$video->name}");
                
                $content = '';
                try {
                    if (str_starts_with($rawVtt, 'http')) {
                        $response = Http::get($rawVtt);
                        if ($response->successful()) {
                            $content = $response->body();
                        }
                    } else {
                        // Ưu tiên đọc theo disk được truyền vào command
                        if ($disk !== '' && Storage::disk($disk)->exists($rawVtt)) {
                            $content = Storage::disk($disk)->get($rawVtt);
                        } elseif (Storage::disk('vietnix')->exists($rawVtt)) {
                            $content = Storage::disk('vietnix')->get($rawVtt);
                        } elseif (Storage::disk('s3')->exists($rawVtt)) {
                            $content = Storage::disk('s3')->get($rawVtt);
                        } elseif (Storage::exists($rawVtt)) {
                            $content = Storage::get($rawVtt);
                        } else {
                            // Cố thử trên physical path nếu nó là absolute
                            if (file_exists($rawVtt)) {
                                $content = file_get_contents($rawVtt);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $this->error("Lỗi tải định dạng VTT video {$video->id}: " . $e->getMessage());
                    continue;
                }

                if (empty(trim($content))) {
                    $this->warn("Không lấy được nội dung VTT hoặc rỗng. (Video ID: {$video->id})");
                    continue;
                }

                $this->parseVttContent($content, $video, $force);
            }
        }

        $this->newLine();
        $this->info("✅ Hoàn tất quá trình parse VTT thành Steps!");
        return self::SUCCESS;
    }

    private function parseVttFileContentByName(
        string $nameWithoutExt,
        string $filename,
        string $content,
        bool $force
    ): void {
        $mp4Name = $nameWithoutExt . '.mp4';

        $video = \App\Models\Video::where('file_path', 'like', "%/{$mp4Name}%")
            ->orWhere('name', 'like', "%{$nameWithoutExt}%")
            ->orWhere('subtitle_vtt', 'like', "%{$filename}%")
            ->first();

        if (!$video) {
            $this->warn("Bỏ qua file {$filename}: Không tìm thấy video tương ứng.");
            return;
        }

        $this->line("Đang xử lý file: {$filename} (Video ID: {$video->id})");
        $this->parseVttContent($content, $video, $force);
    }

    private function parseVttContent(string $vttContent, \App\Models\Video $video, bool $force)
    {
        if ($video->videoSteps()->count() > 0) {
            if (!$force) {
                $this->warn(" ↪ Video đã có steps. Dùng --force để ghi đè.");
                return;
            }
            $video->videoSteps()->forceDelete();
        }

        $lines = explode("\n", str_replace("\r", "", $vttContent));
        $blocks = [];
        $currentBlock = [];

        foreach ($lines as $line) {
            if (trim($line) === '') {
                if (!empty($currentBlock)) {
                    $blocks[] = $currentBlock;
                    $currentBlock = [];
                }
            } else {
                $currentBlock[] = $line;
            }
        }
        if (!empty($currentBlock)) {
            $blocks[] = $currentBlock;
        }

        $stepsData = [];
        $stepIndex = 1;

        foreach ($blocks as $block) {
            $timeLineIndex = -1;
            $timeMatches = null;
            foreach ($block as $idx => $line) {
                // Regex tìm time khoảng `00:31.000 --> 00:33.000`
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

                // Bỏ qua nếu text giống WEBVTT hoặc rỗng
                if ($text !== '' && !str_starts_with($text, 'WEBVTT')) {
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

        if (!empty($stepsData)) {
            // Chia chunks insert nếu mảng qúa lớn
            foreach (array_chunk($stepsData, 500) as $chunk) {
                \App\Models\VideoStep::insert($chunk);
            }
            $this->info(" ↪ Đã tạo " . count($stepsData) . " steps thành công.");
        } else {
            $this->warn(" ↪ Cảnh báo: VTT không có đoạn hội thoại nào.");
        }
    }

    private function normalizeVttTime(string $timeStr): string
    {
        $parts = explode(':', trim($timeStr));

        if (count($parts) === 3) {
            // HH:MM:SS.mmm
            [$hours, $minutes, $secondsMs] = $parts;
            return sprintf(
                '%02d:%02d:%06.3f',
                (int) $hours,
                (int) $minutes,
                (float) $secondsMs
            );
        }

        if (count($parts) === 2) {
            // MM:SS.mmm
            [$minutes, $secondsMs] = $parts;
            return sprintf('%02d:%06.3f', (int) $minutes, (float) $secondsMs);
        }

        // Fallback cho dữ liệu không đúng format: ép về mốc 0 để tránh lỗi DB.
        return '00:00.000';
    }
}
