<?php

namespace App\Console\Commands;

use App\Helpers\GoogleDriveHelper;
use App\Models\CrawlerDataJob;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class VietnixSyncCrawlerSrtJobsCommand extends Command
{
    /** Trạng thái sau khi upload S3 thành công */
    private const STATUS_UPLOADED = 2;

    protected $signature = 'vietnix:sync-crawler-srt-jobs
                            {--limit=0 : Số bản ghi tối đa (0 = không giới hạn)}
                            {--id= : Chỉ xử lý crawler_data_jobs.id này}
                            {--dry-run : Chỉ in object key, không tải/upload}
                            {--force : Upload lại cả bản ghi đã status=2}
                            {--bucket= : Ghi đè VIETNIX_S3_BUCKET}
                            {--public : ACL public-read khi upload}
                            {--timeout=3600 : Timeout tải file (giây)}
                            {--credentials= : Đường dẫn JSON service account Drive (mặc định: config google.drive.credentials_path)}
                            {--http-fallback : Nếu không có drive_file_id, thử tải bằng HTTP từ file_url (hay gặp HTML/quota)}';

    protected $description = 'Đọc crawler_data_jobs, tải file .srt qua Google Drive API (alt=media) rồi upload Vietnix S3: Stories/littlefox-subtitles/{level}/{folder_name}/';

    public function handle(): int
    {
        $accessKey = (string) config('vietnix.access_key');
        $secretKey = (string) config('vietnix.secret_key');
        $endpoint = (string) config('vietnix.endpoint');
        $region = (string) (config('vietnix.region') ?: 'auto');
        $bucket = (string) ($this->option('bucket') ?: config('vietnix.bucket'));
        $baseKey = trim((string) config('vietnix.crawler_srt_upload_base_key', 'Stories/littlefox-subtitles'), '/');

        if ($accessKey === '' || $secretKey === '' || $endpoint === '') {
            $this->error('Thiếu cấu hình Vietnix S3 (VIETNIX_S3_ACCESS_KEY, VIETNIX_S3_SECRET_KEY, VIETNIX_S3_ENDPOINT).');

            return self::FAILURE;
        }

        if ($bucket === '') {
            $this->error('Thiếu VIETNIX_S3_BUCKET hoặc --bucket=');

            return self::FAILURE;
        }

        try {
            $client = new S3Client([
                'version' => 'latest',
                'region' => $region,
                'endpoint' => $endpoint,
                'credentials' => [
                    'key' => $accessKey,
                    'secret' => $secretKey,
                ],
                'use_path_style_endpoint' => true,
                'bucket_endpoint' => false,
            ]);
        } catch (\Throwable $e) {
            $this->error('Không tạo được S3 client: '.$e->getMessage());

            return self::FAILURE;
        }

        $query = CrawlerDataJob::query()->orderBy('id');

        $idOpt = $this->option('id');
        if ($idOpt !== null && $idOpt !== '') {
            $query->where('id', (int) $idOpt);
        }

        if (! (bool) $this->option('force')) {
            $query->where('status', '<', self::STATUS_UPLOADED);
        }

        $limit = (int) $this->option('limit');
        if ($limit > 0) {
            $query->limit($limit);
        }

        $jobs = $query->get();
        if ($jobs->isEmpty()) {
            $this->warn('Không có bản ghi nào cần xử lý.');

            return self::SUCCESS;
        }

        $this->line("Bucket: {$bucket}");
        $this->line("Base key: {$baseKey}");

        $driveCredentials = (string) ($this->option('credentials') ?: config('google.drive.credentials_path'));
        if ($driveCredentials === '' || ! File::isFile($driveCredentials)) {
            $this->error('Thiếu file JSON service account Google Drive (GOOGLE_DRIVE_CREDENTIALS_PATH hoặc --credentials=).');

            return self::FAILURE;
        }
        $this->line('Drive API: '.$driveCredentials);
        $this->newLine();

        $ok = 0;
        $fail = 0;
        $dry = (bool) $this->option('dry-run');
        $timeout = max(60, (int) $this->option('timeout'));
        $httpFallback = (bool) $this->option('http-fallback');

        foreach ($jobs as $job) {
            if (trim((string) $job->file_url) === '') {
                $this->warn("Bỏ qua id={$job->id}: file_url trống.");
                $fail++;

                continue;
            }

            $objectKey = $this->buildObjectKey($job, $baseKey);

            if ($dry) {
                $this->line("[dry-run] id={$job->id} → {$objectKey}");
                $ok++;

                continue;
            }

            $tmp = tempnam(sys_get_temp_dir(), 'vn_crawl_srt_');
            if ($tmp === false) {
                $this->error("id={$job->id}: không tạo được file tạm.");
                $fail++;

                continue;
            }

            try {
                $fileId = $this->resolveDriveFileId($job);
                if ($fileId !== null && trim($fileId) !== '') {
                    $this->downloadFromDriveApi($fileId, $tmp, $timeout, $driveCredentials);
                } elseif ($httpFallback) {
                    $this->downloadToTempHttp((string) $job->file_url, $tmp, $timeout);
                } else {
                    throw new \RuntimeException(
                        'Không có drive_file_id trong request và không parse được id từ file_url. '
                        .'Chạy lại drive:scan hoặc thêm --http-fallback (dễ lỗi HTML/quota).'
                    );
                }

                $params = [
                    'Bucket' => $bucket,
                    'Key' => $objectKey,
                    'Body' => fopen($tmp, 'rb'),
                    'ContentType' => 'application/x-subrip',
                ];
                if ($this->option('public')) {
                    $params['ACL'] = 'public-read';
                }

                $result = $client->putObject($params);

                $etag = (string) ($result->get('ETag') ?? '');
                $downloadSource = ($fileId !== null && trim((string) $fileId) !== '') ? 'google_drive_api' : 'http';

                $response = array_merge($job->response ?? [], [
                    's3_bucket' => $bucket,
                    's3_key' => $objectKey,
                    's3_etag' => $etag,
                    'uploaded_at' => now()->toIso8601String(),
                    'download_source' => $downloadSource,
                ]);

                $job->update([
                    'status' => self::STATUS_UPLOADED,
                    'response' => $response,
                ]);

                $this->info("OK id={$job->id} → {$objectKey}");
                $ok++;
            } catch (AwsException $e) {
                $this->error("id={$job->id} S3: ".$e->getAwsErrorMessage());
                $fail++;
            } catch (\Throwable $e) {
                $this->error("id={$job->id}: ".$e->getMessage());
                $fail++;
            } finally {
                if (is_file($tmp)) {
                    @unlink($tmp);
                }
            }
        }

        $this->newLine();
        $this->info("Done. Success: {$ok}  Failed: {$fail}");

        return $fail > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function buildObjectKey(CrawlerDataJob $job, string $baseKey): string
    {
        $level = trim((string) $job->level);
        if ($level === '') {
            $level = 'L1';
        }

        $folderSeg = $this->sanitizePathSegment((string) $job->folder_name);
        $basename = $this->resolveSrtBasename($job);

        return $baseKey.'/'.$level.'/'.$folderSeg.'/'.$basename;
    }

    private function resolveSrtBasename(CrawlerDataJob $job): string
    {
        $req = $job->request ?? [];
        $path = isset($req['drive_path']) ? (string) $req['drive_path'] : '';
        if ($path !== '') {
            $base = basename(str_replace('\\', '/', $path));
            if ($base !== '') {
                return str_ends_with(strtolower($base), '.srt') ? $base : ($base.'.srt');
            }
        }

        return 'subtitle-'.$job->id.'.srt';
    }

    private function sanitizePathSegment(string $name): string
    {
        $s = trim($name);
        if ($s === '') {
            return '_root';
        }
        $s = str_replace(['/', '\\'], '-', $s);

        return $s !== '' ? $s : '_root';
    }

    private function resolveDriveFileId(CrawlerDataJob $job): ?string
    {
        $req = $job->request ?? [];
        if (! empty($req['drive_file_id'])) {
            return (string) $req['drive_file_id'];
        }

        return GoogleDriveHelper::parseFileId((string) $job->file_url);
    }

    /**
     * Dùng Guzzle + Bearer token (fetchAccessTokenWithAssertion), tránh authorize()->getHttpClient()->get()
     * (một số phiên bản client gây lỗi "Magic request methods require a URI...").
     */
    private function downloadFromDriveApi(string $fileId, string $tmpPath, int $timeoutSeconds, string $credentialsPath): void
    {
        $fileId = trim($fileId);
        if ($fileId === '') {
            throw new \RuntimeException('drive_file_id rỗng.');
        }

        $googleClient = new GoogleClient;
        $googleClient->setAuthConfig($credentialsPath);
        $googleClient->setScopes([GoogleDrive::DRIVE_READONLY]);

        $tokenData = $googleClient->fetchAccessTokenWithAssertion();
        if (isset($tokenData['error'])) {
            $msg = (string) ($tokenData['error_description'] ?? $tokenData['error']);

            throw new \RuntimeException('Drive OAuth: '.$msg);
        }
        $bearer = (string) ($tokenData['access_token'] ?? '');
        if ($bearer === '') {
            throw new \RuntimeException('Không lấy được access token Google (service account).');
        }

        $url = 'https://www.googleapis.com/drive/v3/files/'.rawurlencode($fileId).'?alt=media&supportsAllDrives=true&acknowledgeAbuse=true';

        $guzzle = new GuzzleClient([
            'timeout' => $timeoutSeconds,
            'http_errors' => false,
        ]);

        $response = $guzzle->request('GET', $url, [
            'headers' => [
                'Authorization' => 'Bearer '.$bearer,
            ],
            'stream' => true,
        ]);

        $code = $response->getStatusCode();
        if ($code < 200 || $code >= 300) {
            $errBody = (string) $response->getBody();
            $snippet = mb_substr($errBody, 0, 400);

            throw new \RuntimeException("Drive API HTTP {$code} cho file {$fileId}. {$snippet}");
        }

        $stream = $response->getBody();
        $out = fopen($tmpPath, 'wb');
        if ($out === false) {
            throw new \RuntimeException('Không mở được file tạm để ghi.');
        }
        try {
            while (! $stream->eof()) {
                $chunk = $stream->read(1024 * 1024);
                if ($chunk === '') {
                    break;
                }
                fwrite($out, $chunk);
            }
        } finally {
            fclose($out);
        }

        $size = filesize($tmpPath);
        if ($size === false || $size < 10) {
            throw new \RuntimeException('File tải về quá nhỏ hoặc rỗng.');
        }

        $head = @file_get_contents($tmpPath, false, null, 0, 64);
        if (is_string($head) && (str_starts_with($head, '<!DOCTYPE') || stripos($head, '<html') !== false)) {
            throw new \RuntimeException('Tải về là HTML, không phải file .srt.');
        }
    }

    private function downloadToTempHttp(string $url, string $tmpPath, int $timeoutSeconds): void
    {
        $response = Http::timeout($timeoutSeconds)
            ->withOptions(['allow_redirects' => true])
            ->sink($tmpPath)
            ->get($url);

        if (! $response->successful()) {
            throw new \RuntimeException('HTTP '.$response->status().' khi tải '.$url);
        }

        $size = filesize($tmpPath);
        if ($size === false || $size < 10) {
            throw new \RuntimeException('File tải về quá nhỏ hoặc rỗng (có thể Google trả trang HTML thay vì .srt).');
        }

        $head = @file_get_contents($tmpPath, false, null, 0, 64);
        if (is_string($head) && (str_starts_with($head, '<!DOCTYPE') || stripos($head, '<html') !== false)) {
            throw new \RuntimeException('Tải về là HTML (thường gặp với link Drive lớn / virus scan), không phải file .srt.');
        }
    }
}
