<?php

namespace App\Console\Commands;

use App\Helpers\R2StorageHelper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SyncR2VideosCommand extends Command
{
    protected $signature = 'r2:sync-videos
                            {--prefix=The-Big-Green-Forest/ : R2 folder/prefix to scan}
                            {--bucket= : Override bucket (default from CloudflareR2.bucket)}
                            {--user-id= : Set videos.user_id (optional)}
                            {--max=0 : Max objects to process (0 = no limit)}
                            {--dry-run : Only show what would be inserted}';

    protected $description = 'Scan Cloudflare R2 folder and insert rows into videos table (file_path = object key).';

    public function handle(): int
    {
        $prefix = (string) $this->option('prefix');
        $bucket = $this->option('bucket') !== null ? (string) $this->option('bucket') : null;
        $max = (int) $this->option('max');
        $dryRun = (bool) $this->option('dry-run');

        $userIdOption = $this->option('user-id');
        $userId = $userIdOption !== null && $userIdOption !== '' ? (int) $userIdOption : null;

        if ($max < 0) {
            $max = 0;
        }

        $this->line("Prefix: {$prefix}");
        if ($bucket) {
            $this->line("Bucket override: {$bucket}");
        }
        if ($userId !== null) {
            $this->line("user_id: {$userId}");
        }
        if ($dryRun) {
            $this->warn('Dry run enabled: no DB inserts will be performed.');
        }

        $objects = R2StorageHelper::listFromFolder($prefix, $bucket, $max);

        if (count($objects) === 0) {
            $this->warn('No objects found.');
            return self::SUCCESS;
        }

        $inserted = 0;
        $skipped = 0;

        foreach ($objects as $obj) {
            $key = (string) ($obj['key'] ?? '');
            if ($key === '') {
                continue;
            }

            // Store relative path exactly as in R2 (object key).
            $filePath = $key;

            $exists = DB::table('videos')
                ->where('file_path', $filePath)
                ->exists();

            if ($exists) {
                $skipped++;
                continue;
            }

            $name = pathinfo($filePath, PATHINFO_FILENAME) ?: basename($filePath);

            if ($dryRun) {
                $this->line("[DRY] insert: {$filePath}");
                $inserted++;
                continue;
            }

            DB::table('videos')->insert([
                'id' => (string) Str::ulid(),
                'name' => $name,
                'file_path' => $filePath,
                'user_id' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => null,
            ]);

            $inserted++;
        }

        $this->info("Done. Inserted: {$inserted}. Skipped existing: {$skipped}.");
        return self::SUCCESS;
    }
}

