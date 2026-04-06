<?php

namespace App\Console\Commands;

use App\Models\Video;
use Illuminate\Console\Command;

class AssignVttFileToVideoFromLocalCommand extends Command
{
    private const DEFAULT_LOCAL_BASE_DIR = 'storage/stories';

    private const LEVELS = ['L1', 'L2', 'L3', 'L4', 'L5'];

    protected $signature = 'local:assign-vtt-to-videos
                            {--base-dir='.self::DEFAULT_LOCAL_BASE_DIR.' : Thư mục gốc chứa stories (relative từ project root hoặc absolute path)}
                            {--dry-run : Chỉ in kết quả match, không update DB}';

    protected $description = 'Quét file .vtt trong local folder (L1 đến L5), map tên file (bỏ .vtt) với videos.name và update videos.subtitle_vtt.';

    public function handle(): int
    {
        $baseDirInput = trim((string) $this->option('base-dir'));
        if ($baseDirInput === '') {
            $this->error('base-dir không hợp lệ.');

            return self::FAILURE;
        }

        $baseDir = $this->resolveBaseDir($baseDirInput);
        if (! is_dir($baseDir)) {
            $this->error('Không tìm thấy thư mục: '.$baseDir);

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');

        $this->line('Base dir: '.$baseDir);
        $this->line('Levels: '.implode(', ', self::LEVELS));
        $this->newLine();

        $vttFiles = [];

        foreach (self::LEVELS as $level) {
            $levelPath = $baseDir.'/'.$level;
            if (! is_dir($levelPath)) {
                $this->warn('Không thấy thư mục level, skip: '.$levelPath);
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($levelPath, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $fileInfo) {
                if (! $fileInfo->isFile()) {
                    continue;
                }

                $fullPath = str_replace('\\', '/', $fileInfo->getPathname());
                if (! str_ends_with(strtolower($fullPath), '.vtt')) {
                    continue;
                }

                $baseName = pathinfo($fullPath, PATHINFO_FILENAME);
                if ($baseName === '') {
                    $this->warn('Skip file không hợp lệ: '.$fullPath);
                    continue;
                }

                $vttFiles[] = [
                    'base_name' => $baseName,
                    'relative_path' => $this->toProjectRelativePath($fullPath),
                ];
            }
        }

        if ($vttFiles === []) {
            $this->warn('Không tìm thấy file .vtt nào trong L1 đến L5.');

            return self::SUCCESS;
        }

        usort($vttFiles, static function (array $a, array $b): int {
            return strnatcasecmp($a['relative_path'], $b['relative_path']);
        });

        $total = count($vttFiles);
        $updatedRows = 0;
        $matchedFiles = 0;
        $notFoundFiles = 0;

        foreach ($vttFiles as $file) {
            $baseName = $file['base_name'];
            $relativePath = $file['relative_path'];

            $q = Video::query()->where('name', $baseName);
            $count = (clone $q)->count();

            if ($count === 0) {
                $this->warn("Không match video.name cho file: {$baseName}.vtt");
                $notFoundFiles++;
                continue;
            }

            $matchedFiles++;

            if ($dryRun) {
                $this->line("[dry-run] {$baseName}.vtt -> videos.name='{$baseName}' ({$count} row) => subtitle_vtt='{$relativePath}'");
                continue;
            }

            $affected = $q->update([
                'subtitle_vtt' => $relativePath,
            ]);

            $updatedRows += $affected;
            $this->info("Updated {$affected} row: {$baseName}.vtt -> {$relativePath}");
        }

        $this->newLine();
        $this->info('Done. VTT files: '.$total);
        $this->info('Matched files: '.$matchedFiles.' | Not found: '.$notFoundFiles);
        if ($dryRun) {
            $this->info('Dry-run mode: chưa cập nhật DB.');
        } else {
            $this->info('Updated rows in videos: '.$updatedRows);
        }

        return self::SUCCESS;
    }

    private function resolveBaseDir(string $baseDirInput): string
    {
        $normalized = str_replace('\\', '/', $baseDirInput);

        if (str_starts_with($normalized, '/')) {
            return rtrim($normalized, '/');
        }

        return rtrim(base_path(trim($normalized, '/')), '/');
    }

    private function toProjectRelativePath(string $absolutePath): string
    {
        $projectRoot = rtrim(str_replace('\\', '/', base_path()), '/');
        $path = str_replace('\\', '/', $absolutePath);

        if (str_starts_with($path, $projectRoot.'/')) {
            return substr($path, strlen($projectRoot) + 1);
        }

        return $path;
    }
}