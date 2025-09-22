<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuestionOption;
use App\Models\Category;

class SelectNumberTestSeeder extends Seeder
{
    /**
     * Tạo question_options với thứ tự random
     */
    private function createRandomizedOptions($numbers, $correctAnswers)
    {
        $options = [];
        $correctAnswersArray = is_array($correctAnswers) ? $correctAnswers : explode(',', $correctAnswers);

        foreach ($numbers as $number) {
            $options[] = [
                'content' => (string)$number,
                'is_correct' => in_array((string)$number, $correctAnswersArray),
                'value' => $number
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

    /**
     * Generate 130 select number questions in range 0-20
     */
    private function generateSelectNumberQuestions()
    {
        $questions = [];
        $questionIndex = 1;

        // 1. Số chẵn (20 câu)
        for ($i = 0; $i < 20; $i++) {
            $numbers = $this->generateRandomNumbers(5, 0, 20);
            $evenNumbers = array_filter($numbers, function($n) { return $n % 2 == 0; });

            // Đảm bảo có ít nhất 1 số chẵn
            if (empty($evenNumbers)) {
                $numbers[0] = $numbers[0] % 2 == 0 ? $numbers[0] : $numbers[0] + 1;
                $evenNumbers = array_filter($numbers, function($n) { return $n % 2 == 0; });
            }

            $questions[] = [
                'text' => 'Khoanh tất cả số chẵn trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số chẵn',
                'correct_answer' => ['value' => implode(',', $evenNumbers)],
                'points' => count($evenNumbers),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $evenNumbers)
            ];
        }

        // 2. Số lẻ (20 câu)
        for ($i = 0; $i < 20; $i++) {
            $numbers = $this->generateRandomNumbers(5, 0, 20);
            $oddNumbers = array_filter($numbers, function($n) { return $n % 2 == 1; });

            // Đảm bảo có ít nhất 1 số lẻ
            if (empty($oddNumbers)) {
                $numbers[0] = $numbers[0] % 2 == 1 ? $numbers[0] : $numbers[0] + 1;
                $oddNumbers = array_filter($numbers, function($n) { return $n % 2 == 1; });
            }

            $questions[] = [
                'text' => 'Khoanh tất cả số lẻ trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số lẻ',
                'correct_answer' => ['value' => implode(',', $oddNumbers)],
                'points' => count($oddNumbers),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $oddNumbers)
            ];
        }

        // 3. Số đứng trước số X (15 câu)
        for ($i = 0; $i < 15; $i++) {
            $numbers = $this->generateRandomNumbers(6, 1, 20);
            $targetNumber = rand(2, 19); // Số đích (không phải 0 hoặc 20)
            $beforeNumber = $targetNumber - 1;

            // Đảm bảo có số đứng trước trong dãy
            if (!in_array($beforeNumber, $numbers)) {
                $numbers[0] = $beforeNumber;
            }

            $questions[] = [
                'text' => 'Khoanh số đứng trước số ' . $targetNumber . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn số đứng trước số ' . $targetNumber,
                'correct_answer' => ['value' => (string)$beforeNumber],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, [(string)$beforeNumber])
            ];
        }

        // 4. Số đứng sau số X (15 câu)
        for ($i = 0; $i < 15; $i++) {
            $numbers = $this->generateRandomNumbers(6, 0, 19);
            $targetNumber = rand(0, 18); // Số đích (không phải 20)
            $afterNumber = $targetNumber + 1;

            // Đảm bảo có số đứng sau trong dãy
            if (!in_array($afterNumber, $numbers)) {
                $numbers[0] = $afterNumber;
            }

            $questions[] = [
                'text' => 'Khoanh số đứng sau số ' . $targetNumber . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn số đứng sau số ' . $targetNumber,
                'correct_answer' => ['value' => (string)$afterNumber],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, [(string)$afterNumber])
            ];
        }

