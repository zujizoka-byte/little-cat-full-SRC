<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\VoiceActingRecording;
use Illuminate\Http\Request;
use Inertia\Response;

class ProfileVoiceActingController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        $paginator = VoiceActingRecording::query()
            ->where('user_id', $user->id)
            ->with([
                'lesson' => function ($q) {
                    $q->withTrashed()->with(['course' => function ($cq) {
                        $cq->withTrashed();
                    }]);
                },
            ])
            ->latest()
            ->paginate(20);

        $mapped = $paginator->getCollection()->map(function (VoiceActingRecording $rec) {
            $lesson = $rec->lesson;
            $course = $lesson?->course;
            $notExpired = $rec->expires_at === null || $rec->expires_at->isFuture();
            $canDownload = $rec->status === 'done'
                && $notExpired
                && $rec->output_disk
                && $rec->output_key
                && $lesson
                && $course;
            $downloadRoute = $canDownload
                ? route('stories.voice-acting.recordings.download', [
                    'course' => $course->slug,
                    'lesson' => $lesson->id,
                    'recording' => $rec->id,
                ])
                : null;

            $tz = config('app.timezone');
            $expiresAt = $rec->expires_at;
            $downloadDeadlineAt = $expiresAt?->timezone($tz)->format('d/m/Y H:i');
            $isDownloadExpired = $expiresAt !== null && $expiresAt->isPast();

            return [
                'id' => (string) $rec->id,
                'status' => $rec->status,
                'status_label' => $this->statusLabel((string) $rec->status),
                'created_at' => $rec->created_at?->timezone($tz)->format('d/m/Y H:i'),
                'lesson_name' => $lesson?->name ?? '—',
                'story_name' => $course?->name ?? '—',
                'course_slug' => $course?->slug,
                'lesson_id' => $lesson ? (string) $lesson->id : null,
                'output_url' => $canDownload
                    ? (app()->environment('local')
                        ? ($rec->output_url ?: null)
                        : route('media.voice-acting-recording', ['output_key' => $rec->output_key])
                    )
                    : null,
                'can_download' => $canDownload,
                'download_route' => $downloadRoute,
                'error_message' => $rec->status === 'error'
                    ? mb_substr((string) ($rec->error_message ?? ''), 0, 240)
                    : null,
                'expires_at' => $expiresAt?->toIso8601String(),
                'download_deadline_at' => $downloadDeadlineAt,
                'is_download_expired' => $isDownloadExpired,
            ];
        });

        $paginator->setCollection($mapped);

        return inertia('Auth/ProfileVoiceActings', [
            'recordings' => $paginator,
        ]);
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'queued' => 'Chờ xử lý',
            'processing' => 'Đang xử lý',
            'done' => 'Hoàn thành',
            'error' => 'Lỗi',
            default => $status,
        };
    }
}
