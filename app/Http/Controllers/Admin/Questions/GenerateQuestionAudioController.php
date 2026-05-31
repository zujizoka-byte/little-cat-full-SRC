<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Services\Games\QuestionReadingAudioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GenerateQuestionAudioController extends Controller
{
    public function __invoke(Request $request, Question $question): JsonResponse
    {
        $validated = $request->validate([
            'question_text' => 'nullable|string|max:5000',
            'force_regenerate' => 'nullable|boolean',
        ]);

        try {
            $service = app(QuestionReadingAudioService::class);

            if (! $service->isReadingComprehensionQuestion($question)) {
                return response()->json([
                    'error' => 'Chỉ hỗ trợ câu hỏi Toán có lời văn.',
                ], 422);
            }

            $forceRegenerate = (bool) ($validated['force_regenerate'] ?? false);
            $alreadyHadAudio = filled($question->question_audio);

            $audioUrl = $service->ensureAudio(
                $question,
                $validated['question_text'] ?? null,
                forceRegenerate: $forceRegenerate
            );

            return response()->json([
                'success' => true,
                'question_audio' => $audioUrl,
                'generated' => ! $alreadyHadAudio || $forceRegenerate,
                'regenerated' => $forceRegenerate && $alreadyHadAudio,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'error' => 'Lỗi tạo audio: '.$e->getMessage(),
            ], 500);
        }
    }
}
