<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

/**
 * Xóa / làm mờ vùng logo (watermark) bằng ffmpeg filter delogo.
 *
 * Logic delogo + ffmpeg giống VideoRemoveLogoCommandBackup (preset, SAR, timeline, cut_from).
 * --vietnix: chỉ tải S3 -> delogo -> lưu local cùng tên/key S3 (upload S3 / Demucs voice tạm tắt, xem hằng bên dưới).
 *
 * Yêu cầu: ffmpeg (ffprobe) trên PATH.
 */
class VideoRemoveLogoCommand extends Command
{
    /** Tạm thời tắt: sau delogo batch, upload đè object lên Vietnix. */
    private const VIETNIX_UPLOAD_AFTER_DELOGO = false;

    /** Tạm thời tắt: Demucs *_no_vocals + upload. */
    private const VIETNIX_DEMUCS_VOICE_AFTER_DELOGO = false;

    /**
     * Tham số delogo tham chiếu cho video 1512×1080 — banner Little Fox (ảnh mẫu):
     * một hình chữ nhật phủ vùng logo ngang góc trên (điều chỉnh bằng --x/--y/--w/--h nếu lệch).
     */
    private const PRESET_LITTLEFOX_REF_WIDTH = 1512;

    private const PRESET_LITTLEFOX_REF_HEIGHT = 1080;

    private const PRESET_LITTLEFOX_X = 9;

    private const PRESET_LITTLEFOX_Y = 9;

    private const PRESET_LITTLEFOX_W = 600;

    private const PRESET_LITTLEFOX_H = 95;

    protected $signature = 'video:remove-logo
                            {path? : Đường dẫn mp4 relative từ storage/app/public hoặc đường dẫn tuyệt đối (bỏ qua nếu --vietnix)}
                            {--vietnix : Quét S3 (--prefix), tải .mp4, delogo, lưu storage/app/public/... cùng tên file S3 (không upload S3 — tạm thời)}
                            {--prefix= : Ghi đè prefix S3 khi --vietnix (mặc định: VIET_NIX_FOLDER trong .env)}
                            {--disk=vietnix : Disk filesystem cho --vietnix}
                            {--force : Ghi đè file local đã có (--vietnix)}
                            {--preset=littlefox-banner : littlefox-banner (tỉ lệ theo khung hình) hoặc none (bắt buộc --x --y --w --h)}
                            {--x= : Góc trái vùng xóa (pixel)}
                            {--y= : Góc trên vùng xóa (pixel)}
                            {--w= : Chiều rộng vùng xóa}
                            {--h= : Chiều cao vùng xóa}
                            {--band=0 : Độ mềm viền delogo (0–64, xem ffmpeg delogo)}
                            {--show : show=1 — vẽ khung debug lên video (chỉ để chỉnh tọa độ)}
                            {--crf=20 : CRF cho libx264 (càng nhỏ chất lượng càng cao)}
                            {--output= : File đầu ra (mặc định: cùng thư mục, thêm hậu tố _nologo)}
                            {--from= : Chỉ áp dụng delogo từ giây này đến hết video (không cần --to). Cùng --to = khoảng [from, to]}
                            {--to= : Tùy chọn: đến giây này (t <= to). Bỏ qua nếu chỉ dùng --from (delogo đến hết)}
                            {--cut_from= : Số giây cắt ở cuối video (độ dài ra = tổng thời lượng − giá trị này; ví dụ 5 = bỏ 5s cuối)}
                            {--probe : Chỉ in kích thước/duration bằng ffprobe, không encode}';

    protected $description = 'FFmpeg delogo (giống backup); batch --vietnix: tải S3 -> lưu local cùng tên (upload/Demucs tạm tắt)';

    public function handle(): int
    {
        if ((bool) $this->option('vietnix')) {
            return $this->runVietnixRemoveLogoBatch();
        }

        $pathArg = (string) $this->argument('path');
        if (trim($pathArg) === '') {
            $this->error('Cần tham số {path} hoặc chạy với --vietnix.');

            return self::FAILURE;
        }

        return $this->runSingleLocalRemoveLogo($pathArg);
    }

    private function runSingleLocalRemoveLogo(string $pathArg): int
    {
        $sourcePath = $this->resolveLocalSourcePath($pathArg);
        if ($sourcePath === null) {
            $this->error('Không tìm thấy file: '.$pathArg);

            return self::FAILURE;
        }

        if (! $this->assertFfmpegAvailable()) {
            return self::FAILURE;
        }

        $probe = $this->ffprobeVideoMeta($sourcePath);
        if ($probe === null) {
            return self::FAILURE;
        }

        [$vw, $vh, $duration] = $probe;
        $this->info(sprintf('Video: %d×%d, ~%.1f s — %s', $vw, $vh, $duration, $sourcePath));

        if ((bool) $this->option('probe')) {
            return self::SUCCESS;
        }

        $outPath = $this->resolveOutputPath($sourcePath, (string) $this->option('output'));

        return $this->encodeDelogoFromFile($sourcePath, $outPath, $probe);
    }

