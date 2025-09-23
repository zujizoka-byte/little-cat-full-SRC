<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuestionOption;
use App\Models\Category;

class ComparisonTestSeeder extends Seeder
{
    /**
     * Tạo question_options cho comparison với thứ tự random
     */
    private function createComparisonOptions($leftNumber, $rightNumber, $correctOperator)
    {
        $operators = ['>', '<', '='];
        $options = [];

        foreach ($operators as $operator) {
            $options[] = [
                'content' => $operator,
                'is_correct' => $operator === $correctOperator,
                'value' => $operator
            ];
        }

        // Shuffle để random thứ tự
        shuffle($options);

        // Thêm order_index
        foreach ($options as $index => &$option) {
            $option['order'] = $index + 1;
        }

        return $options;
    }

    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tìm quiz có ID = 9 hoặc tạo mới
        $quiz = Quiz::find(9);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'So Sánh Số - Lớp 1',
                'description' => 'Học cách so sánh các số với nhau, phù hợp cho học sinh lớp 1',
                'week_number' => 1,
                'topic' => 'So sánh số',
                'difficulty' => 1,
                'time_limit' => 600, // 10 phút
                'total_questions' => 100,
                'is_active' => true,
            ]);
        }

        // Xóa các câu hỏi comparison cũ của quiz này
        Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'comparison')
            ->delete();

        // Tạo 100 câu hỏi Comparison với các dạng khác nhau
        $questions = [];

        // Câu hỏi so sánh cơ bản (40 câu)
        for ($i = 1; $i <= 40; $i++) {
            $leftNumber = rand(1, 10);
            $rightNumber = rand(1, 10);

            // Đảm bảo có sự khác biệt để tạo câu hỏi có ý nghĩa
            if ($leftNumber === $rightNumber) {
                $rightNumber = $leftNumber + rand(1, 3);
            }

            $correctOperator = $this->getCorrectOperator($leftNumber, $rightNumber);

            $questions[] = [
                'text' => "So sánh {$leftNumber} và {$rightNumber}",
                'instruction' => 'Chọn dấu so sánh đúng',
                'correct_answer' => ['value' => $correctOperator],
                'points' => 1,
                'order_index' => $i,
                'question_options' => $this->createComparisonOptions($leftNumber, $rightNumber, $correctOperator)
            ];
        }

        // Câu hỏi so sánh với số bằng nhau (20 câu)
        for ($i = 41; $i <= 60; $i++) {
            $number = rand(1, 10);

            $questions[] = [
                'text' => "So sánh {$number} và {$number}",
                'instruction' => 'Chọn dấu so sánh đúng',
                'correct_answer' => ['value' => '='],
                'points' => 1,
                'order_index' => $i,
                'question_options' => $this->createComparisonOptions($number, $number, '=')
            ];
        }

        // Câu hỏi so sánh với số lớn hơn (20 câu)
        for ($i = 61; $i <= 80; $i++) {
            $leftNumber = rand(5, 10);
            $rightNumber = rand(1, $leftNumber - 1);

            $questions[] = [
                'text' => "So sánh {$leftNumber} và {$rightNumber}",
                'instruction' => 'Chọn dấu so sánh đúng',
                'correct_answer' => ['value' => '>'],
                'points' => 1,
                'order_index' => $i,
                'question_options' => $this->createComparisonOptions($leftNumber, $rightNumber, '>')
            ];
        }

        // Câu hỏi so sánh với số nhỏ hơn (20 câu)
        for ($i = 81; $i <= 100; $i++) {
            $leftNumber = rand(1, 5);
            $rightNumber = rand($leftNumber + 1, 10);

            $questions[] = [
                'text' => "So sánh {$leftNumber} và {$rightNumber}",
                'instruction' => 'Chọn dấu so sánh đúng',
                'correct_answer' => ['value' => '<'],
                'points' => 1,
                'order_index' => $i,
                'question_options' => $this->createComparisonOptions($leftNumber, $rightNumber, '<')
            ];
        }

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['text'],
                'instruction' => $questionData['instruction'],
                'question_type' => 'comparison',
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
                    'option_type' => 'text',
                    'content' => $optionData['content'],
                    'option_data' => ['value' => $optionData['value']],
                    'is_correct' => $optionData['is_correct'],
                    'order_index' => $optionData['order'],
                ]);
            }
        }

        // Cập nhật total_questions
        $quiz->update(['total_questions' => count($questions)]);

        $this->command->info("Created Comparison quiz with ID {$quiz->id} and " . count($questions) . " questions");
    }

    private function getCorrectOperator($leftNumber, $rightNumber)
    {
        if ($leftNumber > $rightNumber) {
            return '>';
        } elseif ($leftNumber < $rightNumber) {
            return '<';
        } else {
            return '=';
        }
    }
}
