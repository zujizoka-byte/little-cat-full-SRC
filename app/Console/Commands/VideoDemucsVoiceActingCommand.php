<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;

/**
 * Tách stem "no_vocals" bằng Demucs (ffmpeg → wav → demucs → mux lại video + audio).
 * Không dùng database — chỉ đường dẫn file trong storage (vd. Stories/littlefox/.../file.mp4).
 *
 * Yêu cầu máy chạy: ffmpeg, Python có cài demucs (xem --python).
 */
class VideoDemucsVoiceActingCommand extends Command
{
    protected $signature = 'video:demucs-voice-acting
                            {path : Đường dẫn mp4 relative từ storage/app/public hoặc đường dẫn tuyệt đối}
                            {--python= : Binary Python chạy demucs (mặc định env DEMUCS_PYTHON hoặc python3)}
                            {--model=htdemucs : Model Demucs (vd. htdemucs, htdemucs_ft)}
                            {--output= : File mp4 đầu ra (mặc định: cùng thư mục nguồn, thêm hậu tố _no_vocals)}
                            {--keep-temp : Giữ thư mục làm việc (debug)}
                            {--dry-run : Chỉ in đường dẫn đã resolve, không xử lý}';

    protected $description = 'Demucs: tách vocal, mux lại video + no_vocals (chỉ file local, không DB)';

    public function handle(): int
    {
        $pathArg = (string) $this->argument('path');
        $model = (string) $this->option('model');
        $pythonBin = $this->resolvePythonBinary();

        $sourcePath = $this->resolveLocalSourcePath($pathArg);
        if ($sourcePath === null) {
            $this->error('Không tìm thấy file mp4: '.$pathArg);
            $this->line('Gợi ý: đặt trong storage/app/public/... hoặc đường dẫn tuyệt đối. Bọc path có khoảng trắng bằng dấu ngoặc kép.');

            return self::FAILURE;
        }

        $outPath = $this->resolveOutputPath($sourcePath, (string) $this->option('output'));

        if ((bool) $this->option('dry-run')) {
            $this->info('[dry-run]');
            $this->line('Python: '.$pythonBin);
            $this->line('Nguồn: '.$sourcePath);
            $this->line('Đích:  '.$outPath);

            return self::SUCCESS;
        }

        $ffmpegWhich = new Process(['which', 'ffmpeg']);
        $ffmpegWhich->run();
        if (! $ffmpegWhich->isSuccessful()) {
            $this->error('Thiếu ffmpeg trên PATH.');

            return self::FAILURE;
        }

        if (! $this->assertPythonUsable($pythonBin)) {
            return self::FAILURE;
        }

        $demucsCheck = new Process([$pythonBin, '-m', 'demucs', '--help']);
        $demucsCheck->setTimeout(60);
        $demucsCheck->run();
        if (! $demucsCheck->isSuccessful()) {
            $this->error('Không chạy được `'.$pythonBin.' -m demucs`. Cài: '.$pythonBin.' -m pip install demucs');
            $this->line($demucsCheck->getErrorOutput());

            return self::FAILURE;
        }

        $workId = md5($sourcePath);
        $workDir = storage_path('app/temp/demucs/'.$workId);
        File::ensureDirectoryExists($workDir);

        $inputMp4 = $workDir.'/input.mp4';
        $inputWav = $workDir.'/input.wav';
        $demucsOut = $workDir.'/demucs_out';
        $mergedMp4 = $workDir.'/voice_acting_merged.mp4';

        $ok = false;
        try {
            $this->info('Chuẩn bị file mp4...');
            if (! @copy($sourcePath, $inputMp4)) {
                $this->error('copy thất bại: '.$sourcePath.' → '.$inputMp4);

                return self::FAILURE;
            }

            $this->info('ffmpeg: mp4 → wav...');
            $this->runProcessQuiet([
                'ffmpeg', '-y', '-hide_banner', '-loglevel', 'error',
                '-i', $inputMp4,
                '-vn', '-acodec', 'pcm_s16le', '-ar', '44100', '-ac', '2',
                $inputWav,
            ], $workDir);

            $this->info('demucs: tách stem --two-stems vocals → no_vocals.wav...');
            $this->comment('→ Có thể chạy rất lâu trên CPU (vài chục phút với file dài). Lần đầu Demucs còn tải model (~vài trăm MB). Log chi tiết bên dưới.');
            File::ensureDirectoryExists($demucsOut);
            $this->runProcessStreaming([
                $pythonBin, '-m', 'demucs',
                '-v',
                '-n', $model,
                '--two-stems', 'vocals',
                '-o', $demucsOut,
                $inputWav,
            ], $workDir, null);

            $trackBase = pathinfo($inputWav, PATHINFO_FILENAME);
            $noVocalsWav = $this->resolveNoVocalsPath($demucsOut, $model, $trackBase);
            if ($noVocalsWav === null) {
                $this->error('Không tìm thấy no_vocals.wav trong: '.$demucsOut);

                return self::FAILURE;
            }
            $this->line('Stem: '.$noVocalsWav);

            $this->info('ffmpeg: mux video (copy) + no_vocals (aac)...');
            $this->runProcessQuiet([
                'ffmpeg', '-y', '-hide_banner', '-loglevel', 'error',
                '-i', $inputMp4,
                '-i', $noVocalsWav,
                '-map', '0:v:0',
                '-map', '1:a:0',
                '-c:v', 'copy',
                '-c:a', 'aac', '-b:a', '192k',
                '-shortest',
                $mergedMp4,
            ], $workDir);

            File::ensureDirectoryExists(dirname($outPath));
            if (! @copy($mergedMp4, $outPath)) {
                $this->error('Không ghi được file đích: '.$outPath);

                return self::FAILURE;
            }

            $this->info('Xong: '.$outPath);
            $ok = true;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        } finally {
            $keep = (bool) $this->option('keep-temp');
            if ($keep) {
                $this->warn('Giữ thư mục tạm: '.$workDir);
            } elseif ($ok && File::isDirectory($workDir)) {
                File::deleteDirectory($workDir);
            } elseif (! $ok && File::isDirectory($workDir)) {
                $this->warn('Lỗi — giữ thư mục tạm để debug: '.$workDir);
            }
        }

        return self::SUCCESS;
    }