    /**
    * Quét prefix S3, tải từng .mp4 tạm, delogo, lưu storage/app/public/... cùng tên file S3, xóa file tạm.
     * Upload S3 / Demucs: tắt tạm (VIETNIX_UPLOAD_AFTER_DELOGO, VIETNIX_DEMUCS_VOICE_AFTER_DELOGO).
     */
    private function runVietnixRemoveLogoBatch(): int
    {
        $prefixOpt = $this->option('prefix');
        $prefix = is_string($prefixOpt) && trim($prefixOpt) !== ''
            ? $this->normalizeS3Prefix($prefixOpt)
            : $this->normalizeS3Prefix((string) (config('vietnix.remove_logo_s3_folder') ?? ''));

        if ($prefix === '') {
            $this->error('Thiếu prefix S3: đặt VIET_NIX_FOLDER trong .env hoặc dùng --prefix=');

            return self::FAILURE;
        }

        if (! filled((string) config('filesystems.disks.vietnix.key'))) {
            $this->error('Chưa cấu hình disk vietnix (VIETNIX_S3_ACCESS_KEY / VIETNIX_S3_SECRET_KEY).');

            return self::FAILURE;
        }

        if (! $this->assertFfmpegAvailable()) {
            return self::FAILURE;
        }

        $diskName = (string) $this->option('disk');
        try {
            $disk = Storage::disk($diskName);
        } catch (\Throwable $e) {
            $this->error('Không mở được disk '.$diskName.': '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Vietnix prefix: '.$prefix);
        $this->info('Lưu không logo: storage/app/public/{cùng key S3, cùng tên file}.');

        $allFiles = $disk->listContents($prefix, true);
        $mp4Keys = [];
        foreach ($allFiles as $file) {
            if (($file['type'] ?? '') !== 'file') {
                continue;
            }
            $path = (string) ($file['path'] ?? '');
            if ($path === '') {
                continue;
            }
            if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'mp4') {
                continue;
            }
            if (str_ends_with(strtolower($path), '_nologo.mp4')) {
                continue;
            }
            if (str_ends_with(strtolower($path), '_no_vocals.mp4')) {
                continue;
            }
            $mp4Keys[] = $path;
        }

        if ($mp4Keys === []) {
            $this->warn('Không có file .mp4 nào trong prefix: '.$prefix);

            return self::SUCCESS;
        }

        $this->info('Tìm thấy '.count($mp4Keys).' file .mp4.');

        $ok = 0;
        $skipped = 0;
        $fail = 0;
        $force = (bool) $this->option('force');

        foreach ($mp4Keys as $i => $s3Key) {
            $this->newLine();
            $this->info(sprintf('[%d/%d] %s', $i + 1, count($mp4Keys), $s3Key));

            $outRelative = ltrim(str_replace('\\', '/', $s3Key), '/');
            $outPath = storage_path('app/public/'.$outRelative);
            $downloadTempPath = $outPath.'.downloading';

            if (File::exists($outPath) && ! $force) {
                $this->comment('Bỏ qua (đã có '.$outRelative.'). Dùng --force để ghi đè.');
                $skipped++;

                continue;
            }

            File::ensureDirectoryExists(dirname($outPath));
            if (File::exists($downloadTempPath)) {
                @unlink($downloadTempPath);
            }

            try {
                $this->downloadFileFromS3Stream($disk, $s3Key, $downloadTempPath);
            } catch (\Throwable $e) {
                $this->error('Tải S3 thất bại: '.$e->getMessage());
                $fail++;
                @unlink($downloadTempPath);

                continue;
            }

            if ((bool) $this->option('probe')) {
                $probe = $this->ffprobeVideoMeta($downloadTempPath);
                @unlink($downloadTempPath);
                if ($probe === null) {
                    $fail++;
                } else {
                    $this->line(sprintf('  ffprobe: %d×%d', $probe[0], $probe[1]));
                    $ok++;
                }

                continue;
            }

            $code = $this->encodeDelogoFromFile($downloadTempPath, $outPath);
            @unlink($downloadTempPath);

            if ($code === self::SUCCESS) {
                $ok++;
            } else {
                $fail++;
                if (File::exists($outPath)) {
                    @unlink($outPath);
                }
            }
        }

        $this->newLine();
        $this->info(sprintf('Kết quả: thành công %d, bỏ qua %d, lỗi %d.', $ok, $skipped, $fail));

        return $fail > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function assertFfmpegAvailable(): bool
    {
        $which = new Process(['which', 'ffmpeg']);
        $which->run();
        if (! $which->isSuccessful()) {
            $this->error('Thiếu ffmpeg trên PATH.');

            return false;
        }

        return true;
    }

    private function normalizeS3Prefix(string $prefix): string
    {
        $prefix = trim(str_replace('\\', '/', $prefix), '/');

        return $prefix;
    }

    /**
     * @param  Filesystem&\Illuminate\Filesystem\FilesystemAdapter  $disk
     */
    private function downloadFileFromS3Stream(Filesystem $disk, string $s3Path, string $localPath): void
    {
        $readStream = $disk->readStream($s3Path);
        if (! is_resource($readStream)) {
            throw new \RuntimeException('Không mở được stream đọc từ S3: '.$s3Path);
        }

        $writeStream = fopen($localPath, 'wb');
        if ($writeStream === false) {
            fclose($readStream);
            throw new \RuntimeException('Không tạo được file tạm local: '.$localPath);
        }

        try {
            stream_copy_to_stream($readStream, $writeStream);
        } finally {
            fclose($readStream);
            fclose($writeStream);
        }
    }

    /**
     * Chạy delogo + libx264 (cùng logic VideoRemoveLogoCommandBackup::handle từ preset → ffmpeg).
     *
     * @param  array{0: int, 1: int, 2: float, 3: string|null}|null  $probeCache  ffprobe đã chạy (file đơn); null = tự probe (batch).
     */
    private function encodeDelogoFromFile(string $sourcePath, string $outPath, ?array $probeCache = null): int
    {
        $preset = (string) $this->option('preset');

        if ($probeCache !== null) {
            $probe = $probeCache;
        } else {
            $probe = $this->ffprobeVideoMeta($sourcePath);
            if ($probe === null) {
                return self::FAILURE;
            }
        }

        [$vw, $vh, $duration, $sampleAspectRatio] = $probe;
        if ($probeCache === null) {
            $this->info(sprintf('Video: %d×%d, ~%.1f s — %s', $vw, $vh, $duration, $sourcePath));
        }

        $x = $this->option('x');
        $y = $this->option('y');
        $w = $this->option('w');
        $h = $this->option('h');

        $hasAll = $x !== null && $x !== '' && $y !== null && $y !== '' && $w !== null && $w !== '' && $h !== null && $h !== '';

        if ($preset === 'none' || $preset === '') {
            if (! $hasAll) {
                $this->error('Với --preset=none cần đủ --x --y --w --h (pixel).');

                return self::FAILURE;
            }
            $xi = (int) $x;
            $yi = (int) $y;
            $wi = (int) $w;
            $hi = (int) $h;
        } elseif ($preset === 'littlefox-banner') {
            if ($hasAll) {
                $xi = (int) $x;
                $yi = (int) $y;
                $wi = (int) $w;
                $hi = (int) $h;
            } else {
                [$xi, $yi, $wi, $hi] = $this->scaleLittleFoxBanner($vw, $vh);
                $this->comment(sprintf(
                    'Preset littlefox-banner (scale từ %d×%d): delogo x=%d y=%d w=%d h=%d',
                    self::PRESET_LITTLEFOX_REF_WIDTH,
                    self::PRESET_LITTLEFOX_REF_HEIGHT,
                    $xi,
                    $yi,
                    $wi,
                    $hi
                ));
            }
        } else {
            $this->error('preset không hợp lệ: dùng littlefox-banner hoặc none.');

            return self::FAILURE;
        }

        if ($xi < 0 || $yi < 0 || $wi < 1 || $hi < 1 || $xi + $wi > $vw || $yi + $hi > $vh) {
            $this->error(sprintf(
                'Vùng delogo không nằm trong khung: x=%d y=%d w=%d h=%d (video %d×%d).',
                $xi,
                $yi,
                $wi,
                $hi,
                $vw,
                $vh
            ));

            return self::FAILURE;
        }

        $band = max(0, min(64, (int) $this->option('band')));
        $show = (bool) $this->option('show') ? 1 : 0;
        $crf = max(10, min(40, (int) $this->option('crf')));

        foreach (['from', 'to', 'cut_from'] as $opt) {
            $v = $this->option($opt);
            if ($v !== null && $v !== '' && ! is_numeric($v)) {
                $this->error("--{$opt} phải là số (giây).");

                return self::FAILURE;
            }
        }

        $fromSec = $this->parseOptionalSeconds($this->option('from'));
        $toSec = $this->parseOptionalSeconds($this->option('to'));
        $trimEndSec = $this->parseOptionalSeconds($this->option('cut_from'));

        if ($trimEndSec !== null) {
            if ($trimEndSec <= 0) {
                $this->error('--cut_from phải lớn hơn 0 (số giây cần cắt ở cuối).');

                return self::FAILURE;
            }
            if ($duration <= 0) {
                $this->error('Không dùng được --cut_from: không đọc được độ dài video (duration).');

                return self::FAILURE;
            }
            if ($trimEndSec >= $duration) {
                $this->error(sprintf(
                    '--cut_from (%.3g s) phải nhỏ hơn độ dài video (~%.1f s).',
                    $trimEndSec,
                    $duration
                ));

                return self::FAILURE;
            }
        }

        $outputDurationSec = null;
        if ($trimEndSec !== null) {
            $outputDurationSec = max(0.0, $duration - $trimEndSec);
        }

        if ($fromSec !== null && $toSec !== null && $fromSec >= $toSec) {
            $this->error('--from phải nhỏ hơn --to.');

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname($outPath));

        $vf = sprintf('delogo=x=%d:y=%d:w=%d:h=%d:show=%d', $xi, $yi, $wi, $hi, $show);
        if ($band > 0) {
            $vf .= sprintf(':band=%d', $band);
        }

        $enable = $this->buildDelogoEnableExpression($fromSec, $toSec);
        if ($enable !== null) {
            $vf .= ':enable='.$enable;
            $timelineHint = $this->describeDelogoTimeline($fromSec, $toSec);
            $this->comment('Timeline delogo: '.$enable.' — '.$timelineHint);
        }

        $setsar = $this->buildSetsarFilterPart($sampleAspectRatio);
        if ($setsar !== '') {
            $vf .= ','.$setsar;
        }

        $this->info('ffmpeg: delogo + libx264...');
        if ($trimEndSec !== null && $outputDurationSec !== null) {
            $this->comment(sprintf(
                'Cắt cuối: video ~%.1f s, bỏ %.3g s cuối → giữ ~%.3g s (-t), tức cắt từ ~%.3g s đến hết.',
                $duration,
                $trimEndSec,
                $outputDurationSec,
                $outputDurationSec
            ));
        }
        $this->line('$ ffmpeg -i ...'.($outputDurationSec !== null ? ' -t …' : '').' -vf "'.$vf.'" ...');

        $cmd = [
            'ffmpeg', '-y', '-hide_banner', '-loglevel', 'warning',
            '-i', $sourcePath,
        ];
        if ($outputDurationSec !== null) {
            $cmd[] = '-t';
            $cmd[] = $this->formatSecondsForFfmpeg($outputDurationSec);
        }
        $cmd = array_merge($cmd, [
            '-vf', $vf,
            '-c:v', 'libx264', '-crf', (string) $crf, '-preset', 'medium',
            '-c:a', 'copy',
            '-movflags', '+faststart',
            $outPath,
        ]);

        $process = new Process($cmd);
        $process->setTimeout(null);
        $process->run(function (string $type, string $buffer): void {
            $this->output->write($buffer);
        });

        if (! $process->isSuccessful()) {
            $this->error(trim($process->getErrorOutput()));

            return self::FAILURE;
        }

        $this->info('Xong: '.$outPath);
        if ($show === 1) {
            $this->warn('Đang bật --show (khung debug). Chạy lại không --show khi đã chỉnh xong vùng.');
        }

        return self::SUCCESS;
    }

    /**
     * Biểu thức enable cho filter (timeline). Dấu phẩy trong hàm phải escape \, theo FFmpeg.
     *
     * @see https://ffmpeg.org/ffmpeg-filters.html#Timeline-editing
     */
    private function buildDelogoEnableExpression(?float $fromSec, ?float $toSec): ?string
    {
        if ($fromSec === null && $toSec === null) {
            return null;
        }

        if ($fromSec !== null && $toSec !== null) {
            return sprintf(
                'between(t\\,%s\\,%s)',
                $this->formatSecondsForExpr($fromSec),
                $this->formatSecondsForExpr($toSec)
            );
        }

        if ($fromSec !== null) {
            return sprintf('gte(t\\,%s)', $this->formatSecondsForExpr($fromSec));
        }

        return sprintf('lte(t\\,%s)', $this->formatSecondsForExpr((float) $toSec));
    }

    private function describeDelogoTimeline(?float $fromSec, ?float $toSec): string
    {
        if ($fromSec !== null && $toSec !== null) {
            return sprintf('khoảng [%.3g s, %.3g s]', $fromSec, $toSec);
        }
        if ($fromSec !== null) {
            return sprintf('từ %.3g s đến hết video (t = giây)', $fromSec);
        }

        return sprintf('từ đầu đến %.3g s (t = giây)', (float) $toSec);
    }

    private function formatSecondsForExpr(float $s): string
    {
        $s = max(0.0, $s);

        return rtrim(rtrim(sprintf('%.3F', $s), '0'), '.') ?: '0';
    }

    /** Chuỗi giây cho tham số ffmpeg -t (giữ độ chính xác hợp lý). */
    private function formatSecondsForFfmpeg(float $s): string
    {
        $s = max(0.0, $s);

        return rtrim(rtrim(sprintf('%.6F', $s), '0'), '.') ?: '0';
    }

    private function parseOptionalSeconds(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (! is_numeric($value)) {
            return null;
        }

        $f = (float) $value;

        return $f < 0 ? 0.0 : $f;
    }

    /**
     * Đọc SAR nguồn để sau encode vẫn gắn đúng tỉ lệ mẫu (tránh video ra bị co giãn / hiển thị sai scale so với bản gốc).
     *
     * @return array{0: int, 1: int, 2: float, 3: string|null}|null [width, height, duration, sample_aspect_ratio]
     */
    private function ffprobeVideoMeta(string $path): ?array
    {
        $p = new Process([
            'ffprobe', '-v', 'error',
            '-print_format', 'json',
            '-show_streams',
            '-show_format',
            $path,
        ]);
        $p->run();
        if (! $p->isSuccessful()) {
            $this->error('ffprobe thất bại: '.$p->getErrorOutput());

            return null;
        }

        $data = json_decode($p->getOutput(), true);
        if (! is_array($data)) {
            $this->error('ffprobe JSON không hợp lệ.');

            return null;
        }

        $streams = $data['streams'] ?? [];
        $video = null;
        foreach ($streams as $s) {
            if (($s['codec_type'] ?? '') === 'video') {
                $video = $s;
                break;
            }
        }

        if ($video === null || ! isset($video['width'], $video['height'])) {
            $this->error('Không tìm thấy stream video trong ffprobe.');

            return null;
        }

        $duration = (float) ($data['format']['duration'] ?? 0.0);

        $sar = $video['sample_aspect_ratio'] ?? null;
        $sar = is_string($sar) && $sar !== '' ? $sar : null;

        return [(int) $video['width'], (int) $video['height'], $duration, $sar];
    }

    /**
     * Chuỗi filter setsar để khớp SAR nguồn (tránh file ra bị co giãn / tỉ lệ khác khi phát).
     *
     * @return string rỗng nếu không cần thêm filter
     */
    private function buildSetsarFilterPart(?string $sampleAspectRatio): string
    {
        if ($sampleAspectRatio === null || $sampleAspectRatio === '' || $sampleAspectRatio === 'N/A') {
            return '';
        }

        if ($sampleAspectRatio === '0:0' || $sampleAspectRatio === '1:1') {
            return 'setsar=1';
        }

        if (preg_match('/^(\d+):(\d+)$/', $sampleAspectRatio, $m)) {
            $num = (int) $m[1];
            $den = (int) $m[2];
            if ($den === 0 || $num === 0) {
                return 'setsar=1';
            }

            return 'setsar='.$num.'/'.$den;
        }

        return '';
    }

    /**
     * Scale vùng banner từ tham chiếu 1512×1080 sang kích thước thực tế.
     *
     * @return array{0: int, 1: int, 2: int, 3: int}
     */
    private function scaleLittleFoxBanner(int $vw, int $vh): array
    {
        $rx = self::PRESET_LITTLEFOX_REF_WIDTH;
        $ry = self::PRESET_LITTLEFOX_REF_HEIGHT;

        $x = (int) round(self::PRESET_LITTLEFOX_X * $vw / $rx);
        $y = (int) round(self::PRESET_LITTLEFOX_Y * $vh / $ry);
        $w = (int) round(self::PRESET_LITTLEFOX_W * $vw / $rx);
        $h = (int) round(self::PRESET_LITTLEFOX_H * $vh / $ry);

        return [$x, $y, $w, $h];
    }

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

        foreach ([
            storage_path('app/public/'.$path),
            base_path($path),
            public_path($path),
        ] as $full) {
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

        return $dir.'/'.$base.'_nologo.mp4';
    }
}
