<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoStep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VideoStepController extends Controller
{
    /**
     * Bulk update video steps and regenerate VTT file.
     */
    public function bulkUpdate(Video $video, Request $request)
    {
        $request->validate([
            'steps' => 'required|array',
            'steps.*.id' => 'required|exists:video_steps,id',
            'steps.*.start_time' => ['required', 'string', 'regex:/^(\d{2}:)?\d{2}:\d{2}\.\d{3}$/'],
            'steps.*.end_time' => ['required', 'string', 'regex:/^(\d{2}:)?\d{2}:\d{2}\.\d{3}$/'],
            'steps.*.content' => 'nullable|string',
        ]);

        $stepsData = $request->input('steps');
        $incomingIds = collect($stepsData)->pluck('id')->filter()->toArray();
        $vttContent = '';
        $vttPath = (string) ($video->getRawOriginal('subtitle_vtt') ?? '');

        try {
            DB::beginTransaction();

            // 1. Delete steps not in the incoming list
            VideoStep::where('video_id', $video->id)
                ->whereNotIn('id', $incomingIds)
                ->delete();

            // 2. Update remaining steps and their order
            foreach ($stepsData as $index => $data) {
                VideoStep::where('id', $data['id'])
                    ->where('video_id', $video->id)
                    ->update([
                        'step' => $index + 1, // Maintain sequential steps
                        'start_time' => $data['start_time'],
                        'end_time' => $data['end_time'],
                        'content' => $data['content'] ?? '',
                    ]);
            }

            // 2. Regenerate VTT Content
            // We fetch all steps from DB sorted by 'step' to maintain the logical sequence
            $allSteps = VideoStep::where('video_id', $video->id)
                ->orderBy('step')
                ->get();

            $vttContent = "WEBVTT\n\n";

            foreach ($allSteps as $step) {
                $vttContent .= $this->formatVttTime($step->start_time) . " --> " . $this->formatVttTime($step->end_time) . "\n";
                $vttContent .= ($step->content ?: '') . "\n\n";
            }

            // 3. Write to file only after DB update is committed successfully
            if ($vttPath !== '') {
                $normalizedPath = ltrim($vttPath, '/');
                if (str_starts_with($normalizedPath, 'storage/')) {
                    $normalizedPath = ltrim(substr($normalizedPath, strlen('storage/')), '/');
                }

                $hasS3Config = config('filesystems.disks.vietnix.key') && config('filesystems.disks.vietnix.secret');
                $disk = app()->environment('local') ? 'public' : ($hasS3Config ? 'vietnix' : 'public');
                $written = Storage::disk($disk)->put($normalizedPath, $vttContent);
                if ($written === false) {
                    throw new \RuntimeException('Failed to write VTT file to disk: ' . $disk);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Steps updated and VTT file regenerated successfully.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update steps: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ensure timestamp keeps input style (MM:SS.mmm or HH:MM:SS.mmm)
     * and always has exactly 3 decimal places.
     */
    private function formatVttTime($time)
    {
        if (!$time) return '00:00:00.000';
        
        // If it's already in MM:SS.mmm or HH:MM:SS.mmm, ensure it has 3 decimal places
        if (!str_contains($time, '.')) {
            $time .= '.000';
        } else {
            $parts = explode('.', $time);
            $parts[1] = str_pad(substr($parts[1], 0, 3), 3, '0');
            $time = implode('.', $parts);
        }

        return $time;
    }
}
