<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MathReadingQuestionController extends Controller
{
    /** @var list<string> */
    private const LEVEL_KEYS = [
        'rd1', 'rd2', 'rd3', 'rd4', 'rd5', 'rd6', 'rd7', 'rd8', 'rd9',
    ];

    public function index(Request $request, Game $game): JsonResponse
    {
        $validated = $request->validate([
            'level_key' => 'required|string|in:'.implode(',', self::LEVEL_KEYS),
            'limit' => 'sometimes|integer|min:1|max:30',
        ]);

        $limit = (int) ($validated['limit'] ?? 20);
        $levelKey = $validated['level_key'];

        $quiz = Quiz::query()
            ->where('type', 'math_reading')
            ->where('is_active', true)
            ->first();

        if (! $quiz) {
            return response()->json([
                'questions' => [],
                'message' => 'Reading comprehension quiz not found.',
            ], 404);
        }

        $pool = Question::query()
            ->where('quiz_id', $quiz->id)
            ->where('question_type', 'multiple_choice')
            ->where('question_data->game_level_key', $levelKey)
            ->with(['options' => fn ($q) => $q->orderBy('order_index')])
            ->get();

        if ($pool->isEmpty()) {
            return response()->json([
                'questions' => [],
                'message' => 'No questions found for this level.',
            ], 404);
        }

        $selected = $this->pickQuestions($pool, $limit);

        return response()->json([
            'questions' => $selected->map(fn (Question $q) => [
                'id' => $q->id,
                'question_text' => $q->question_text,
                'instruction' => $q->instruction,
                'question_audio' => $q->question_audio,
                'options' => $q->options
                    ->sortBy('order_index')
                    ->unique('id')
                    ->values()
                    ->map(fn ($opt) => [
                        'id' => $opt->id,
                        'content' => $opt->content,
                    ])
                    ->values(),
                'correct_answer' => $q->correct_answer['value'] ?? null,
                'answer_type' => $q->question_data['answer_type'] ?? 'number',
            ])->values(),
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, Question>  $pool
     * @return \Illuminate\Support\Collection<int, Question>
     */
    private function pickQuestions($pool, int $limit)
    {
        if ($pool->count() >= $limit) {
            return $pool->shuffle()->take($limit)->values();
        }

        $expanded = collect();
        while ($expanded->count() < $limit) {
            $expanded = $expanded->merge($pool->shuffle());
        }

        return $expanded->take($limit)->values();
    }

    public function ensureAudio(Game $game, Question $question): JsonResponse
    {
        try {
            $service = app(\App\Services\Games\QuestionReadingAudioService::class);

            if (! $service->isReadingComprehensionQuestion($question)) {
                return response()->json([
                    'message' => 'Invalid question type.',
                ], 403);
            }

            $audioUrl = $service->ensureAudio($question);

            return response()->json([
                'question_audio' => $audioUrl,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'Could not generate question audio.',
            ], 500);
        }
    }
}
