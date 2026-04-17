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
     *
     * Payload order is the source of truth: `step` is renumbered 1..n from array order.
     * Items without `id` (or null) create new rows; ids not present in the payload are deleted.
     */
    public function bulkUpdate(Video $video, Request $request)
    {
        $request->validate([
            'steps' => 'present|array',
            'steps.*.id' => 'nullable|exists:video_steps,id',
            'steps.*.start_time' => ['required', 'string', 'regex:/^(\d{2}:)?\d{2}:\d{2}\.\d{3}$/'],
            'steps.*.end_time' => ['required', 'string', 'regex:/^(\d{2}:)?\d{2}:\d{2}\.\d{3}$/'],
            'steps.*.content' => 'nullable|string',
        ]);

        $stepsData = $request->input('steps');
        $vttPath = (string) ($video->getRawOriginal('subtitle_vtt') ?? '');

        $timeCheck = $this->analyzeStepTimeConflicts($stepsData);
        $blankCheck = $this->analyzeStepBlankContent($stepsData);
        if (! $timeCheck['ok'] || ! $blankCheck['ok']) {
            $invalid = array_values(array_unique(array_merge(
                $timeCheck['invalid_indices'],
                $blankCheck['invalid_indices']
            )));
            sort($invalid);

            $message = trim(implode(' ', array_filter([
                $timeCheck['message'],
                $blankCheck['message'],
            ])));

            return response()->json([
                'success' => false,
                'message' => $message,
                'invalid_step_indices' => $invalid,
            ], 422);
        }

        try {
            $allSteps = null;
            $vttContent = '';

            DB::beginTransaction();

            $incomingIds = collect($stepsData)
                ->pluck('id')
                ->filter(fn ($id) => $id !== null && $id !== '')
                ->values()
                ->all();

            if (empty($incomingIds)) {
                VideoStep::where('video_id', $video->id)->delete();
            } else {
                VideoStep::where('video_id', $video->id)
                    ->whereNotIn('id', $incomingIds)
                    ->delete();
            }

            foreach ($stepsData as $index => $data) {
                $payload = [
                    'step' => $index + 1,
                    'start_time' => $data['start_time'],
                    'end_time' => $data['end_time'],
                    'content' => $data['content'] ?? '',
                ];

                $id = $data['id'] ?? null;
                if ($id === '' || $id === null) {
                    VideoStep::create(array_merge($payload, [
                        'video_id' => $video->id,
                    ]));
                } else {
                    $updated = VideoStep::where('id', $id)
                        ->where('video_id', $video->id)
                        ->update($payload);

                    if ($updated === 0) {
                        throw new \RuntimeException('Invalid step id for this video.');
                    }
                }
            }

            $allSteps = VideoStep::where('video_id', $video->id)
                ->orderBy('step')
                ->get();

            $vttContent = "WEBVTT\n\n";

            foreach ($allSteps as $step) {
                $vttContent .= $this->formatVttTime($step->start_time) . ' --> ' . $this->formatVttTime($step->end_time) . "\n";
                $vttContent .= ($step->content ?: '') . "\n\n";
            }

            DB::commit();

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

            return response()->json([
                'success' => true,
                'message' => 'Steps updated and VTT file regenerated successfully.',
                'steps' => $allSteps->map(fn (VideoStep $s) => $s->only([
                    'id',
                    'video_id',
                    'step',
                    'start_time',
                    'end_time',
                    'content',
                ]))->values(),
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
     * @param  array<int, array<string, mixed>>  $stepsData
     * @return array{ok: bool, message: string, invalid_indices: array<int, int>}
     */
    private function analyzeStepTimeConflicts(array $stepsData): array
    {
        $n = count($stepsData);
        if ($n === 0) {
            return ['ok' => true, 'message' => '', 'invalid_indices' => []];
        }

        $normStarts = [];
        $normEnds = [];
        foreach ($stepsData as $i => $row) {
            $normStarts[$i] = $this->formatVttTime($row['start_time'] ?? '');
            $normEnds[$i] = $this->formatVttTime($row['end_time'] ?? '');
        }

        $invalid = [];
        $messages = [];

        $byStart = [];
        foreach ($normStarts as $i => $ns) {
            $byStart[$ns] = $byStart[$ns] ?? [];
            $byStart[$ns][] = $i;
        }
        foreach ($byStart as $indices) {
            if (count($indices) > 1) {
                $labels = array_map(fn (int $x) => (string) ($x + 1), $indices);
                $messages[] = 'Không được trùng start_time giữa các step: #'.implode(', #', $labels).'.';
                foreach ($indices as $idx) {
                    $invalid[$idx] = true;
                }
            }
        }

        $byEnd = [];
        foreach ($normEnds as $i => $ne) {
            $byEnd[$ne] = $byEnd[$ne] ?? [];
            $byEnd[$ne][] = $i;
        }
        foreach ($byEnd as $indices) {
            if (count($indices) > 1) {
                $labels = array_map(fn (int $x) => (string) ($x + 1), $indices);
                $messages[] = 'Không được trùng end_time giữa các step: #'.implode(', #', $labels).'.';
                foreach ($indices as $idx) {
                    $invalid[$idx] = true;
                }
            }
        }

        for ($i = 0; $i < $n - 1; $i++) {
            if ($normEnds[$i] === $normStarts[$i + 1]) {
                $messages[] = 'end_time của step #'.($i + 1).' không được trùng start_time của step #'.($i + 2).'.';
                $invalid[$i] = true;
                $invalid[$i + 1] = true;
            }
        }

        if (empty($messages)) {
            return ['ok' => true, 'message' => '', 'invalid_indices' => []];
        }

        $indices = array_keys($invalid);
        sort($indices);

        return [
            'ok' => false,
            'message' => implode(' ', $messages),
            'invalid_indices' => $indices,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $stepsData
     * @return array{ok: bool, message: string, invalid_indices: array<int, int>}
     */
    private function analyzeStepBlankContent(array $stepsData): array
    {
        $emptyIndices = [];
        foreach ($stepsData as $i => $row) {
            $content = trim((string) ($row['content'] ?? ''));
            if ($content === '') {
                $emptyIndices[] = $i;
            }
        }

        if ($emptyIndices === []) {
            return ['ok' => true, 'message' => '', 'invalid_indices' => []];
        }

        sort($emptyIndices);
        $labels = array_map(fn (int $x) => (string) ($x + 1), $emptyIndices);

        return [
            'ok' => false,
            'message' => 'Không được để trống nội dung (hoặc chỉ khoảng trắng) các step: #'.implode(', #', $labels).'.',
            'invalid_indices' => $emptyIndices,
        ];
    }

    /**
     * Ensure timestamp keeps input style (MM:SS.mmm or HH:MM:SS.mmm)
     * and always has exactly 3 decimal places.
     */
    private function formatVttTime($time)
    {
        if (! $time) {
            return '00:00:00.000';
        }

        // If it's already in MM:SS.mmm or HH:MM:SS.mmm, ensure it has 3 decimal places
        if (! str_contains($time, '.')) {
            $time .= '.000';
        } else {
            $parts = explode('.', $time);
            $parts[1] = str_pad(substr($parts[1], 0, 3), 3, '0');
            $time = implode('.', $parts);
        }

        return $time;
    }
}
