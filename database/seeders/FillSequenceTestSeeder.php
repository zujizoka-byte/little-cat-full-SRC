<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Category;

class FillSequenceTestSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tạo quiz cho Fill Sequence
        if (!$quiz = Quiz::find(7)) {
            $quiz = Quiz::create([
                'title' => 'Điền số theo thứ tự - Lớp 1',
                'description' => 'Hãy điền các số còn thiếu theo đúng thứ tự trong dãy số. Phù hợp cho học sinh lớp 1',
                'week_number' => 1,
                'topic' => 'Số học cơ bản - Lớp 1',
                'difficulty' => 1, // 1: Easy
                'time_limit' => 1200, // 20 phút cho 100 câu
                'total_questions' => 100,
                'is_active' => true,
            ]);
        }

        // Xóa tất cả câu hỏi fill_sequence cũ trong toàn bộ database
        $fillSequenceQuestionIds = Question::where('question_type', 'fill_sequence')->pluck('id');

        if ($fillSequenceQuestionIds->count() > 0) {
            // Xóa các QuestionOption liên quan
            QuestionOption::whereIn('question_id', $fillSequenceQuestionIds)->delete();
            // Xóa các câu hỏi fill_sequence
            Question::where('question_type', 'fill_sequence')->delete();

            $this->command->info("Đã xóa " . $fillSequenceQuestionIds->count() . " câu hỏi fill_sequence cũ");
        }

        // Tạo 100 câu hỏi Fill Sequence với phạm vi 1-20, không trùng lặp
        $questions = [];
        $usedSequences = []; // Để tránh trùng lặp

        // Các loại dãy số khác nhau
        $sequenceTypes = [
            'consecutive' => 'Dãy số liên tiếp',
            'even' => 'Dãy số chẵn',
            'odd' => 'Dãy số lẻ',
            'multiple_2' => 'Dãy số cách 2',
            'multiple_3' => 'Dãy số cách 3',
            'reverse' => 'Dãy số ngược'
        ];

        $questionCount = 0;
        $maxAttempts = 1000; // Giới hạn số lần thử để tránh vòng lặp vô hạn
        $attempts = 0;

        while ($questionCount < 100 && $attempts < $maxAttempts) {
            $attempts++;

            $numBlanks = rand(1, 3); // Giảm số blank từ 1-3 để phù hợp với phạm vi 1-20
            $sequenceType = array_rand($sequenceTypes);
            $start = rand(1, 15); // Bắt đầu từ 1-15 để đảm bảo kết thúc trong phạm vi 1-20
            $step = 1;
            $length = rand(4, 8); // Độ dài dãy từ 4-8 số

            // Tạo dãy số theo loại
            switch ($sequenceType) {
                case 'consecutive':
                    $step = 1;
                    break;
                case 'even':
                    $start = $start % 2 == 0 ? $start : $start + 1;
                    $step = 2;
                    break;
                case 'odd':
                    $start = $start % 2 == 1 ? $start : $start + 1;
                    $step = 2;
                    break;
                case 'multiple_2':
                    $step = 2;
                    break;
                case 'multiple_3':
                    $step = 3;
                    break;
                case 'reverse':
                    $step = -1;
                    $start = rand(10, 20);
                    break;
            }

            // Tạo dãy số hoàn chỉnh
            $fullSequence = [];
            for ($j = 0; $j < $length; $j++) {
                $fullSequence[] = $start + ($j * $step);
            }

            // Đảm bảo tất cả số trong phạm vi 1-20
            $fullSequence = array_filter($fullSequence, function($num) {
                return $num >= 1 && $num <= 20;
            });

            if (count($fullSequence) < 4) continue; // Bỏ qua nếu dãy quá ngắn

            // Kiểm tra trùng lặp
            $sequenceKey = implode(',', $fullSequence);
            if (in_array($sequenceKey, $usedSequences)) {
                continue;
            }

            // Chọn vị trí random để tạo blank
            $blankPositions = array_rand($fullSequence, min($numBlanks, count($fullSequence) - 2));
            if (!is_array($blankPositions)) {
                $blankPositions = [$blankPositions];
            }

            // Tạo dãy với blank
            $sequenceWithBlanks = $fullSequence;
            $correctAnswers = [];
            foreach ($blankPositions as $pos) {
                $correctAnswers[] = $fullSequence[$pos];
                $sequenceWithBlanks[$pos] = null;
            }

            // Tạo câu hỏi text
            $questionText = 'Điền ' . (count($blankPositions) == 1 ? 'số còn thiếu' : 'các số còn thiếu') . ': ';
            $sequenceText = [];
            foreach ($sequenceWithBlanks as $num) {
                $sequenceText[] = $num === null ? '__' : $num;
            }
            $questionText .= implode(', ', $sequenceText);

            // Tạo question_options array
            $questionOptions = [];
            $optionIndex = 1;

            // Thêm đáp án đúng
            foreach ($correctAnswers as $answer) {
                $questionOptions[] = [
                    'option_type' => 'text',
                    'content' => (string)$answer,
                    'is_correct' => true,
                    'order_index' => $optionIndex++,
                    'option_data' => [
                        'position' => array_search($answer, $correctAnswers),
                        'value' => $answer
                    ]
                ];
            }

            // Thêm đáp án sai
            $wrongAnswers = [];
            foreach ($correctAnswers as $answer) {
                for ($k = 0; $k < 2; $k++) {
                    $wrong = $answer + rand(-3, 3);
                    if ($wrong < 1 || $wrong > 20 || in_array($wrong, $correctAnswers) || in_array($wrong, $wrongAnswers)) {
                        $wrong = rand(1, 20);
                    }
                    $wrongAnswers[] = $wrong;
                }
            }

            $wrongAnswers = array_unique($wrongAnswers);
            $wrongAnswers = array_slice($wrongAnswers, 0, 6 - count($correctAnswers)); // Tối đa 6 options

            foreach ($wrongAnswers as $wrong) {
                $questionOptions[] = [
                    'option_type' => 'text',
                    'content' => (string)$wrong,
                    'is_correct' => false,
                    'order_index' => $optionIndex++,
                    'option_data' => [
                        'value' => $wrong
                    ]
                ];
            }

            // Xác định độ khó
            $level = 'easy';
            if (count($blankPositions) >= 2) {
                $level = 'medium';
            }
            if (count($blankPositions) >= 3) {
                $level = 'hard';
            }

            $questions[] = [
                'question_text' => $questionText,
                'instruction' => 'Hãy điền số còn thiếu vào dãy số sau',
                'question_type' => 'fill_sequence',
                'question_data' => [
                    'sequence' => $sequenceWithBlanks,
                    'blank_positions' => $blankPositions
                ],
                'correct_answer' => ['value' => implode(',', $correctAnswers)],
                'points' => count($blankPositions),
                'order_index' => $questionCount + 1,
                'level' => $level,
                'question_options' => $questionOptions
            ];

            $usedSequences[] = $sequenceKey;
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

        $this->command->info("Created Fill Sequence quiz for Grade 1 with quiz ID {$quiz->id} and " . count($questions) . " questions");
    }
}
