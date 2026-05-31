<?php

namespace App\Http\Requests\Admin\Questions;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

class SaveQuestionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = [
            'instruction' => 'nullable|string|max:1000',
            'question_audio' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'required|string',
            'question_type' => 'required|string',
            'content_type' => 'required|string|in:text,image',
            'level' => 'required|string|in:easy,medium,hard',
            'points' => 'required|integer|min:1|max:100',
            'quiz_id' => 'required|exists:quizzes,id',
            'question_data' => 'nullable|array',
            'correct_answer' => 'nullable|array',
            'options' => 'nullable|array',
            'options.*.content' => 'required|string',
            'options.*.option_type' => 'required|string|in:text,image',
            'options.*.is_correct' => 'boolean',
            'removed_option_ids' => 'nullable|array',
        ];

        // Add question_text validation based on content_type
        if ($this->content_type === 'text') {
            $rules['question_text'] = 'required|string|max:2000';
        } else {
            $rules['question_text'] = 'required|string';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'subject_id.required' => 'Môn học là bắt buộc.',
            'subject_id.exists' => 'Môn học không tồn tại.',
            'grade_level.required' => 'Khối lớp là bắt buộc.',
            'question_type.required' => 'Loại câu hỏi là bắt buộc.',
            'content_type.required' => 'Loại nội dung là bắt buộc.',
            'content_type.in' => 'Loại nội dung không hợp lệ.',
            'level.required' => 'Độ khó là bắt buộc.',
            'level.in' => 'Độ khó không hợp lệ.',
            'points.required' => 'Điểm số là bắt buộc.',
            'points.integer' => 'Điểm số phải là số nguyên.',
            'points.min' => 'Điểm số tối thiểu là 1.',
            'points.max' => 'Điểm số tối đa là 100.',
            'quiz_id.required' => 'Bài thi là bắt buộc.',
            'quiz_id.exists' => 'Bài thi không tồn tại.',
            'question_text.required' => 'Nội dung câu hỏi là bắt buộc.',
            'question_text.max' => 'Nội dung câu hỏi không được vượt quá 2000 ký tự.',
            'options.*.content.required' => 'Nội dung đáp án là bắt buộc.',
            'options.*.option_type.required' => 'Loại đáp án là bắt buộc.',
            'options.*.option_type.in' => 'Loại đáp án không hợp lệ.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $this->validateMultipleChoiceOptions($validator);
        });
    }

    /**
     * Validate multiple choice question options
     */
    private function validateMultipleChoiceOptions($validator)
    {
        if ($this->question_type === 'multiple_choice' && $this->has('options')) {
            $totalOptions = count($this->options);

            // Validate minimum number of options
            if ($totalOptions < 2) {
                $validator->errors()->add('options', 'Câu hỏi trắc nghiệm phải có ít nhất 2 đáp án');
                return; // Return early if not enough options
            }

            $hasCorrectAnswer = false;
            $allCorrect = true;

            foreach ($this->options as $option) {
                if (isset($option['is_correct']) && $option['is_correct'] === true) {
                    $hasCorrectAnswer = true;
                } else {
                    $allCorrect = false;
                }
            }

            if (!$hasCorrectAnswer) {
                $validator->errors()->add('options', 'Phải có ít nhất 1 câu trả lời đúng');
            }

            if ($allCorrect && $totalOptions > 1) {
                $validator->errors()->add('options', 'Không được chọn tất cả đáp án đều đúng. Phải có ít nhất 1 đáp án sai');
            }
        }

        // Validate fill_blank question options
        if ($this->question_type === 'fill_blank' && $this->has('options')) {
            $totalOptions = count($this->options);

            if ($totalOptions < 1) {
                $validator->errors()->add('options', 'Câu hỏi điền chỗ trống phải có ít nhất 1 đáp án');
            }

            // Check if all options have content
            foreach ($this->options as $index => $option) {
                if (empty($option['content']) || trim($option['content']) === '') {
                    $validator->errors()->add('options', "Đáp án số " . ($index + 1) . " không được để trống");
                }
            }
        }
    }
}
