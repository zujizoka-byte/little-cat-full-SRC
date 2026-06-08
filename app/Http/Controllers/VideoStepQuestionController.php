<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Question;
use App\Models\Video;
use App\Models\VideoStep;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoStepQuestionController extends Controller
{
    private const QUESTION_TYPE = 'image_selection';

    private const TIME_REGEX = '/^(\d{2}:)?\d{2}:\d{2}\.\d{3}$/';

    public function index(Video $video, VideoStep $step): JsonResponse
    {
        $this->assertStepBelongsToVideo($video, $step);

        $questions = $this->findQuestionsForStep($video, $step);

        return response()->json([
            'questions' => $questions->map(fn (Question $question) => $this->formatQuestion($question))->values(),
        ]);
    }

    public function update(Request $request, Video $video, VideoStep $step, Question $question): JsonResponse
    {
        $this->assertStepBelongsToVideo($video, $step);
        $this->assertQuestionLinkedToStep($video, $step, $question);

        abort_unless($question->question_type === self::QUESTION_TYPE, 404);

        $request->validate([
            'options' => 'required|array',
            'options.*.id' => 'required|string',
            'options.*.time_of_frame_quiz' => ['nullable', 'string', 'regex:'.self::TIME_REGEX],
        ]);

        $questionData = $question->question_data ?? [];
        $patches = collect($request->input('options', []))->keyBy('id');
        $options = $questionData['options'] ?? [];

        foreach ($options as $index => $option) {
            $optionId = (string) ($option['id'] ?? '');
            if ($optionId === '' || ! $patches->has($optionId)) {
                continue;
            }

            $patch = $patches->get($optionId);

            if (array_key_exists('time_of_frame_quiz', $patch)) {
                $options[$index]['time_of_frame_quiz'] = $patch['time_of_frame_quiz'];
            }
        }

        $questionData['options'] = $options;

        $question->update(['question_data' => $questionData]);

        return response()->json([
            'success' => true,
            'question' => $this->formatQuestion($question->fresh()),
        ]);
    }

    private function assertStepBelongsToVideo(Video $video, VideoStep $step): void
    {
        abort_unless((string) $step->video_id === (string) $video->id, 404);
    }

    private function assertQuestionLinkedToStep(Video $video, VideoStep $step, Question $question): void
    {
        $linked = $this->findQuestionsForStep($video, $step)
            ->contains(fn (Question $item) => (int) $item->id === (int) $question->id);

        abort_unless($linked, 404);
    }

    /**
     * @return \Illuminate\Support\Collection<int, Question>
     */
    private function findQuestionsForStep(Video $video, VideoStep $step)
    {
        $lesson = Lesson::query()
            ->where('video_id', $video->id)
            ->first();

        if (! $lesson || ! $lesson->quiz_id) {
            return collect();
        }

        $stepKey = 'step_'.$step->id;

        return Question::query()
            ->where('quiz_id', $lesson->quiz_id)
            ->where('question_type', self::QUESTION_TYPE)
            ->whereJsonContains('correct_answer->correct_ids', $stepKey)
            ->orderBy('order_index')
            ->get()
            ->filter(fn (Question $question) => $this->questionHasStepOption($question, $stepKey))
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    private function formatQuestion(Question $question): array
    {
        $questionData = $question->question_data ?? [];

        $questionData = $this->normalizeImageSelectionQuestionData($questionData);

        return [
            'id' => $question->id,
            'question_type' => $question->question_type,
            'question_text' => $question->question_text,
            'question_data' => $questionData,
            'correct_answer' => $question->correct_answer,
        ];
    }

    private function questionHasStepOption(Question $question, string $stepKey): bool
    {
        $options = $question->question_data['options'] ?? [];

        foreach ($options as $option) {
            if (! is_array($option)) {
                continue;
            }

            if ((string) ($option['id'] ?? '') === $stepKey) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $questionData
     * @return array<string, mixed>
     */
    private function normalizeImageSelectionQuestionData(array $questionData): array
    {
        $options = $questionData['options'] ?? [];

        foreach ($options as $index => $option) {
            if (! is_array($option)) {
                continue;
            }

            $frameTime = trim((string) ($option['time_of_frame_quiz'] ?? ''));
            if ($frameTime === '') {
                $frameTime = trim((string) ($option['start_time'] ?? ''));
            }

            $options[$index]['time_of_frame_quiz'] = $frameTime;
        }

        $questionData['options'] = $options;

        return $questionData;
    }
}
