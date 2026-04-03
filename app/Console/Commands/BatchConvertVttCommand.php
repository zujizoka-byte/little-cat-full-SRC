<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

class BatchConvertVttCommand extends Command
{
    protected $signature = 'video:batch-vtt 
                            {--folder=python : Thư mục chứa các file mp4 cần convert}
                            {--force : Bắt buộc chuyển đổi lại kể cả khi file .vtt đã tồn tại}
                            {--python= : Đường dẫn cụ thể tới file chạy Python (ví dụ: /opt/homebrew/bin/python3)}';

    protected $description = 'Scan tất cả file .mp4 trong thư mục và gọi script Python để convert sang .vtt';

    public function handle(): int
    {
        $folderPath = base_path($this->option('folder'));
        $pythonScript = base_path('python/mp3_to_vtt.py');

        if (!File::isDirectory($folderPath)) {
            $this->error("Thư mục không tồn tại: {$folderPath}");
            return self::FAILURE;
        }

        if (!File::isFile($pythonScript)) {
            $this->error("Không tìm thấy file script Python tại: {$pythonScript}");
            return self::FAILURE;
        }

        $this->info("Đang scan thư mục: {$folderPath}");
        
        $allFiles = File::files($folderPath);
        $mp4Files = [];

        foreach ($allFiles as $file) {
            if (strtolower($file->getExtension()) === 'mp4') {
                $mp4Files[] = $file;
            }
        }

        if (empty($mp4Files)) {
            $this->warn("Không tìm thấy file .mp4 nào trong thư mục.");
            return self::SUCCESS;
        }

        $this->info("Tìm thấy " . count($mp4Files) . " file .mp4. Bắt đầu convert...");
        
        $pythonCommand = $this->option('python') ?: $this->findPythonCommand();
        $this->line("Đang sử dụng trình thông dịch: {$pythonCommand}");
        $this->newLine();

        $successCount = 0;
        $skipCount = 0;
        $failCount = 0;

        foreach ($mp4Files as $index => $file) {
            $filePath = $file->getRealPath();
            $filename = $file->getFilename();
            $vttPath = preg_replace('/\.mp4$/i', '.vtt', $filePath);

            $this->info(sprintf("[%d/%d] Đang xử lý: %s", $index + 1, count($mp4Files), $filename));

            // Bỏ qua nếu file vtt đã tồn tại, trừ khi gõ cờ --force
            if (File::exists($vttPath) && !$this->option('force')) {
                $this->line(" ↪ Nhảy qua (File .vtt đã tồn tại). Dùng --force nếu muốn ghi đè.");
                $skipCount++;
                continue;
            }

            // Chạy lệnh: python3 mp3_to_vtt.py "path/to/video.mp4"
            $process = new Process([
                $pythonCommand,
                $pythonScript,
                $filePath,
            ]);
            
            // Whisper chạy có thể hơi lâu tuỳ độ dài video
            $process->setTimeout(3600); 

            // Cấu hình stream log liên tục để người dùng nhìn thấy "Bước 1... Bước 2..." in ra
            $process->run(function ($type, $buffer) {
                if (Process::ERR === $type) {
                    $this->error("   " . trim($buffer));
                } else {
                    $this->line("   " . trim($buffer));
                }
            });

            if ($process->isSuccessful()) {
                $successCount++;
            } else {
                $this->error(" ✖ Lỗi xảy ra khi convert file này.");
                $failCount++;
            }
            
            $this->newLine();
        }

        $this->info("Hoàn tất! Thành công: {$successCount} | Bỏ qua: {$skipCount} | Lỗi: {$failCount}");

        return $failCount > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Tự động dò tìm đường dẫn Python3 chính xác trên môi trường máy Mac/Linux
     */
    private function findPythonCommand(): string
    {
        $possiblePaths = [
            '/opt/homebrew/bin/python3', // Mac M1/M2/M3
            '/usr/local/bin/python3',    // Mac Intel
            '/usr/bin/python3',
            'python3',
            'python',
        ];

        foreach ($possiblePaths as $path) {
            if ($path === 'python3' || $path === 'python') {
                $process = new Process(['which', $path]);
                $process->run();
                if ($process->isSuccessful() && trim($process->getOutput()) !== '') {
                    return trim($process->getOutput());
                }
            } elseif (is_executable($path)) {
                return $path;
            }
        }

        return 'python3'; // Fallback cuối cùng
    }
}
