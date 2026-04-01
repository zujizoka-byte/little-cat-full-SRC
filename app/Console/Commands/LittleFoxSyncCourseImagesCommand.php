<?php

namespace App\Console\Commands;

use App\Models\Course;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LittleFoxSyncCourseImagesCommand extends Command
{
    protected $signature = 'littlefox:sync-course-images
                            {--dry-run : Chỉ in khớp và URL, không tải ảnh / không ghi DB}
                            {--force : Ghi đè cả khi course đã có ảnh khác placeholder}';

    protected $description = 'Lấy danh sách series từ littlefox.com/en/readers, khớp theo courses.name, tải ảnh featured.jpg và cập nhật courses.image.';

    private const READERS_URL = 'https://www.littlefox.com/en/readers';

    public function handle(): int
    {
        $this->info('Đang tải: '.self::READERS_URL);

        $response = Http::timeout(90)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; rv:109.0) Gecko/20100101 Firefox/115.0',
                'Accept' => 'text/html,application/xhtml+xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'en-US,en;q=0.9',
            ])
            ->get(self::READERS_URL);

        if (! $response->successful()) {
            $this->error('HTTP '.$response->status());

            return self::FAILURE;
        }

        $html = $response->body();
        $seriesList = $this->extractReadersLevelList($html);

        if ($seriesList === null || $seriesList === []) {
            $this->error('Không đọc được mảng readers_level_list từ trang (có thể Little Fox đổi HTML).');

            return self::FAILURE;
        }

        $imgVersion = $this->extractImgVersion($html) ?? (string) time();

        $this->info('Đã parse '.count($seriesList).' series. IMG_VERSION: '.$imgVersion);

        $dryRun = (bool) $this->option('dry-run');
        $force = (bool) $this->option('force');

        if (! $dryRun && ! filled((string) config('filesystems.disks.vietnix.key'))) {
            $this->error('Chưa cấu hình VIETNIX_S3_ACCESS_KEY / VIETNIX_S3_SECRET_KEY (disk vietnix).');

            return self::FAILURE;
        }

        $baseKey = trim((string) config('vietnix.crawler_upload_base_key', 'Stories/littlefox'), '/');

        $updated = 0;
        $skipped = 0;
        $miss = 0;

        foreach (Course::query()->orderBy('name')->cursor() as $course) {
            if (! $force && $this->shouldSkipExistingImage((string) $course->image)) {
                $this->line("Bỏ qua (đã có ảnh): {$course->name}");
                $skipped++;

                continue;
            }

            $match = $this->findSeriesForCourseName((string) $course->name, $seriesList);

            if ($match === null) {
                $this->warn("Không khớp tên: {$course->name}");
                $miss++;

                continue;
            }

            $fsId = (string) ($match['fs_id'] ?? '');
            $lfTitle = (string) ($match['fs_name'] ?? $match['fs_v_name'] ?? '');
            $imageUrl = sprintf(
                'https://img.littlefox.com/static/contents/series/%s/featured.jpg?%s',
                $fsId,
                $imgVersion
            );

            $this->line("«{$course->name}» → «{$lfTitle}» ({$fsId})");

            $objectKey = $baseKey.'/courses/'.Str::slug($course->slug).'.jpg';

            if ($dryRun) {
                $this->line('  '.$imageUrl);
                $this->line('  → S3 key: '.$objectKey);
                $updated++;

                continue;
            }

            $imgResponse = Http::timeout(45)->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; EnglishTemplate/1.0)',
                'Accept' => 'image/jpeg,image/*;q=0.8,*/*;q=0.5',
            ])->get($imageUrl);

            if (! $imgResponse->successful()) {
                $this->warn("  Tải ảnh lỗi HTTP {$imgResponse->status()}");
                $miss++;

                continue;
            }

            $bytes = $imgResponse->body();
            if (strlen($bytes) < 400) {
                $this->warn('  Ảnh quá nhỏ hoặc rỗng, bỏ qua.');
                $miss++;

                continue;
            }

            Storage::disk('vietnix')->put($objectKey, $bytes, ['visibility' => 'public']);

            $course->update(['image' => $objectKey]);
            $this->info("  Đã lưu Vietnix S3: {$objectKey}");
            $updated++;
        }

        $this->newLine();
        $this->info("Kết quả: cập nhật {$updated}, bỏ qua {$skipped}, không khớp/lỗi {$miss}");

        return self::SUCCESS;
    }

    private function shouldSkipExistingImage(string $image): bool
    {
        $image = trim($image);
        if ($image === '') {
            return false;
        }

        return $image !== 'courses/placeholder.png';
    }

    /**
     * @param  list<array<string, mixed>>  $seriesList
     * @return array<string, mixed>|null
     */
    private function findSeriesForCourseName(string $courseName, array $seriesList): ?array
    {
        $normalized = $this->normalizeTitle($courseName);
        if ($normalized === '') {
            return null;
        }

        foreach ($seriesList as $series) {
            $fn = $this->normalizeTitle((string) ($series['fs_name'] ?? ''));
            $fv = $this->normalizeTitle((string) ($series['fs_v_name'] ?? ''));
            if ($normalized === $fn || $normalized === $fv) {
                return $series;
            }
        }

        $best = null;
        $bestScore = 0.0;
        foreach ($seriesList as $series) {
            $fn = $this->normalizeTitle((string) ($series['fs_name'] ?? ''));
            if ($fn === '' || strlen($normalized) < 4) {
                continue;
            }
            if (str_contains($fn, $normalized) || str_contains($normalized, $fn)) {
                $score = (float) min(strlen($fn), strlen($normalized));
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = $series;
                }
            }
        }
        if ($best !== null) {
            return $best;
        }

        foreach ($seriesList as $series) {
            $fn = (string) ($series['fs_name'] ?? '');
            if ($fn === '') {
                continue;
            }
            $pct = 0.0;
            similar_text($normalized, $this->normalizeTitle($fn), $pct);
            if ($pct >= 88.0) {
                return $series;
            }
        }

        return null;
    }

    private function normalizeTitle(string $s): string
    {
        $s = mb_strtolower(trim($s), 'UTF-8');
        $s = (string) preg_replace('/\s+/u', ' ', $s);
        $s = (string) preg_replace('/^the\s+/u', '', $s);

        return trim($s);
    }

    /**
     * @return list<array<string, mixed>>|null
     */
    private function extractReadersLevelList(string $html): ?array
    {
        $pos = strpos($html, '"readers_level_list"');
        if ($pos === false) {
            return null;
        }

        $start = strpos($html, '[', $pos);
        if ($start === false) {
            return null;
        }

        $depth = 0;
        $len = strlen($html);
        for ($i = $start; $i < $len; $i++) {
            $c = $html[$i];
            if ($c === '[') {
                $depth++;
            } elseif ($c === ']') {
                $depth--;
                if ($depth === 0) {
                    $json = substr($html, $start, $i - $start + 1);
                    $data = json_decode($json, true);

                    return is_array($data) ? $data : null;
                }
            }
        }

        return null;
    }

    private function extractImgVersion(string $html): ?string
    {
        if (preg_match('/var\s+IMG_VERSION\s*=\s*(\d+)/', $html, $m)) {
            return $m[1];
        }

        if (preg_match('/featured\.jpg\?(\d{10,})/', $html, $m)) {
            return $m[1];
        }

        return null;
    }
}
