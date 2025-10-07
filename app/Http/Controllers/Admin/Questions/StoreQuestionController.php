<?php

namespace App\Http\Controllers\Admin\Questions;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class StoreQuestionController extends Controller
{
    /**
     * Store a newly created question in storage.
     */
    public function store(Request $request)
    {
        // Enhanced validation based on content type
        $validationRules = [
            'instruction' => 'nullable|string|max:1000',
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'required|string',
            'question_type' => 'required|string',
            'content_type' => 'required|string|in:text,image',
            'level' => 'required|string|in:easy,medium,hard',
            'points' => 'required|integer|min:1|max:100',
            'quiz_id' => 'nullable|exists:quizzes,id',
            'question_data' => 'nullable|array',
            'correct_answer' => 'nullable|array',
            'options' => 'nullable|array',
            'options.*.content' => 'required|string',
            'options.*.option_type' => 'required|string|in:text,image',
            'options.*.is_correct' => 'boolean'
        ];

        // Add question_text validation based on content_type
        if ($request->content_type === 'text') {
            $validationRules['question_text'] = 'required|string|max:2000';
        } else {
            $validationRules['question_text'] = 'required|string';
        }

        $validated = $request->validate($validationRules);

        // Custom validation for multiple choice questions
        if ($validated['question_type'] === 'multiple_choice' && $request->has('options')) {
            $hasCorrectAnswer = false;
            $allCorrect = true;
            $totalOptions = count($request->options);

            foreach ($request->options as $option) {
                if (isset($option['is_correct']) && $option['is_correct'] === true) {
                    $hasCorrectAnswer = true;
                } else {
                    $allCorrect = false;
                }
            }

            if (!$hasCorrectAnswer) {
                $validator = Validator::make($request->all(), []);
                $validator->errors()->add('options', 'Phải có ít nhất 1 câu trả lời đúng');
                throw new \Illuminate\Validation\ValidationException($validator);
            }

            if ($allCorrect && $totalOptions > 1) {
                $validator = Validator::make($request->all(), []);
                $validator->errors()->add('options', 'Không được chọn tất cả đáp án đều đúng. Phải có ít nhất 1 đáp án sai');
                throw new \Illuminate\Validation\ValidationException($validator);
            }
        }

        // Handle question_text based on content_type
        $questionText = $validated['question_text'];

        if ($validated['content_type'] === 'image') {
            if ($this->isBase64Image($questionText)) {
                Log::info('StoreQuestion - Processing base64 image for question');
                try {
                    // Create a temporary question to get an ID for image naming
                    $tempQuestion = Question::create([
                        'question_text' => 'temp', // Temporary text to satisfy database constraints
                        'instruction' => $validated['instruction'],
                        'subject_id' => $validated['subject_id'],
                        'grade_level' => $validated['grade_level'],
                        'question_type' => $validated['question_type'],
                        'content_type' => $validated['content_type'],
                        'level' => $validated['level'],
                        'points' => $validated['points'],
                        'quiz_id' => $validated['quiz_id'] ?? null,
                        'question_data' => $validated['question_data'] ?? null,
                        'correct_answer' => $validated['correct_answer']
                    ]);
                    $questionText = $this->saveBase64Image($questionText, $tempQuestion->id, 'question');
                    Log::info('StoreQuestion - Saved image path: ' . $questionText);

                    // Update the question with the actual image path
                    $tempQuestion->update(['question_text' => $questionText]);
                    $question = $tempQuestion;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withErrors(['question_text' => 'Lỗi khi lưu hình ảnh: ' . $e->getMessage()])
                        ->withInput();
                }
            } else {
                // For image content type but not base64, create question normally
                $question = Question::create([
                    'question_text' => $questionText,
                    'instruction' => $validated['instruction'],
                    'subject_id' => $validated['subject_id'],
                    'grade_level' => $validated['grade_level'],
                    'question_type' => $validated['question_type'],
                    'content_type' => $validated['content_type'],
                    'level' => $validated['level'],
                    'points' => $validated['points'],
                    'quiz_id' => $validated['quiz_id'] ?? null,
                    'question_data' => $validated['question_data'] ?? null,
                    'correct_answer' => $validated['correct_answer']
                ]);
            }
        } else {
            // Create the question (for non-image content type)
            $question = Question::create([
                'question_text' => $questionText,
                'instruction' => $validated['instruction'],
                'subject_id' => $validated['subject_id'],
                'grade_level' => $validated['grade_level'],
                'question_type' => $validated['question_type'],
                'content_type' => $validated['content_type'],
                'level' => $validated['level'],
                'points' => $validated['points'],
                'quiz_id' => $validated['quiz_id'] ?? null,
                'question_data' => $validated['question_data'] ?? null,
                'correct_answer' => $validated['correct_answer']
            ]);
        }

        // Handle question options if provided
        if ($request->has('options') && is_array($request->options)) {
            foreach ($request->options as $index => $option) {
                $content = $option['content'] ?? $option['text'] ?? '';

                // Handle base64 image data
                if (($option['option_type'] ?? 'text') === 'image' && $this->isBase64Image($content)) {
                    $content = $this->saveBase64Image($content, $question->id, $index);
                }

                $question->options()->create([
                    'option_type' => $option['option_type'] ?? 'text',
                    'content' => $content,
                    'is_correct' => $option['is_correct'] ?? false,
                    'order_index' => $index
                ]);
            }
        }

        return redirect()->route('admin.questions.index')
            ->with('success', 'Câu hỏi đã được tạo thành công.');
    }

    /**
     * Check if content is base64 image data
     */
    private function isBase64Image($content)
    {
        if (empty($content)) {
            return false;
        }

        // Check if it starts with data:image/
        return strpos($content, 'data:image/') === 0;
    }

    /**
     * Save base64 image to storage and return path
     */
    private function saveBase64Image($base64Data, $questionId, $type = 'option', $optionIndex = null)
    {
        // Validate base64 format
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
            throw new \Exception('Định dạng base64 không hợp lệ');
        }

        $imageType = $matches[1];
        $allowedTypes = ['jpeg', 'jpg', 'png', 'gif', 'webp', 'svg'];

        if (!in_array($imageType, $allowedTypes)) {
            throw new \Exception('Định dạng ảnh không được hỗ trợ: ' . $imageType);
        }

        // Extract image data
        $imageData = explode(',', $base64Data);
        if (count($imageData) !== 2) {
            throw new \Exception('Dữ liệu base64 không hợp lệ');
        }

        // Decode base64 data
        $imageContent = base64_decode($imageData[1]);
        if ($imageContent === false) {
            throw new \Exception('Không thể giải mã dữ liệu base64');
        }

        // Check file size (5MB max)
        $maxSize = 5 * 1024 * 1024; // 5MB
        if (strlen($imageContent) > $maxSize) {
            throw new \Exception('Kích thước file quá lớn (tối đa 5MB)');
        }

        // Generate unique filename based on type
        if ($type === 'question') {
            $filename = "question_{$questionId}_" . microtime(true) . ".{$imageType}";
            $path = "questions/{$filename}";
        } else {
            $filename = "question_{$questionId}_option_{$optionIndex}_" . microtime(true) . ".{$imageType}";
            $path = "question_options/{$filename}";
        }

        // Save to storage
        $saved = Storage::disk('public')->put($path, $imageContent);

        if (!$saved) {
            throw new \Exception('Không thể lưu file vào storage');
        }

        Log::info("Image saved successfully: {$path}");
        return $path;
    }
}