    private function resolvePythonBinary(): string
    {
        $opt = trim((string) $this->option('python'));
        if ($opt !== '') {
            return $opt;
        }

        $env = env('DEMUCS_PYTHON');
        if (is_string($env) && trim($env) !== '') {
            return trim($env);
        }

        return 'python3';
    }

    private function assertPythonUsable(string $pythonBin): bool
    {
        if (str_contains($pythonBin, DIRECTORY_SEPARATOR) || str_contains($pythonBin, '/')) {
            if (! is_file($pythonBin) || ! is_executable($pythonBin)) {
                $this->error('Không tìm thấy hoặc không chạy được Python: '.$pythonBin);

                return false;
            }

            return true;
        }

        $p = new Process(['which', $pythonBin]);
        $p->run();
        if (! $p->isSuccessful()) {
            $this->error('Không tìm thấy trên PATH: '.$pythonBin);

            return false;
        }

        return true;
    }

    /**
     * Relative từ storage/app/public, hoặc đường dẫn tuyệt đối.
     */
    private function resolveLocalSourcePath(string $path): ?string
    {
        $path = trim($path);
        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        if (is_file($path)) {
            return $path;
        }

        $candidates = [
            storage_path('app/public/'.$path),
            base_path($path),
            public_path($path),
        ];

        foreach ($candidates as $full) {
            if (is_file($full)) {
                return $full;
            }
        }

        return null;
    }

    private function resolveOutputPath(string $sourcePath, string $outputOption): string
    {
        $o = trim($outputOption);
        if ($o !== '') {
            if (str_starts_with($o, '/')) {
                return $o;
            }

            return storage_path('app/public/'.$o);
        }

        $dir = dirname($sourcePath);
        $base = pathinfo($sourcePath, PATHINFO_FILENAME);

        return $dir.'/'.$base.'_no_vocals.mp4';
    }

    /**
     * Demucs ghi: {out}/{model_name}/{track}/no_vocals.wav — thử path cố định rồi glob.
     */
    private function resolveNoVocalsPath(string $demucsOut, string $model, string $trackBase): ?string
    {
        $direct = $demucsOut.'/'.$model.'/'.$trackBase.'/no_vocals.wav';
        if (is_file($direct)) {
            return $direct;
        }

        $pattern = $demucsOut.'/*/'.$trackBase.'/no_vocals.wav';
        $matches = glob($pattern) ?: [];

        return $matches[0] ?? null;
    }

    private function runProcessQuiet(array $command, string $cwd, ?int $timeoutSeconds = 3600): void
    {
        $this->line('$ '.implode(' ', array_map(fn ($a) => preg_match('/\s/', $a) ? '"'.$a.'"' : $a, $command)));

        $process = new Process($command, $cwd);
        $process->setTimeout($timeoutSeconds);
        $process->run();

        if (! $process->isSuccessful()) {
            $err = trim($process->getErrorOutput()."\n".$process->getOutput());
            throw new \RuntimeException("Lệnh thất bại (exit {$process->getExitCode()}):\n".$err);
        }
    }

    /**
     * In stdout/stderr theo thời gian thực (Demucs/tqdm không bị “im lặng” khi chạy lâu).
     */
    private function runProcessStreaming(array $command, string $cwd, ?int $timeoutSeconds = 3600): void
    {
        $this->line('$ '.implode(' ', array_map(fn ($a) => preg_match('/\s/', $a) ? '"'.$a.'"' : $a, $command)));
        $this->newLine();

        putenv('PYTHONUNBUFFERED=1');
        $process = new Process($command, $cwd);
        $process->setTimeout($timeoutSeconds);
        $process->run(function (string $type, string $buffer): void {
            $this->output->write($buffer);
        });

        if (! $process->isSuccessful()) {
            $err = trim($process->getErrorOutput()."\n".$process->getOutput());
            throw new \RuntimeException("Lệnh thất bại (exit {$process->getExitCode()}):\n".$err);
        }

        $this->newLine();
    }
}
