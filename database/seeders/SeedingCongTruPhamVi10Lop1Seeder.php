<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuestionOption;
use App\Models\Subject;

class SeedingCongTruPhamVi10Lop1Seeder extends Seeder
{
    /**
     * Generate 150 fill blank questions
     */
    private function generateFillBlankQuestions()
    {
        $questions = [];
        $questionIndex = 1;
        $usedQuestions = []; // Track used questions to prevent duplicates

        // 1. Input sau dấu bằng - Phép cộng (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $attempts = 0;
            do {
                $leftNumber = rand(1, 9);
                $rightNumber = rand(1, 9);
                $result = $leftNumber + $rightNumber;
                $questionText = $leftNumber . ' + ' . $rightNumber . ' = ___';
                $attempts++;
            } while ((in_array($questionText, $usedQuestions) || $result > 10) && $attempts < 100);

            if ($attempts >= 100) {
                $this->command->warn("Could not generate unique question for addition after equals. Skipping...");
                continue;
            }

            $usedQuestions[] = $questionText;
            $questions[] = [
                'text' => $questionText,
                'instruction' => 'Hãy điền đáp án đúng vào chỗ trống bên dưới',
                'correct_answer' => [[]],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($result, 'after_equals')
            ];
        }

        // 2. Input sau dấu bằng - Phép trừ (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $attempts = 0;
            do {
                $leftNumber = rand(1, 10);
                $rightNumber = rand(1, $leftNumber); // Đảm bảo rightNumber <= leftNumber
                $result = $leftNumber - $rightNumber;
                $questionText = $leftNumber . ' - ' . $rightNumber . ' = ___';
                $attempts++;
            } while ((in_array($questionText, $usedQuestions) || $result > 10) && $attempts < 100);

            if ($attempts >= 100) {
                $this->command->warn("Could not generate unique question for subtraction after equals. Skipping...");
                continue;
            }

            $usedQuestions[] = $questionText;
            $questions[] = [
                'text' => $questionText,
                'instruction' => 'Hãy điền đáp án đúng vào chỗ trống bên dưới',
                'correct_answer' => [[]],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($result, 'after_equals')
            ];
        }

        // 3. Input trước phép toán - Phép cộng (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $attempts = 0;
            do {
                $leftNumber = rand(1, 9);
                $rightNumber = rand(1, 9);
                $result = $leftNumber + $rightNumber;
                $questionText = '___ + ' . $rightNumber . ' = ' . $result;
                $attempts++;
            } while ((in_array($questionText, $usedQuestions) || $result > 10) && $attempts < 100);

            if ($attempts >= 100) {
                $this->command->warn("Could not generate unique question for addition before operator. Skipping...");
                continue;
            }

            $usedQuestions[] = $questionText;
            $questions[] = [
                'text' => $questionText,
                'instruction' => 'Hãy điền đáp án đúng vào chỗ trống bên dưới',
                'correct_answer' => [[]],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($leftNumber, 'before_operator')
            ];
        }

        // 4. Input trước phép toán - Phép trừ (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $attempts = 0;
            do {
                $rightNumber = rand(1, 9);
                $result = rand(0, 9); // Kết quả từ 0-9
                $leftNumber = $rightNumber + $result; // leftNumber = rightNumber + result
                $questionText = '___ - ' . $rightNumber . ' = ' . $result;
                $attempts++;
            } while ((in_array($questionText, $usedQuestions) || $leftNumber > 10) && $attempts < 100);

            if ($attempts >= 100) {
                $this->command->warn("Could not generate unique question for subtraction before operator. Skipping...");
                continue;
            }

            $usedQuestions[] = $questionText;
            $questions[] = [
                'text' => $questionText,
                'instruction' => 'Hãy điền đáp án đúng vào chỗ trống bên dưới',
                'correct_answer' => [[]],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($leftNumber, 'before_operator')
            ];
        }

        // 5. Input sau phép toán - Phép cộng (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $attempts = 0;
            do {
                $leftNumber = rand(1, 9);
                $rightNumber = rand(1, 9);
                $result = $leftNumber + $rightNumber;
                $questionText = $leftNumber . ' + ___ = ' . $result;
                $attempts++;
            } while ((in_array($questionText, $usedQuestions) || $result > 10) && $attempts < 100);

            if ($attempts >= 100) {
                $this->command->warn("Could not generate unique question for addition after operator. Skipping...");
                continue;
            }

            $usedQuestions[] = $questionText;
            $questions[] = [
                'text' => $questionText,
                'instruction' => 'Hãy điền đáp án đúng vào chỗ trống bên dưới',
                'correct_answer' => [[]],
                'points' => 1,
                'order_index' => $questionIndex++,
                'question_options' => $this->createFillBlankOptions($rightNumber, 'after_operator')
            ];
        }

        // 6. Input sau phép toán - Phép trừ (25 câu)
        for ($i = 0; $i < 25; $i++) {
            $attempts = 0;
            do {
                $leftNumber = rand(1, 10);
                $result = rand(0, $leftNumber); // Kết quả từ 0 đến leftNumber
                $rightNumber = $leftNumber - $result; // rightNumber = leftNumber - result
                $questionText = $leftNumber . ' - ___ = ' . $result;
                $attempts++;
            } while ((in_array($questionText, $usedQuestions) || $rightNumber > 10) && $attempts < 100);

            if ($attempts >= 100) {
                $this->command->warn("Could not generate unique question for subtraction after operator. Skipping...");
                continue;
            }

            $usedQuestions[] = $questionText;
            $questions[] = [
                'text' => $questionText,
                'instruction' => 'Hãy điền đáp án đúng vào chỗ trống bên dưới vào chỗ trống bên dưới',
                'correct_answer' => [[]],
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
        // Lấy subject Toán
        $mathSubject = Subject::where('slug', 'toan')->first();
        if (!$mathSubject) {
            $this->command->error('Subject "Toán" not found. Please run SubjectSeeder first.');
            return;
        }

        // Tìm quiz có ID = 2 hoặc tạo mới
        $quiz = Quiz::find(24);

        if (!$quiz) {
            $this->command->error('Quiz "Math Grade 1 Fill Blank Test" not found. Please run QuizSeeder first.');
            return;
        }

        // Xóa các câu hỏi fill_blank cũ của quiz này
        Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'fill_blank')
            ->delete();

        // Tạo 150 câu hỏi Fill Blank
        $questions = $this->generateFillBlankQuestions();

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['text'],
                'instruction' => $questionData['instruction'],
                'question_type' => 'fill_blank',
                'question_data' => [[]], // Set to [[]]
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'order_index' => $questionData['order_index'],
                'subject_id' => $mathSubject->id,
                'grade_level' => 'grade_1',
            ]);

            // Tạo QuestionOption từ question_options
            foreach ($questionData['question_options'] as $optionData) {
                QuestionOption::create([
                    'question_id' => $question->id,
                    'option_type' => 'text',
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

        $this->command->info('Created ' . count($questions) . ' Fill Blank questions successfully!');
    }
}
