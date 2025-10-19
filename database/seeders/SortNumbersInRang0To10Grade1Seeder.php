<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Subject;

class SortNumbersInRang0To10Grade1Seeder extends Seeder
{
    public function run(): void
    {
        // Lấy subject Toán
        $mathSubject = Subject::where('slug', 'toan')->first();
        if (!$mathSubject) {
            $this->command->error('Subject "Toán" not found. Please run SubjectSeeder first.');
            return;
        }

        // Tìm quiz có ID = 10 hoặc tạo mới
        $quiz = Quiz::find(10);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'Sắp Xếp Số - Lớp 1',
                'description' => 'Học cách sắp xếp các số theo thứ tự từ bé đến lớn hoặc từ lớn đến bé',
                'difficulty' => 1,
                'time_limit' => 300, // 5 phút cho 5 câu
                'total_questions' => 5,
                'is_active' => true,
            ]);
        }

        // Xóa TẤT CẢ các câu hỏi sort_numbers cũ của quiz này (không chỉ quiz_id = 10)
        $oldQuestionIds = Question::where('question_type', 'sort_numbers')
            ->pluck('id');

        if ($oldQuestionIds->count() > 0) {
            // Xóa question_options trước
            QuestionOption::whereIn('question_id', $oldQuestionIds)->delete();
            // Sau đó xóa questions
            Question::whereIn('id', $oldQuestionIds)->delete();
            $this->command->info("Deleted " . $oldQuestionIds->count() . " old sort_numbers questions");
        }

        // Tạo 150 câu hỏi Sort Numbers: 75 câu asc, 75 câu desc
        $questions = [];
        $usedQuestionKeys = []; // Lưu trữ các câu hỏi đã sử dụng (dãy số + thứ tự sắp xếp)

        $ascCount = 0;
        $descCount = 0;
        $maxAttempts = 1000; // Tăng giới hạn số lần thử
        $attempts = 0;

        while (($ascCount < 75 || $descCount < 75) && $attempts < $maxAttempts) {
            $attempts++;

            // Xác định loại sắp xếp cần tạo
            $sortOrder = '';
            if ($ascCount < 75 && $descCount < 75) {
                // Nếu cả hai loại đều chưa đủ, random
                $sortOrder = rand(0, 1) ? 'asc' : 'desc';
            } elseif ($ascCount < 75) {
                $sortOrder = 'asc';
            } else {
                $sortOrder = 'desc';
            }

            $numbers = $this->generateRandomNumbers(6, 0, 10);

            // Tạo key duy nhất cho câu hỏi (dãy số + thứ tự sắp xếp)
            $questionKey = $this->createQuestionKey($numbers, $sortOrder);

            // Kiểm tra xem câu hỏi đã tồn tại chưa
            if (in_array($questionKey, $usedQuestionKeys)) {
                continue; // Bỏ qua nếu câu hỏi đã tồn tại
            }

            $sortedNumbers = $numbers;
            if ($sortOrder === 'asc') {
                sort($sortedNumbers);
            } else {
                rsort($sortedNumbers);
            }

            // Tạo question text
            $questionText = "Sắp xếp các số sau theo thứ tự " .
                ($sortOrder === 'asc' ? 'từ bé đến lớn' : 'từ lớn đến bé');

            // Tạo instruction
            $instruction = 'Nhấn giữ để kéo thả và sắp xếp';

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
                'order_index' => count($questions) + 1,
                'level' => $level,
                'question_options' => $questionOptions
            ];

            // Lưu key của câu hỏi đã sử dụng
            $usedQuestionKeys[] = $questionKey;

            // Tăng counter tương ứng
            if ($sortOrder === 'asc') {
                $ascCount++;
            } else {
                $descCount++;
            }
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
                'subject_id' => $mathSubject->id,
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
        $this->validateNoDuplicateQuestions($questions);
        $this->validateQuestionDistribution($questions);

        $this->command->info("Created Sort Numbers quiz with ID {$quiz->id} and " . count($questions) . " questions");
        $this->command->info("Distribution: {$ascCount} ascending questions, {$descCount} descending questions");
    }

    private function createQuestionKey($numbers, $sortOrder)
    {
        // Sắp xếp dãy số để tạo key nhất quán
        $sortedNumbers = $numbers;
        sort($sortedNumbers);
        return implode(',', $sortedNumbers) . '|' . $sortOrder;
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

    private function validateNoDuplicateQuestions($questions)
    {
        $questionKeys = [];
        $duplicateQuestions = [];

        foreach ($questions as $index => $question) {
            $numbers = $question['question_data']['numbers'] ?? [];
            $sortOrder = $question['question_data']['sort_order'] ?? '';
            $questionKey = $this->createQuestionKey($numbers, $sortOrder);

            if (in_array($questionKey, $questionKeys)) {
                $duplicateQuestions[] = $index + 1;
            } else {
                $questionKeys[] = $questionKey;
            }
        }

        if (!empty($duplicateQuestions)) {
            $this->command->error("Found " . count($duplicateQuestions) . " duplicate questions: " . implode(', ', $duplicateQuestions));
        } else {
            $this->command->info("No duplicate questions found - all " . count($questions) . " questions are unique");
        }
    }

    private function validateQuestionDistribution($questions)
    {
        $ascCount = 0;
        $descCount = 0;

        foreach ($questions as $question) {
            $sortOrder = $question['question_data']['sort_order'] ?? '';
            if ($sortOrder === 'asc') {
                $ascCount++;
            } elseif ($sortOrder === 'desc') {
                $descCount++;
            }
        }

        $this->command->info("Question distribution validation:");
        $this->command->info("- Ascending (từ bé đến lớn): {$ascCount}/75");
        $this->command->info("- Descending (từ lớn đến bé): {$descCount}/75");

        if ($ascCount !== 75 || $descCount !== 75) {
            $this->command->error("Question distribution is incorrect! Expected 75 asc + 75 desc, got {$ascCount} asc + {$descCount} desc");
        } else {
            $this->command->info("Question distribution is correct: 75 ascending + 75 descending");
        }
    }

}
