<?php

namespace App\Console\Commands;

use App\Models\Video;
use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;

class AssignVoiceActingFileToVideoCommand extends Command
{
	protected $signature = 'video:assign-voice-acting
							{--prefix= : S3 prefix folder (mac dinh: vietnix.remove_logo_s3_folder)}
							{--disk=vietnix : Disk filesystem S3}
							{--dry-run : Chi in ket qua, khong update DB}';

	protected $description = 'Scan S3 *_no_vocals.mp4 va update videos.voice_acting_file theo video name';

	public function handle(): int
	{
		$diskName = (string) $this->option('disk');
		$prefixOption = $this->option('prefix');
		$dryRun = (bool) $this->option('dry-run');

		$prefix = is_string($prefixOption) && trim($prefixOption) !== ''
			? trim($prefixOption)
			: (string) config('vietnix.remove_logo_s3_folder', '');

		if ($prefix === '') {
			$this->error('Khong co prefix. Hay truyen --prefix hoac set vietnix.remove_logo_s3_folder.');

			return self::FAILURE;
		}

		$disk = Storage::disk($diskName);
		if (! $disk instanceof Filesystem) {
			$this->error("Khong the khoi tao disk: {$diskName}");

			return self::FAILURE;
		}

		$prefix = $this->normalizePath($prefix);

		$this->line("Scan S3 prefix: {$prefix}");
		$this->line("Disk: {$diskName}");
		$this->line($dryRun ? 'Mode: DRY RUN' : 'Mode: UPDATE DB');

		$allFiles = $disk->allFiles($prefix);
		$voiceFiles = array_values(array_filter($allFiles, static function (string $path): bool {
			return str_ends_with(strtolower($path), '_no_vocals.mp4');
		}));

		if (count($voiceFiles) === 0) {
			$this->warn('Khong tim thay file *_no_vocals.mp4 nao.');

			return self::SUCCESS;
		}

		$updated = 0;
		$notFound = 0;
		$skipped = 0;

		foreach ($voiceFiles as $voicePathRaw) {
			$voicePath = $this->normalizePath($voicePathRaw);

			$originalFileName = $this->buildOriginalFileNameFromNoVocals($voicePath);
			if ($originalFileName === null) {
				$this->warn("Skip file khong hop le: {$voicePath}");
				$skipped++;
				continue;
			}

			$videoName = pathinfo($originalFileName, PATHINFO_FILENAME);

			// Yeu cau: tim trong table video theo column name.
			$video = Video::query()
				->where('name', $videoName)
				->first();

			if (! $video) {
				$this->warn("Khong tim thay video theo name: {$videoName}");
				$notFound++;
				continue;
			}

			if ($dryRun) {
				$this->info("[DRY-RUN] match: {$video->name} -> {$voicePath}");
				continue;
			}

			$video->voice_acting_file = $voicePath;
			$video->save();

			$this->info("Updated video: {$video->name}");
			$this->line("voice_acting_file = {$voicePath}");

			$updated++;
		}

		$this->newLine();
		$this->line('Done');
		$this->line("Updated: {$updated}");
		$this->line("Not found: {$notFound}");
		$this->line("Skipped: {$skipped}");

		return self::SUCCESS;
	}

	private function normalizePath(string $path): string
	{
		return ltrim(str_replace('\\\\', '/', trim($path)), '/');
	}

	private function buildOriginalFileNameFromNoVocals(string $voicePath): ?string
	{
		$fileName = basename($voicePath);
		if (! str_ends_with(strtolower($fileName), '_no_vocals.mp4')) {
			return null;
		}

		return substr($fileName, 0, -strlen('_no_vocals.mp4')).'.mp4';
	}
}