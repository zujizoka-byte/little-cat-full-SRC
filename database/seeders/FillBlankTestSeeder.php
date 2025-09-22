<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuestionOption;
use App\Models\Category;

class FillBlankTestSeeder extends Seeder
{
    /**
     * Generate 100 fill blank questions
     */
    private function generateFillBlankQuestions()
    {
        $questions = [];
        $questionIndex = 1;

        // 1. Input sau dấu bằng - Phép cộng (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $leftNumber = rand(1, 10);
            $rightNumber = rand(1, 10);
            $result = $leftNumber + $rightNumber;

            $questions[] = [
                'text' => $leftNumber . ' + ' . $rightNumber . ' = ___',
                'instruction' => 'Hãy điền đáp án đúng',
                'correct_answer' => ['value' => (string)$result],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($result, 'after_equals')
            ];
        }

        // 2. Input sau dấu bằng - Phép trừ (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $leftNumber = rand(5, 15);
            $rightNumber = rand(1, $leftNumber); // Đảm bảo rightNumber <= leftNumber
            $result = $leftNumber - $rightNumber;

            $questions[] = [
                'text' => $leftNumber . ' - ' . $rightNumber . ' = ___',
                'instruction' => 'Hãy điền đáp án đúng',
                'correct_answer' => ['value' => (string)$result],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($result, 'after_equals')
            ];
        }

        // 3. Input trước phép toán - Phép cộng (15 câu)
        for ($i = 0; $i < 15; $i++) {
            $leftNumber = rand(1, 10);
            $rightNumber = rand(1, 10);
            $result = $leftNumber + $rightNumber;

            $questions[] = [
                'text' => '___ + ' . $rightNumber . ' = ' . $result,
                'instruction' => 'Hãy điền đáp án đúng',
                'correct_answer' => ['value' => (string)$leftNumber],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($leftNumber, 'before_operator')
            ];
        }

        // 4. Input trước phép toán - Phép trừ (15 câu)
        for ($i = 0; $i < 15; $i++) {
            $rightNumber = rand(1, 10);
            $result = rand(0, 10); // Kết quả từ 0-10
            $leftNumber = $rightNumber + $result; // leftNumber = rightNumber + result

            $questions[] = [
                'text' => '___ - ' . $rightNumber . ' = ' . $result,
                'instruction' => 'Hãy điền đáp án đúng',
                'correct_answer' => ['value' => (string)$leftNumber],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($leftNumber, 'before_operator')
            ];
        }

        // 5. Input sau phép toán - Phép cộng (10 câu)
        for ($i = 0; $i < 10; $i++) {
            $leftNumber = rand(1, 10);
            $rightNumber = rand(1, 10);
            $result = $leftNumber + $rightNumber;

            $questions[] = [
                'text' => $leftNumber . ' + ___ = ' . $result,
                'instruction' => 'Hãy điền đáp án đúng',
                'correct_answer' => ['value' => (string)$rightNumber],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($rightNumber, 'after_operator')
            ];
        }

        // 6. Input sau phép toán - Phép trừ (10 câu)
        for ($i = 0; $i < 10; $i++) {
            $leftNumber = rand(5, 15);
            $result = rand(0, $leftNumber); // Kết quả từ 0 đến leftNumber
            $rightNumber = $leftNumber - $result; // rightNumber = leftNumber - result

            $questions[] = [
                'text' => $leftNumber . ' - ___ = ' . $result,
                'instruction' => 'Hãy điền đáp án đúng',
                'correct_answer' => ['value' => (string)$rightNumber],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($rightNumber, 'after_operator')
            ];
        }

        return $questions;
    }

    /**
     * Create fill blank options with input position
     */
    private function createFillBlankOptions($correctAnswer, $inputPosition)
    {
        return [
            [
                'content' => (string)$correctAnswer,
                'is_correct' => true,
                'value' => (string)$correctAnswer,
                'input_position' => $inputPosition
            ]
        ];
    }

    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tìm quiz có ID = 2 hoặc tạo mới
        $quiz = Quiz::find(2);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'Fill Blank Test Quiz',
                'week_number' => 2,
                'topic' => 'Mathematics',
                'difficulty' => 1,
                'time_limit' => 30,
                'total_questions' => 100,
                'is_active' => true,
            ]);
        }

        // Xóa các câu hỏi fill_blank cũ của quiz này
        Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'fill_blank')
            ->delete();

        // Tạo 100 câu hỏi Fill Blank
        $questions = $this->generateFillBlankQuestions();

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['text'],
                'instruction' => $questionData['instruction'],
                'question_type' => 'fill_blank',
                'question_data' => null, // Set to null
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'order_index' => $questionData['order_index'],
                'category_id' => $mathCategory->id,
                'grade_level' => 'grade_1',
            ]);

            // Tạo QuestionOption từ question_options
            foreach ($questionData['question_options'] as $optionData) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_type' => 'number',
                    'content' => $optionData['content'],
                    'option_data' => [
                        'value' => $optionData['value'],
                        'input_position' => $optionData['input_position']
                    ],
                    'is_correct' => $optionData['is_correct'],
                    'order_index' => 1,
                ]);
            }
        }

        $this->command->info('Created 100 Fill Blank questions successfully!');
    }
}
