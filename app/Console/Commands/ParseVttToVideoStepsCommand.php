<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ParseVttToVideoStepsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'video:parse-vtt-steps
                            {--folder= : Quét một thư mục chứa file .vtt (ví dụ: python) để parse}
                            {--force : Bắt buộc chuyển đổi lại kể cả khi video_steps đã tồn tại}';

    protected $description = 'Parse nội dung file .vtt và thêm vào bảng video_steps';

    public function handle(): int
    {
        $folder = $this->option('folder');
        $force = $this->option('force');

        if ($folder) {
            $folderPath = base_path($folder);
            if (!\Illuminate\Support\Facades\File::isDirectory($folderPath)) {
                $this->error("Thư mục không tồn tại: {$folderPath}");
                return self::FAILURE;
            }

            $vttFiles = collect(\Illuminate\Support\Facades\File::allFiles($folderPath))
                ->filter(fn ($f) => strtolower($f->getExtension()) === 'vtt');

            if ($vttFiles->isEmpty()) {
                $this->warn("Không tìm thấy file .vtt nào trong thư mục: {$folderPath}");
                return self::SUCCESS;
            }

            foreach ($vttFiles as $file) {
                $nameWithoutExt = $file->getFilenameWithoutExtension();
                $mp4Name = $nameWithoutExt . '.mp4';
                
                $video = \App\Models\Video::where('file_path', 'like', "%/{$mp4Name}%")
                              ->orWhere('name', 'like', "%{$nameWithoutExt}%")
                              ->orWhere('subtitle_vtt', 'like', "%{$file->getFilename()}%")
                              ->first();

                if (!$video) {
                    $this->warn("Bỏ qua file {$file->getFilename()}: Không tìm thấy video tương ứng.");
                    continue;
                }

                $this->line("Đang xử lý file: {$file->getFilename()} (Video ID: {$video->id})");
                $this->parseVttContent($file->getContents(), $video, $force);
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
                        $response = \Illuminate\Support\Facades\Http::get($rawVtt);
                        if ($response->successful()) {
                            $content = $response->body();
                        }
                    } else {
                        // Thử quét storage disk
                        if (\Illuminate\Support\Facades\Storage::disk('s3')->exists($rawVtt)) {
                            $content = \Illuminate\Support\Facades\Storage::disk('s3')->get($rawVtt);
                        } else if (\Illuminate\Support\Facades\Storage::exists($rawVtt)) {
                            $content = \Illuminate\Support\Facades\Storage::get($rawVtt);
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