        // 5. Số lớn hơn X (10 câu)
        for ($i = 0; $i < 10; $i++) {
            $numbers = $this->generateRandomNumbers(6, 0, 20);
            $threshold = rand(5, 15);
            $greaterThan = array_filter($numbers, function($n) use ($threshold) { return $n > $threshold; });

            if (empty($greaterThan)) {
                $numbers[0] = $threshold + 1;
                $greaterThan = [$threshold + 1];
            }

            $questions[] = [
                'text' => 'Khoanh tất cả số lớn hơn ' . $threshold . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số lớn hơn ' . $threshold,
                'correct_answer' => ['value' => implode(',', $greaterThan)],
                'points' => count($greaterThan),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $greaterThan)
            ];
        }

        // 6. Số nhỏ hơn X (10 câu)
        for ($i = 0; $i < 10; $i++) {
            $numbers = $this->generateRandomNumbers(6, 0, 20);
            $threshold = rand(5, 15);
            $lessThan = array_filter($numbers, function($n) use ($threshold) { return $n < $threshold; });

            if (empty($lessThan)) {
                $numbers[0] = $threshold - 1;
                $lessThan = [$threshold - 1];
            }

            $questions[] = [
                'text' => 'Khoanh tất cả số nhỏ hơn ' . $threshold . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số nhỏ hơn ' . $threshold,
                'correct_answer' => ['value' => implode(',', $lessThan)],
                'points' => count($lessThan),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $lessThan)
            ];
        }

        // 7. Số trong khoảng X-Y (10 câu)
        for ($i = 0; $i < 10; $i++) {
            $numbers = $this->generateRandomNumbers(6, 0, 20);
            $min = rand(3, 8);
            $max = rand($min + 2, 15);
            $inRange = array_filter($numbers, function($n) use ($min, $max) { return $n >= $min && $n <= $max; });

            if (empty($inRange)) {
                $numbers[0] = $min + 1;
                $inRange = [$min + 1];
            }

            $questions[] = [
                'text' => 'Chọn số nằm trong khoảng ' . $min . ' đến ' . $max . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số từ ' . $min . ' đến ' . $max,
                'correct_answer' => ['value' => implode(',', $inRange)],
                'points' => count($inRange),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $inRange)
            ];
        }

        // 8. Những số đứng trước số X (15 câu)
        for ($i = 0; $i < 15; $i++) {
            $targetNumber = rand(5, 15); // Số đích ở giữa để có nhiều số đứng trước
            $numbers = $this->generateRandomNumbers(8, 0, $targetNumber - 1); // Chỉ tạo số nhỏ hơn targetNumber

            // Đảm bảo có ít nhất 2 số đứng trước
            if (count($numbers) < 2) {
                $numbers = array_merge($numbers, [$targetNumber - 2, $targetNumber - 1]);
            }

            // Thêm một vài số lớn hơn targetNumber để làm nhiễu
            $distractors = $this->generateRandomNumbers(3, $targetNumber + 1, 20);
            $numbers = array_merge($numbers, $distractors);
            $numbers = array_unique($numbers);

            $beforeNumbers = array_filter($numbers, function($n) use ($targetNumber) {
                return $n < $targetNumber;
            });

            $questions[] = [
                'text' => 'Chọn những số đứng trước số ' . $targetNumber . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số đứng trước số ' . $targetNumber,
                'correct_answer' => ['value' => implode(',', $beforeNumbers)],
                'points' => count($beforeNumbers),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $beforeNumbers)
            ];
        }

        // 9. Những số đứng sau số X (15 câu)
        for ($i = 0; $i < 15; $i++) {
            $targetNumber = rand(3, 12); // Số đích ở đầu để có nhiều số đứng sau
            $numbers = $this->generateRandomNumbers(8, $targetNumber + 1, 20); // Chỉ tạo số lớn hơn targetNumber

            // Đảm bảo có ít nhất 2 số đứng sau
            if (count($numbers) < 2) {
                $numbers = array_merge($numbers, [$targetNumber + 1, $targetNumber + 2]);
            }

            // Thêm một vài số nhỏ hơn targetNumber để làm nhiễu
            $distractors = $this->generateRandomNumbers(3, 0, $targetNumber - 1);
            $numbers = array_merge($numbers, $distractors);
            $numbers = array_unique($numbers);

            $afterNumbers = array_filter($numbers, function($n) use ($targetNumber) {
                return $n > $targetNumber;
            });

            $questions[] = [
                'text' => 'Chọn những số đứng sau số ' . $targetNumber . ' trong dãy: ' . implode(', ', $numbers),
                'instruction' => 'Chọn tất cả số đứng sau số ' . $targetNumber,
                'correct_answer' => ['value' => implode(',', $afterNumbers)],
                'points' => count($afterNumbers),
                'order_index' => $questionIndex++,
                'question_options' => $this->createRandomizedOptions($numbers, $afterNumbers)
            ];
        }

        return $questions;
    }

    /**
     * Generate random numbers in range
     */
    private function generateRandomNumbers($count, $min, $max)
    {
        $numbers = [];
        for ($i = 0; $i < $count; $i++) {
            $numbers[] = rand($min, $max);
        }
        return array_unique($numbers); // Remove duplicates
    }

    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tìm quiz có ID = 8 hoặc tạo mới
        $quiz = Quiz::find(8);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'Chọn Số - Lớp 1',
                'description' => 'Học cách chọn số theo yêu cầu, phù hợp cho học sinh lớp 1',
                'week_number' => 1,
                'topic' => 'Số học cơ bản',
                'difficulty' => 1,
                'time_limit' => 600, // 10 phút
                'total_questions' => 130,
                'is_active' => true,
            ]);
        }

        // Xóa các câu hỏi select_number cũ của quiz này
        Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'select_number')
            ->delete();

        // Tạo 130 câu hỏi Select Number với các dạng khác nhau
        $questions = $this->generateSelectNumberQuestions();

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['text'],
                'instruction' => $questionData['instruction'],
                'question_type' => 'select_number',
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
                    'option_data' => ['value' => $optionData['value']],
                    'is_correct' => $optionData['is_correct'],
                    'order_index' => $optionData['order'],
                ]);
            }
        }

        $this->command->info('Created 130 Select Number questions successfully!');
    }
}
