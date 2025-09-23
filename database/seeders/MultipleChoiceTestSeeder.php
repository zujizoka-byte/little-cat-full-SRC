<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Category;

class MultipleChoiceTestSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tìm quiz có ID = 12 hoặc tạo mới
        $quiz = Quiz::find(12);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'Trắc Nghiệm Toán - Lớp 1',
                'description' => 'Luyện tập các dạng câu hỏi trắc nghiệm toán học cơ bản',
                'week_number' => 1,
                'topic' => 'Trắc nghiệm',
                'difficulty' => 1,
                'time_limit' => 600, // 10 phút
                'total_questions' => 50,
                'is_active' => true,
            ]);
        }

        // Xóa các câu hỏi multiple_choice cũ của quiz này
        $oldQuestionIds = Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'multiple_choice')
            ->pluck('id');

        if ($oldQuestionIds->count() > 0) {
            // Xóa question_options trước
            QuestionOption::whereIn('question_id', $oldQuestionIds)->delete();
            // Sau đó xóa questions
            Question::whereIn('id', $oldQuestionIds)->delete();
        }

        // Tạo 50 câu hỏi Multiple Choice với các dạng khác nhau
        $questions = [];

        // Câu hỏi đếm số (10 câu)
        $countingItems = ['quả táo', 'quả bóng', 'con mèo', 'cái bút', 'quả cam', 'con chó', 'cái kẹo', 'quả chuối', 'con gà', 'cái cốc'];
        for ($i = 1; $i <= 10; $i++) {
            $count = rand(1, 10);
            $item = $countingItems[$i - 1];
            $options = $this->generateCountOptions($count);

            $questions[] = [
                'question_text' => "Có bao nhiêu {$item} trong hình?",
                'question_data' => [
                    'type' => 'counting',
                    'correct_count' => $count,
                    'item' => $item,
                    'difficulty' => 'easy'
                ],
                'correct_answer' => ['value' => (string)$count],
                'options' => $options,
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi phép cộng (10 câu)
        for ($i = 11; $i <= 20; $i++) {
            $a = rand(1, 5);
            $b = rand(1, 5);
            $result = $a + $b;
            $options = $this->generateCalculationOptions($result);

            $questions[] = [
                'question_text' => "{$a} + {$b} = ?",
                'question_data' => [
                    'type' => 'addition',
                    'operand1' => $a,
                    'operand2' => $b,
                    'result' => $result,
                    'difficulty' => 'easy'
                ],
                'correct_answer' => ['value' => (string)$result],
                'options' => $options,
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi phép trừ (10 câu)
        for ($i = 21; $i <= 30; $i++) {
            $a = rand(6, 10);
            $b = rand(1, 5);
            $result = $a - $b;
            $options = $this->generateCalculationOptions($result);

            $questions[] = [
                'question_text' => "{$a} - {$b} = ?",
                'question_data' => [
                    'type' => 'subtraction',
                    'operand1' => $a,
                    'operand2' => $b,
                    'result' => $result,
                    'difficulty' => 'easy'
                ],
                'correct_answer' => ['value' => (string)$result],
                'options' => $options,
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi so sánh số (10 câu)
        for ($i = 31; $i <= 40; $i++) {
            $a = rand(1, 10);
            $b = rand(1, 10);
            $comparison = $this->generateComparison($a, $b);
            $options = $this->generateComparisonOptions($a, $b);

            $questions[] = [
                'question_text' => "Số {$a} so với số {$b} như thế nào?",
                'question_data' => [
                    'type' => 'comparison',
                    'number1' => $a,
                    'number2' => $b,
                    'correct_answer' => $comparison,
                    'difficulty' => 'easy'
                ],
                'correct_answer' => ['value' => $comparison],
                'options' => $options,
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi số lớn nhất/nhỏ nhất (5 câu)
        for ($i = 41; $i <= 45; $i++) {
            $numbers = $this->generateRandomNumbers(4, 1, 10);
            $isLargest = rand(0, 1);
            $target = $isLargest ? max($numbers) : min($numbers);
            $options = $this->generateMinMaxOptions($numbers, $target);

            $questions[] = [
                'question_text' => "Trong các số " . implode(', ', $numbers) . ", số " . ($isLargest ? 'lớn nhất' : 'nhỏ nhất') . " là:",
                'question_data' => [
                    'type' => 'min_max',
                    'numbers' => $numbers,
                    'target' => $target,
                    'is_largest' => $isLargest,
                    'difficulty' => 'easy'
                ],
                'correct_answer' => ['value' => (string)$target],
                'options' => $options,
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi vị trí trong dãy số (5 câu)
        for ($i = 46; $i <= 50; $i++) {
            $sequence = $this->generateSequence();
            $target = $sequence['target'];
            $position = $sequence['position'];
            $options = $this->generatePositionOptions($sequence['numbers'], $target);

            $questions[] = [
                'question_text' => "Trong dãy số {$sequence['display']}, số đứng sau số {$target} là số:",
                'question_data' => [
                    'type' => 'sequence_position',
                    'sequence' => $sequence['numbers'],
                    'target_number' => $target,
                    'correct_position' => $position,
                    'difficulty' => 'easy'
                ],
                'correct_answer' => ['value' => (string)$sequence['next_number']],
                'options' => $options,
                'points' => 1,
                'order_index' => $i,
            ];
        }

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['question_text'],
                'question_type' => 'multiple_choice',
                'question_data' => $questionData['question_data'],
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'order_index' => $questionData['order_index'],
                'category_id' => $mathCategory->id,
                'grade_level' => 'grade_1',
            ]);

            // Tạo question options
            $this->createQuestionOptions($question, $questionData['options']);
        }

        // Cập nhật total_questions
        $quiz->update(['total_questions' => count($questions)]);

        $this->command->info("Created Multiple Choice quiz with ID {$quiz->id} and " . count($questions) . " questions");
        $this->command->info("Category ID: {$mathCategory->id}, Grade Level: grade_1");
    }

    private function generateCountOptions($correctCount)
    {
        $options = [(string)$correctCount];
        $usedNumbers = [$correctCount];

        // Tạo 3 lựa chọn sai
        while (count($options) < 4) {
            $wrong = $correctCount + rand(-2, 2);
            if ($wrong > 0 && $wrong <= 10 && !in_array($wrong, $usedNumbers)) {
                $options[] = (string)$wrong;
                $usedNumbers[] = $wrong;
            }
        }

        shuffle($options);
        return $options;
    }

    private function generateCalculationOptions($correctResult)
    {
        $options = [(string)$correctResult];
        $usedNumbers = [$correctResult];

        // Tạo 3 lựa chọn sai
        while (count($options) < 4) {
            $wrong = $correctResult + rand(-3, 3);
            if ($wrong > 0 && $wrong <= 20 && !in_array($wrong, $usedNumbers)) {
                $options[] = (string)$wrong;
                $usedNumbers[] = $wrong;
            }
        }

        shuffle($options);
        return $options;
    }

    private function generateComparison($a, $b)
    {
        if ($a > $b) return 'lớn hơn';
        if ($a < $b) return 'nhỏ hơn';
        return 'bằng';
    }

    private function generateComparisonOptions($a, $b)
    {
        $correct = $this->generateComparison($a, $b);
        $options = [$correct];

        $allOptions = ['lớn hơn', 'nhỏ hơn', 'bằng'];
        $wrongOptions = array_filter($allOptions, function($option) use ($correct) {
            return $option !== $correct;
        });

        $options = array_merge($options, array_slice($wrongOptions, 0, 3));
        shuffle($options);

        return $options;
    }

    private function generateSequence()
    {
        $start = rand(1, 5);
        $length = 5;
        $numbers = range($start, $start + $length - 1);
        $target = $numbers[rand(0, $length - 2)]; // Không chọn số cuối
        $targetIndex = array_search($target, $numbers);
        $nextNumber = $numbers[$targetIndex + 1];

        return [
            'numbers' => $numbers,
            'display' => implode(', ', $numbers),
            'target' => $target,
            'next_number' => $nextNumber,
            'position' => $targetIndex + 1
        ];
    }

    private function generatePositionOptions($sequence, $target)
    {
        $targetIndex = array_search($target, $sequence);
        $correctNext = $sequence[$targetIndex + 1];

        $options = [(string)$correctNext];
        $usedNumbers = [$correctNext];

        // Tạo 3 lựa chọn sai từ dãy số
        foreach ($sequence as $num) {
            if ($num !== $correctNext && !in_array($num, $usedNumbers) && count($options) < 4) {
                $options[] = (string)$num;
                $usedNumbers[] = $num;
            }
        }

        shuffle($options);
        return $options;
    }

    private function generateRandomNumbers($count, $min, $max)
    {
        $numbers = [];
        $usedNumbers = [];

        while (count($numbers) < $count) {
            $num = rand($min, $max);
            if (!in_array($num, $usedNumbers)) {
                $numbers[] = $num;
                $usedNumbers[] = $num;
            }
        }

        return $numbers;
    }

    private function generateMinMaxOptions($numbers, $target)
    {
        $options = [(string)$target];
        $usedNumbers = [$target];

        // Tạo 3 lựa chọn sai từ các số khác
        foreach ($numbers as $num) {
            if ($num !== $target && !in_array($num, $usedNumbers) && count($options) < 4) {
                $options[] = (string)$num;
                $usedNumbers[] = $num;
            }
        }

        shuffle($options);
        return $options;
    }

    private function createQuestionOptions($question, $options)
    {
        foreach ($options as $index => $option) {
            $correctAnswer = is_array($question->correct_answer) ? $question->correct_answer['value'] : $question->correct_answer;
            $isCorrect = $option === $correctAnswer;

            QuestionOption::create([
                'question_id' => $question->id,
                'content' => $option,
                'is_correct' => $isCorrect,
                'order_index' => $index + 1,
                'option_data' => [
                    'type' => 'text',
                    'value' => $option
                ]
            ]);
        }
    }
}
