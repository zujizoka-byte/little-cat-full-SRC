<?php

namespace App\Console\Commands;

use App\Helpers\GoogleDriveHelper;
use App\Models\CrawlerDataJob;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DriveScanSrtCommand extends Command
{
    private const FOLDER_MIME = 'application/vnd.google-apps.folder';

    /** @var list<string> */
    private const LEVEL_VIDEO_ROOTS = ['L1 Video', 'L2 Video', 'L3 Video', 'L4 Video', 'L5 Video'];

    protected $signature = 'drive:scan-srt
                            {--folder= : Root Drive folder ID (default: config google.drive.root_folder_id)}
                            {--credentials= : Path to service account JSON (default: config google.drive.credentials_path)}
                            {--max-depth=0 : Max recursion depth (0 = unlimited)}
                            {--max-items=0 : Max .srt files listed (0 = unlimited)}
                            {--no-urls : Do not print per-file Drive URLs}
                            {--no-db : Do not write crawler_data_jobs rows}';

    protected $description = 'Scan Drive for .srt, sum sizes, optionally save jobs (L1–L5 Video trees) to crawler_data_jobs.';

    private int $srtCount = 0;

    private int $itemsListed = 0;

    private int $totalBytes = 0;

    private int $savedToDb = 0;

    private int $skippedOutsideLevelTree = 0;

    public function handle(): int
    {
        $credentialsPath = (string) ($this->option('credentials') ?: config('google.drive.credentials_path'));
        $folderId = (string) ($this->option('folder') ?: config('google.drive.root_folder_id'));
        $maxDepth = (int) $this->option('max-depth');
        $maxItems = (int) $this->option('max-items');

        if ($maxDepth < 0) {
            $maxDepth = 0;
        }
        if ($maxItems < 0) {
            $maxItems = 0;
        }

        if ($credentialsPath === '' || ! File::isFile($credentialsPath)) {
            $this->error('Service account JSON not found.');
            $this->line('Set GOOGLE_DRIVE_CREDENTIALS_PATH or use --credentials=/absolute/path/to/key.json');

            return self::FAILURE;
        }

        if ($folderId === '') {
            $this->error('Missing folder ID. Use --folder= or GOOGLE_DRIVE_ROOT_FOLDER_ID.');

            return self::FAILURE;
        }

        try {
            $client = new Client;
            $client->setAuthConfig($credentialsPath);
            $client->setScopes([Drive::DRIVE_READONLY]);

            $drive = new Drive($client);

            $this->line("Root folder ID: {$folderId}");
            $this->line("Credentials: {$credentialsPath}");

            $rootFolderName = $this->fetchFolderName($drive, $folderId);
            if ($rootFolderName !== '') {
                $this->line("Root folder name: {$rootFolderName}");
                if ($this->levelFromLxVideoFolderName($rootFolderName) !== null) {
                    $this->warn(
                        'Root đang là một thư mục "L1 Video" … "L5 Video", không phải thư mục cha (thường tên "VIDEO"). '
                        .'Mọi file sẽ chỉ gán đúng một level (L1…L5) tương ứng thư mục đó. '
                        .'Để có đủ L1–L5 trong DB, đặt GOOGLE_DRIVE_ROOT_FOLDER_ID = folder cha chứa cả L1 Video … L5 Video '
                        .'(vd. id của folder VIDEO).'
                    );
                }
            } else {
                $this->warn('Could not read root folder name; paths may miss L1 Video… prefix — L1–L5 parsing can skip rows.');
            }

            if (! $this->option('no-urls')) {
                $this->comment('Mỗi file: file_url = link xem Drive (/file/d/…/view?usp=drive_link); direct_download_url (uc) = link tải trực tiếp.');
            }
            if (! $this->option('no-db')) {
                $this->comment('DB: chỉ lưu crawler_data_jobs khi file nằm dưới một trong: '.implode(', ', self::LEVEL_VIDEO_ROOTS).'. folder_name = thư mục con trực tiếp của Lx Video đó.');
            }
            $this->newLine();

            $saveToDb = ! (bool) $this->option('no-db');

            $this->scan(
                $drive,
                $folderId,
                '',
                1,
                $maxDepth,
                $maxItems,
                ! (bool) $this->option('no-urls'),
                $saveToDb,
                $rootFolderName
            );

            $this->newLine();
            $this->info("SRT files: {$this->srtCount}");
            $this->info('Total size: '.$this->formatBytes($this->totalBytes).' ('.$this->totalBytes.' bytes)');
            if ($saveToDb) {
                $this->info("crawler_data_jobs saved/updated: {$this->savedToDb}  skipped (not under L1–L5 Video tree): {$this->skippedOutsideLevelTree}");
            }

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            if ($this->output->isVerbose()) {
                $this->line($e->getTraceAsString());
            }

            return self::FAILURE;
        }
    }

    private function scan(
        Drive $drive,
        string $folderId,
        string $pathPrefix,
        int $depth,
        int $maxDepth,
        int $maxItems,
        bool $printDriveUrls,
        bool $saveToDb,
        string $rootFolderName
    ): void {
        if ($maxDepth > 0 && $depth > $maxDepth) {
            return;
        }

        foreach ($this->listChildren($drive, $folderId) as $file) {
            if ($maxItems > 0 && $this->itemsListed >= $maxItems) {
                $this->warn('Reached --max-items, stopping.');

                return;
            }

            $name = $file->getName() ?? '';
            $fullPath = $pathPrefix === '' ? $name : $pathPrefix.'/'.$name;
            $mime = $file->getMimeType() ?? '';

            if ($mime === self::FOLDER_MIME) {
                $id = $file->getId();
                if ($id) {
                    $this->scan($drive, $id, $fullPath, $depth + 1, $maxDepth, $maxItems, $printDriveUrls, $saveToDb, $rootFolderName);
                }
                if ($maxItems > 0 && $this->itemsListed >= $maxItems) {
                    return;
                }

                continue;
            }

            if (! $this->isSrtFileName($name)) {
                continue;
            }

            $this->srtCount++;
            $size = $file->getSize();
            $bytes = $this->sizeToInt($size);
            $this->totalBytes += $bytes;

            $sizeStr = $size !== null && $size !== '' ? $this->formatBytes($bytes).' ('.$bytes.' B)' : '—';
            $indent = str_repeat('  ', $depth - 1);
            $this->line($indent.$fullPath.'  '.$sizeStr);

            $fileId = $file->getId();
            if ($printDriveUrls && $fileId) {
                $this->line($indent.'  file_url: '.GoogleDriveHelper::toFileViewUrl($fileId));
                $this->line($indent.'  direct_download_url (uc): '.GoogleDriveHelper::toHtmlVideoSrcUrl($fileId));
            }

            if ($saveToDb && $fileId) {
                $this->persistCrawlerJob($file, $fullPath, $rootFolderName);
            }

            $this->itemsListed++;

            if ($maxItems > 0 && $this->itemsListed >= $maxItems) {
                $this->warn('Reached --max-items, stopping.');

                return;
            }
        }
    }

    private function fetchFolderName(Drive $drive, string $folderId): string
    {
        try {
            $meta = $drive->files->get($folderId, [
                'fields' => 'name',
                'supportsAllDrives' => true,
            ]);

            return trim((string) ($meta->getName() ?? ''));
        } catch (\Throwable) {
            return '';
        }
    }

    /**
     * Gán level từ đường dẫn:
     * 1) Ưu tiên: …/{VIDEO hoặc config}/{Lx Video}/<folder_name>/… — đúng với cấu trúc folder cha chứa L1–L5.
     * 2) Fallback: segment "Lx Video" đầu tiên trong path (khi scan root nằm trong một Lx hoặc thiếu tiền tố VIDEO).
     *
     * @return array{level: string, folder_name: string}|null
     */
    private function parseLevelAndFolderName(string $fullPathIncludingRoot): ?array
    {
        $parts = explode('/', str_replace('\\', '/', $fullPathIncludingRoot));
        $parts = array_values(array_filter($parts, fn ($p) => $p !== ''));
        if ($parts === []) {
            return null;
        }

        $dirs = array_slice($parts, 0, -1);
        $parentLabel = (string) config('google.drive.level_parent_folder_name', 'VIDEO');

        foreach ($dirs as $i => $_) {
            if (! $this->segmentEqualsInsensitive($dirs[$i] ?? '', $parentLabel)) {
                continue;
            }
            $level = $this->levelFromLxVideoFolderName($dirs[$i + 1] ?? '');
            if ($level === null) {
                continue;
            }

            return [
                'level' => $level,
                'folder_name' => $dirs[$i + 2] ?? '',
            ];
        }

        foreach ($dirs as $i => $segment) {
            $level = $this->levelFromLxVideoFolderName($segment);
            if ($level === null) {
                continue;
            }

            return [
                'level' => $level,
                'folder_name' => $dirs[$i + 1] ?? '',
            ];
        }

        return null;
    }

    private function segmentEqualsInsensitive(string $segment, string $name): bool
    {
        return strcasecmp(trim($segment), trim($name)) === 0;
    }

    private function levelFromLxVideoFolderName(string $segment): ?string
    {
        $n = mb_strtolower(trim($segment), 'UTF-8');

        return match ($n) {
            'l1 video' => 'L1',
            'l2 video' => 'L2',
            'l3 video' => 'L3',
            'l4 video' => 'L4',
            'l5 video' => 'L5',
            default => null,
        };
    }

    private function persistCrawlerJob(DriveFile $file, string $relativePath, string $rootFolderName): void
    {
        $fileId = (string) $file->getId();
        $relativePath = str_replace('\\', '/', $relativePath);
        $fullPath = $rootFolderName !== ''
            ? $rootFolderName.'/'.$relativePath
            : $relativePath;

        $parsed = $this->parseLevelAndFolderName($fullPath);
        if ($parsed === null) {
            $this->skippedOutsideLevelTree++;

            return;
        }

        $fileUrl = GoogleDriveHelper::toFileViewUrl($fileId);
        $bytes = $this->sizeToInt($file->getSize());

        $request = [
            'drive_file_id' => $fileId,
            'drive_path' => $fullPath,
            'mime_type' => $file->getMimeType() ?: 'application/x-subrip',
            'size_bytes' => $bytes,
            'modified_time' => $file->getModifiedTime() ?: null,
            'source' => 'drive:scan-srt',
            'direct_download_url' => GoogleDriveHelper::toHtmlVideoSrcUrl($fileId),
        ];

        try {
            CrawlerDataJob::updateOrCreate(
                ['request->drive_file_id' => $fileId],
                [
                    'file_url' => $fileUrl,
                    'level' => $parsed['level'],
                    'folder_name' => $parsed['folder_name'],
                    'status' => 1,
                    'request' => $request,
                    'response' => null,
                ]
            );
            $this->savedToDb++;
        } catch (\Throwable $e) {
            $this->warn('DB save failed for '.$fileId.': '.$e->getMessage());
        }
    }

    private function isSrtFileName(string $name): bool
    {
        return str_ends_with(strtolower($name), '.srt');
    }

    private function sizeToInt(string|int|null $size): int
    {
        if ($size === null || $size === '') {
            return 0;
        }

        if (is_int($size)) {
            return $size;
        }

        return ctype_digit((string) $size) ? (int) $size : 0;
    }

    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB', 'PiB'];
        $v = (float) $bytes;
        $i = 0;
        while ($v >= 1024 && $i < count($units) - 1) {
            $v /= 1024;
            $i++;
        }

        return sprintf($i === 0 ? '%d %s' : '%.2f %s', $i === 0 ? $bytes : $v, $units[$i]);
    }

    /**
     * @return list<DriveFile>
     */
    private function listChildren(Drive $drive, string $folderId): array
    {
        $out = [];
        $pageToken = null;

        do {
            $params = [
                'q' => sprintf("'%s' in parents and trashed = false", $folderId),
                'pageSize' => 1000,
                'fields' => 'nextPageToken, files(id, name, mimeType, size, modifiedTime)',
                'supportsAllDrives' => true,
                'includeItemsFromAllDrives' => true,
            ];
            if ($pageToken !== null) {
                $params['pageToken'] = $pageToken;
            }

            $response = $drive->files->listFiles($params);
            foreach ($response->getFiles() ?? [] as $file) {
                $out[] = $file;
            }
            $pageToken = $response->getNextPageToken();
        } while ($pageToken !== null);

        usort($out, function (DriveFile $a, DriveFile $b): int {
            $an = strtolower((string) ($a->getName() ?? ''));
            $bn = strtolower((string) ($b->getName() ?? ''));

            return $an <=> $bn;
        });

        return $out;
    }
}
