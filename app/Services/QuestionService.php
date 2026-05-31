<?php

namespace App\Services;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Helpers\FileHelper;

class QuestionService
{
    /**
     * Save or update a question with its options
     */
    public function save($request, Question $question = null)
    {
        // Get validated data from the request
        $validated = $request->validated();

        // Handle question_text based on content_type
        $questionText = $this->processQuestionText($validated['question_text'], $validated['content_type'], $question);

        // Prepare question data
        $questionData = [
            'question_text' => $questionText,
            'instruction' => $validated['instruction'],
            'question_audio' => $validated['question_audio'] ?? null,
            'subject_id' => $validated['subject_id'],
            'grade_level' => $validated['grade_level'],
            'question_type' => $validated['question_type'],
            'content_type' => $validated['content_type'],
            'level' => $validated['level'],
            'points' => $validated['points'],
            'quiz_id' => $validated['quiz_id'] ?? null,
            'question_data' => $validated['question_data'] ?? null,
            'correct_answer' => $validated['correct_answer']
        ];

        // Create or update the question using updateOrCreate
        $question = Question::updateOrCreate(
            ['id' => $question?->id],
            $questionData
        );

        // Handle question options
        $this->saveQuestionOptions($request, $question);

        return $question;
    }

    /**
     * Process question text based on content type
     */
    private function processQuestionText(string $questionText, string $contentType, Question $question = null)
    {
        if ($contentType === 'image') {
            if (FileHelper::isBase64Image($questionText)) {
                try {
                    $questionId = $question ? $question->id : null;
                    $questionText = FileHelper::saveBase64Image($questionText, $questionId, 'question');
                } catch (\Exception $e) {
                    report($e);
                    throw new \Exception('Lỗi khi lưu hình ảnh: ' . $e->getMessage());
                }
            }
        }

        return $questionText;
    }

    /**
     * Save question options
     */
    private function saveQuestionOptions($request, Question $question)
    {
        // Handle removed options first
        if ($request->has('removed_option_ids') && !empty($request->removed_option_ids)) {
            $question->options()
                ->whereIn('id', $request->removed_option_ids)
                ->delete();
        }

        if ($request->has('options') && is_array($request->options)) {
            foreach ($request->options as $index => $option) {
                $content = $option['content'] ?? $option['text'] ?? '';

                // Handle base64 image data
                if (($option['option_type'] ?? 'text') === 'image' && FileHelper::isBase64Image($content)) {
                    $content = FileHelper::saveBase64Image($content, $question->id, 'option', $index);
                }

                $optionData = [
                    'question_id' => $question->id,
                    'option_type' => $option['option_type'] ?? 'text',
                    'content' => $content,
                    'is_correct' => $option['is_correct'] ?? false,
                    'order_index' => $index
                ];

                QuestionOption::updateOrCreate(
                    ['id' => $option['id'] ?? null],
                    $optionData
                );
            }
        }
    }
}
