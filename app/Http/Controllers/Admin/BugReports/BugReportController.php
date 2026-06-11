<?php

namespace App\Http\Controllers\Admin\BugReports;

use App\Http\Controllers\Controller;
use App\Models\BugReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BugReportController extends Controller
{
    public function index(Request $request): Response
    {
        $query = BugReport::query()
            ->with([
                'user:id,name,email',
                'course:id,slug,name',
                'lesson:id,name',
            ])
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = (string) $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', '%'.$search.'%')
                    ->orWhere('screen_url', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('email', 'like', '%'.$search.'%')
                            ->orWhere('name', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('course', function ($cq) use ($search) {
                        $cq->where('name', 'like', '%'.$search.'%')
                            ->orWhere('slug', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('lesson', function ($lq) use ($search) {
                        $lq->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->get('status'));
        }

        $reports = $query
            ->paginate(20)
            ->withQueryString()
            ->through(fn (BugReport $report) => $this->formatReportSummary($report));

        return Inertia::render('Admin/BugReports/Index', [
            'reports' => $reports,
            'filters' => $request->only(['search', 'status']),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function show(BugReport $bugReport): Response
    {
        $bugReport->load([
            'user:id,name,email',
            'course:id,slug,name',
            'lesson:id,name',
        ]);

        return Inertia::render('Admin/BugReports/Show', [
            'report' => $this->formatReportDetail($bugReport),
            'statusOptions' => $this->statusOptions(),
        ]);
    }

    public function update(Request $request, BugReport $bugReport): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', array_keys($this->statusLabels()))],
        ]);

        $bugReport->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.bug-reports.show', $bugReport)
            ->with('success', 'Đã cập nhật trạng thái báo lỗi.');
    }

    /**
     * @return array<string, string>
     */
    private function statusLabels(): array
    {
        return [
            'open' => 'Mới',
            'in_progress' => 'Đang xử lý',
            'resolved' => 'Đã xử lý',
            'closed' => 'Đã đóng',
        ];
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private function statusOptions(): array
    {
        return collect($this->statusLabels())
            ->map(fn (string $label, string $value) => [
                'value' => $value,
                'label' => $label,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatReportSummary(BugReport $report): array
    {
        return [
            'id' => $report->id,
            'content_preview' => $this->contentPreview($report->content),
            'status' => $report->status,
            'status_label' => $this->statusLabels()[$report->status] ?? $report->status,
            'screen_url' => $report->screen_url,
            'lesson_url' => $report->lessonUrl(),
            'question_id' => $report->questionId(),
            'created_at' => $report->created_at?->toIso8601String(),
            'user' => $report->user ? [
                'id' => $report->user->id,
                'name' => $report->user->name,
                'email' => $report->user->email,
            ] : null,
            'course' => $report->course ? [
                'id' => $report->course->id,
                'slug' => $report->course->slug,
                'name' => $report->course->name,
            ] : null,
            'lesson' => $report->lesson ? [
                'id' => $report->lesson->id,
                'name' => $report->lesson->name,
            ] : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formatReportDetail(BugReport $report): array
    {
        return [
            ...$this->formatReportSummary($report),
            'content' => $report->content,
            'updated_at' => $report->updated_at?->toIso8601String(),
        ];
    }

    private function contentPreview(?string $content): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', strip_tags((string) $content)));

        if (mb_strlen($text) <= 120) {
            return $text;
        }

        return mb_substr($text, 0, 120).'…';
    }
}
