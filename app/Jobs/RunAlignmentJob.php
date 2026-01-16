<?php

namespace App\Jobs;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class RunAlignmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(private readonly Document $document)
    {
    }

    public function handle(): void
    {
        $document = $this->document->fresh();
        if (!$document) {
            return;
        }

        $pythonScript = base_path('python/alignment.py');
        $textTempPath = storage_path("app/temp/document_{$document->id}.txt");
        $outputPath = storage_path("app/temp/document_{$document->id}_alignment.json");
        $audioFullPath = storage_path('app/' . $document->audio_path);

        // Ensure temp directory exists
        File::ensureDirectoryExists(dirname($textTempPath));

        // Write text to temp file
        File::put($textTempPath, $document->text ?? '');

        // Find python3 executable
        $pythonCommand = $this->findPythonCommand();

        $process = new Process([
            $pythonCommand,
            $pythonScript,
            $textTempPath,
            $audioFullPath,
            $outputPath,
        ]);

        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::error('Alignment job failed', [
                'document_id' => $document->id,
                'error' => $process->getErrorOutput(),
                'output' => $process->getOutput(),
            ]);
            throw new ProcessFailedException($process);
        }

        $alignmentJson = File::exists($outputPath) ? File::get($outputPath) : null;

        $document->update([
            'alignment_json' => $alignmentJson,
        ]);

        // Clean up temp files
        File::delete([$textTempPath, $outputPath]);
    }

    /**
     * Find python3 executable path
     */
    private function findPythonCommand(): string
    {
        $possiblePaths = [
            '/usr/bin/python3',
            '/usr/local/bin/python3',
            'python3',
            'python',
        ];

        foreach ($possiblePaths as $path) {
            if ($path === 'python3' || $path === 'python') {
                // Try to execute directly (will use PATH)
                $process = new Process(['which', $path]);
                $process->run();
                if ($process->isSuccessful()) {
                    return trim($process->getOutput());
                }
            } elseif (is_executable($path)) {
                return $path;
            }
        }

        // Default fallback
        return 'python3';
    }
}

