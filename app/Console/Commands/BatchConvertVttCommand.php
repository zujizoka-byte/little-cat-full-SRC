<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BatchConvertVttCommand extends Command
{
    protected $signature = 'video:batch-vtt 
                            {--s3-prefix=Stories/littlefox : S3 prefix path để scan MP4 files}
                            {--force : Bắt buộc chuyển đổi lại kể cả khi file .vtt đã tồn tại}
                            {--python= : Đường dẫn cụ thể tới file chạy Python (ví dụ: /opt/homebrew/bin/python3)}
                            {--disk=vietnix : Tên của disk/connection S3}';

    protected $description = 'Scan tất cả file .mp4 trong S3 vietnix (Stories/littlefox) và convert sang .vtt, lưu cục bộ với cấu trúc giống S3';

    public function handle(): int
    {
        $s3Prefix = $this->option('s3-prefix');
        $diskName = $this->option('disk');
        $pythonScript = base_path('python/mp3_to_vtt.py');
        $storageBasePath = storage_path('stories'); // /storage/stories/

        if (!File::isFile($pythonScript)) {
            $this->error("Không tìm thấy file script Python tại: {$pythonScript}");
            return self::FAILURE;
        }

        $this->info("Đang scan S3: {$s3Prefix}");
        
        try {
            $disk = Storage::disk($diskName);
        } catch (\Exception $e) {
            $this->error("Không thể kết nối tới disk '{$diskName}': " . $e->getMessage());
            return self::FAILURE;
        }

        // Lấy danh sách các file từ S3
        $allFiles = $disk->listContents($s3Prefix, true);
        $mp4Files = [];

        foreach ($allFiles as $file) {
            if (
                $file['type'] === 'file'
                && strtolower(pathinfo($file['path'], PATHINFO_EXTENSION)) === 'mp4'
                && !str_contains(strtolower($file['path']), '/course/')
            ) {
                $mp4Files[] = $file;
            }
        }

        if (empty($mp4Files)) {
            $this->warn("Không tìm thấy file .mp4 nào trong S3 prefix: {$s3Prefix}");
            return self::SUCCESS;
        }

        $this->info("Tìm thấy " . count($mp4Files) . " file .mp4. Bắt đầu convert...");
        
        $pythonCommand = $this->option('python') ?: $this->findPythonCommand();
        $this->line("Đang sử dụng trình thông dịch: {$pythonCommand}");
        $this->newLine();

        $successCount = 0;
        $skipCount = 0;
        $failCount = 0;

        // Tạo thư mục lưu trữ nếu chưa tồn tại
        if (!File::isDirectory($storageBasePath)) {
            File::makeDirectory($storageBasePath, 0755, true);
        }

        foreach ($mp4Files as $index => $file) {
            $s3Path = $file['path'];
            $filename = pathinfo($s3Path, PATHINFO_BASENAME);
            $relativePath = str_replace($s3Prefix . '/', '', $s3Path);
            $localDir = $storageBasePath . '/' . dirname($relativePath);
            $localVttPath = $localDir . '/' . pathinfo($filename, PATHINFO_FILENAME) . '.vtt';

            $this->info(sprintf("[%d/%d] Đang xử lý: %s", $index + 1, count($mp4Files), $relativePath));

            // Bỏ qua nếu file vtt đã tồn tại, trừ khi gõ cờ --force
            if (File::exists($localVttPath) && !$this->option('force')) {
                $this->line(" ↪ Nhảy qua (File .vtt đã tồn tại). Dùng --force nếu muốn ghi đè.");
                $skipCount++;
                continue;
            }

            // Tạo thư mục lưu VTT nếu chưa tồn tại
            if (!File::isDirectory($localDir)) {
                File::makeDirectory($localDir, 0755, true);
            }

            // Download video từ S3 tạm thời
            $tempMp4Path = sys_get_temp_dir() . '/' . uniqid('video_') . '_' . $filename;

            try {
                $this->downloadFileFromS3Stream($disk, $s3Path, $tempMp4Path);
                $this->line("   ✓ Đã tải video từ S3");
            } catch (\Exception $e) {
                $this->error("   ✖ Lỗi khi tải video từ S3: " . $e->getMessage());
                $failCount++;
                $this->newLine();
                continue;
            }

            // Chạy lệnh convert: python3 mp3_to_vtt.py "temp_path"
            $process = new Process([
                $pythonCommand,
                $pythonScript,
                $tempMp4Path,
            ]);
            
            $process->setTimeout(null); // -1 (không giới hạn timeout)

            // Stream log liên tục
            $process->run(function ($type, $buffer) {
                if (Process::ERR === $type) {
                    $this->error("   " . trim($buffer));
                } else {
                    $this->line("   " . trim($buffer));
                }
            });

            if ($process->isSuccessful()) {
                // Tìm file VTT được tạo trong temp directory
                $tempVttPath = preg_replace('/\.mp4$/i', '.vtt', $tempMp4Path);

                if (File::exists($tempVttPath)) {
                    // Di chuyển VTT vào thư mục lưu trữ cục bộ
                    File::move($tempVttPath, $localVttPath);
                    $this->line("   ✓ Đã lưu VTT: " . str_replace(base_path(), '', $localVttPath));
                    $successCount++;
                } else {
                    $this->error("   ✖ Không tìm thấy file VTT đã convert.");
                    $failCount++;
                }
            } else {
                $this->error("   ✖ Lỗi xảy ra khi convert file này.");
                $failCount++;
            }

            // Xóa file video tạm thời
            if (File::exists($tempMp4Path)) {
                File::delete($tempMp4Path);
            }
            
            $this->newLine();
        }

        $this->info("Hoàn tất! Thành công: {$successCount} | Bỏ qua: {$skipCount} | Lỗi: {$failCount}");
        $this->info("Các file VTT được lưu tại: {$storageBasePath}");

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

    /**
     * Tải file từ S3 xuống local theo dạng stream để tránh tốn RAM.
     */
    private function downloadFileFromS3Stream($disk, string $s3Path, string $localPath): void
    {
        $readStream = $disk->readStream($s3Path);
        if (!is_resource($readStream)) {
            throw new \RuntimeException("Không mở được stream đọc từ S3: {$s3Path}");
        }

        $writeStream = fopen($localPath, 'wb');
        if ($writeStream === false) {
            fclose($readStream);
            throw new \RuntimeException("Không tạo được file tạm local: {$localPath}");
        }

        try {
            stream_copy_to_stream($readStream, $writeStream);
        } finally {
            fclose($readStream);
            fclose($writeStream);
        }
    }
}
