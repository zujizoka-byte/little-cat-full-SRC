<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Category;

class SortNumbersTestSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tìm quiz có ID = 10 hoặc tạo mới
        $quiz = Quiz::find(10);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'Sắp Xếp Số - Lớp 1',
                'description' => 'Học cách sắp xếp các số theo thứ tự từ bé đến lớn hoặc từ lớn đến bé',
                'week_number' => 1,
                'topic' => 'Sắp xếp số',
                'difficulty' => 1,
                'time_limit' => 1200, // 20 phút cho 100 câu
                'total_questions' => 100,
                'is_active' => true,
            ]);
        }

        // Xóa các câu hỏi sort_numbers cũ của quiz này
        $oldQuestionIds = Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'sort_numbers')
            ->pluck('id');

        if ($oldQuestionIds->count() > 0) {
            // Xóa question_options trước
            QuestionOption::whereIn('question_id', $oldQuestionIds)->delete();
            // Sau đó xóa questions
            Question::whereIn('id', $oldQuestionIds)->delete();
        }

        // Tạo 100 câu hỏi Sort Numbers với phạm vi 1-20, không trùng lặp
        $questions = [];
        $usedSequences = []; // Lưu trữ các dãy số đã sử dụng

        $questionCount = 0;
        $maxAttempts = 1000; // Giới hạn số lần thử để tránh vòng lặp vô hạn
        $attempts = 0;

        while ($questionCount < 100 && $attempts < $maxAttempts) {
            $attempts++;

            // Random loại sắp xếp (50% asc, 50% desc)
            $sortOrder = rand(0, 1) ? 'asc' : 'desc';
            $numbers = $this->generateUniqueSequence($usedSequences, 5, 1, 20);

            if (!$numbers) continue; // Bỏ qua nếu không tạo được dãy unique

            $sortedNumbers = $numbers;
            if ($sortOrder === 'asc') {
                sort($sortedNumbers);
            } else {
                rsort($sortedNumbers);
            }

            // Tạo question text
            $questionText = "Sắp xếp các số " . implode(', ', $numbers) . " theo thứ tự " .
                          ($sortOrder === 'asc' ? 'từ bé đến lớn' : 'từ lớn đến bé');

            // Tạo instruction
            $instruction = $sortOrder === 'asc'
                ? 'Kéo thả các số để sắp xếp từ bé đến lớn'
                : 'Kéo thả các số để sắp xếp từ lớn đến bé';

            // Xác định level dựa trên độ phức tạp
            $level = 'easy';
            if (count($numbers) >= 6) {
                $level = 'medium';
            }
            if (count($numbers) >= 7) {
                $level = 'hard';
            }

            // Tạo question_options array từ numbers
            $questionOptions = $this->createQuestionOptionsFromNumbers($numbers);

            $questions[] = [
                'question_text' => $questionText,
                'instruction' => $instruction,
                'question_type' => 'sort_numbers',
                'question_data' => [
                    'numbers' => $numbers,
                    'sort_order' => $sortOrder,
                    'correct_order' => $sortedNumbers
                ],
                'correct_answer' => ['value' => $sortedNumbers],
                'points' => count($numbers),
                'order_index' => $questionCount + 1,
                'level' => $level,
                'question_options' => $questionOptions
            ];

            $questionCount++;
        }

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['question_text'],
                'instruction' => $questionData['instruction'],
                'question_type' => $questionData['question_type'],
                'question_data' => $questionData['question_data'],
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'order_index' => $questionData['order_index'],
                'level' => $questionData['level'],
                'category_id' => $mathCategory->id,
                'grade_level' => 'grade_1',
            ]);

            // Tạo QuestionOptions từ question_options array
            foreach ($questionData['question_options'] as $optionData) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_type' => $optionData['option_type'],
                    'content' => $optionData['content'],
                    'is_correct' => $optionData['is_correct'],
                    'order_index' => $optionData['order_index'],
                    'option_data' => $optionData['option_data'] ?? null,
                ]);
            }
        }

        // Cập nhật total_questions
        $quiz->update(['total_questions' => count($questions)]);

        // Validation cuối cùng: Kiểm tra tất cả questions
        $this->validateQuestionsConsistency($questions);

        $this->command->info("Created Sort Numbers quiz with ID {$quiz->id} and " . count($questions) . " questions");
    }

    private function generateUniqueSequence(&$usedSequences, $count, $min, $max)
    {
        $maxAttempts = 1000; // Giới hạn số lần thử để tránh vòng lặp vô hạn
        $attempts = 0;

        do {
            $numbers = $this->generateRandomNumbers($count, $min, $max);
            $sequenceKey = implode(',', $numbers);
            $attempts++;

            if ($attempts >= $maxAttempts) {
                // Nếu không thể tạo dãy unique sau nhiều lần thử, trả về null
                return null;
            }
        } while (in_array($sequenceKey, $usedSequences));

        // Lưu dãy số đã sử dụng
        $usedSequences[] = $sequenceKey;

        return $numbers;
    }

    private function generateRandomNumbers($count, $min, $max)
    {
        // Tạo dãy số từ min đến max
        $allNumbers = range($min, $max);

        // Đảm bảo không yêu cầu nhiều số hơn có sẵn
        if ($count > count($allNumbers)) {
            $count = count($allNumbers);
        }

        // Chọn ngẫu nhiên $count số từ dãy
        $randomKeys = array_rand($allNumbers, $count);

        // Nếu chỉ chọn 1 số, array_rand trả về int thay vì array
        if ($count == 1) {
            $randomKeys = [$randomKeys];
        }

        $numbers = [];
        foreach ($randomKeys as $key) {
            $numbers[] = $allNumbers[$key];
        }

        return $numbers;
    }

    private function createQuestionOptionsFromNumbers($numbers)
    {
        $questionOptions = [];
        foreach ($numbers as $index => $number) {
            $questionOptions[] = [
                'option_type' => 'text',
                'content' => (string)$number,
                'is_correct' => false, // Không có option nào là "correct" riêng lẻ
                'order_index' => $index + 1,
                'option_data' => [
                    'value' => $number,
                    'type' => 'number'
                ]
            ];
        }
        return $questionOptions;
    }

    private function validateQuestionsConsistency($questions)
    {
        $inconsistentQuestions = [];

        foreach ($questions as $index => $question) {
            $questionDataNumbers = $question['question_data']['numbers'] ?? [];
            $optionNumbers = array_map(function($option) {
                return (int)$option['content'];
            }, $question['question_options'] ?? []);

            // Sắp xếp để so sánh
            sort($questionDataNumbers);
            sort($optionNumbers);

            if ($questionDataNumbers !== $optionNumbers) {
                $inconsistentQuestions[] = $index + 1;
            }
        }

        if (!empty($inconsistentQuestions)) {
            $this->command->error("Found " . count($inconsistentQuestions) . " inconsistent questions: " . implode(', ', $inconsistentQuestions));
        } else {
            $this->command->info("All questions are consistent between question_data.numbers and question_options");
        }
    }

}
