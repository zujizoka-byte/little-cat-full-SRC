<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\Category;

class MatchingTestSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy category Toán
        $mathCategory = Category::where('slug', 'toan')->first();
        if (!$mathCategory) {
            $this->command->error('Category "Toán" not found. Please run CategorySeeder first.');
            return;
        }

        // Tìm quiz có ID = 11 hoặc tạo mới
        $quiz = Quiz::find(11);

        if (!$quiz) {
            $quiz = Quiz::create([
                'title' => 'Ghép Nối - Lớp 1',
                'description' => 'Học cách ghép nối các cặp số, hình dạng, màu sắc và từ ngữ',
                'week_number' => 1,
                'topic' => 'Ghép nối',
                'difficulty' => 1,
                'time_limit' => 600, // 10 phút
                'total_questions' => 100,
                'is_active' => true,
            ]);
        }

        // Xóa các câu hỏi matching cũ của quiz này
        $oldQuestionIds = Question::where('quiz_id', $quiz->id)
            ->where('question_type', 'matching')
            ->pluck('id');

        if ($oldQuestionIds->count() > 0) {
            // Xóa question_options trước
            QuestionOption::whereIn('question_id', $oldQuestionIds)->delete();
            // Sau đó xóa questions
            Question::whereIn('id', $oldQuestionIds)->delete();
        }

        // Tạo 100 câu hỏi Matching với các dạng khác nhau
        $questions = [];

        // Câu hỏi ghép nối số với số (20 câu)
        for ($i = 1; $i <= 20; $i++) {
            $leftItems = $this->generateNumberPairs(4);
            $rightItems = $this->shuffleArray($leftItems);

            $questions[] = [
                'text' => "Ghép nối các số với nhau",
                'question_data' => [
                    'left_items' => $leftItems,
                    'right_items' => $rightItems,
                    'correct_matches' => $this->generateCorrectMatches($leftItems, $rightItems),
                    'difficulty' => 'easy',
                    'type' => 'number_to_number'
                ],
                'correct_answer' => ['value' => $this->generateCorrectMatches($leftItems, $rightItems)],
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi ghép nối số với hình dạng (20 câu)
        for ($i = 21; $i <= 40; $i++) {
            $leftItems = $this->generateNumberShapePairs(4);
            $rightItems = $this->shuffleArray(array_column($leftItems, 'shape'));

            $questions[] = [
                'text' => "Ghép nối số với hình dạng tương ứng",
                'question_data' => [
                    'left_items' => $leftItems,
                    'right_items' => $rightItems,
                    'correct_matches' => $this->generateShapeMatches($leftItems, $rightItems),
                    'difficulty' => 'easy',
                    'type' => 'number_to_shape'
                ],
                'correct_answer' => ['value' => $this->generateShapeMatches($leftItems, $rightItems)],
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi ghép nối màu sắc với từ (20 câu)
        for ($i = 41; $i <= 60; $i++) {
            $leftItems = $this->generateColorWordPairs(4);
            $rightItems = $this->shuffleArray(array_column($leftItems, 'word'));

            $questions[] = [
                'text' => "Ghép nối màu sắc với từ tương ứng",
                'question_data' => [
                    'left_items' => $leftItems,
                    'right_items' => $rightItems,
                    'correct_matches' => $this->generateColorMatches($leftItems, $rightItems),
                    'difficulty' => 'easy',
                    'type' => 'color_to_word'
                ],
                'correct_answer' => ['value' => $this->generateColorMatches($leftItems, $rightItems)],
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi ghép nối phép tính với kết quả (20 câu)
        for ($i = 61; $i <= 80; $i++) {
            $leftItems = $this->generateCalculationPairs(4);
            $rightItems = $this->shuffleArray(array_column($leftItems, 'result'));

            $questions[] = [
                'text' => "Ghép nối phép tính với kết quả đúng",
                'question_data' => [
                    'left_items' => $leftItems,
                    'right_items' => $rightItems,
                    'correct_matches' => $this->generateCalculationMatches($leftItems, $rightItems),
                    'difficulty' => 'easy',
                    'type' => 'calculation_to_result'
                ],
                'correct_answer' => ['value' => $this->generateCalculationMatches($leftItems, $rightItems)],
                'points' => 1,
                'order_index' => $i,
            ];
        }

        // Câu hỏi ghép nối từ với hình ảnh (20 câu)
        for ($i = 81; $i <= 100; $i++) {
            $leftItems = $this->generateWordImagePairs(4);
            $rightItems = $this->shuffleArray(array_column($leftItems, 'image'));

            $questions[] = [
                'text' => "Ghép nối từ với hình ảnh tương ứng",
                'question_data' => [
                    'left_items' => $leftItems,
                    'right_items' => $rightItems,
                    'correct_matches' => $this->generateWordImageMatches($leftItems, $rightItems),
                    'difficulty' => 'easy',
                    'type' => 'word_to_image'
                ],
                'correct_answer' => ['value' => $this->generateWordImageMatches($leftItems, $rightItems)],
                'points' => 1,
                'order_index' => $i,
            ];
        }

        foreach ($questions as $questionData) {
            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $questionData['text'],
                'question_type' => 'matching',
                'question_data' => $questionData['question_data'],
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'order_index' => $questionData['order_index'],
                'category_id' => $mathCategory->id,
                'grade_level' => 'grade_1',
            ]);

            // Tạo question options cho left items
            $this->createLeftOptions($question, $questionData['question_data']['left_items']);

            // Tạo question options cho right items
            $this->createRightOptions($question, $questionData['question_data']['right_items']);
        }

        // Cập nhật total_questions
        $quiz->update(['total_questions' => count($questions)]);

        $this->command->info("Created Matching quiz with ID {$quiz->id} and " . count($questions) . " questions");
    }

    private function generateNumberPairs($count)
    {
        $numbers = [];
        $usedNumbers = [];

        for ($i = 0; $i < $count; $i++) {
            do {
                $num = rand(1, 10);
            } while (in_array($num, $usedNumbers));

            $usedNumbers[] = $num;
            $numbers[] = $num;
        }

        return $numbers;
    }

    private function generateNumberShapePairs($count)
    {
        $shapes = ['🔴', '🔵', '🟡', '🟢', '🟠', '🟣', '⚫', '⚪'];
        $pairs = [];
        $usedNumbers = [];

        for ($i = 0; $i < $count; $i++) {
            do {
                $num = rand(1, 8);
            } while (in_array($num, $usedNumbers));

            $usedNumbers[] = $num;
            $pairs[] = [
                'number' => $num,
                'shape' => $shapes[$num - 1]
            ];
        }

        return $pairs;
    }

    private function generateColorWordPairs($count)
    {
        $colors = [
            ['color' => '🔴', 'word' => 'Đỏ'],
            ['color' => '🔵', 'word' => 'Xanh dương'],
            ['color' => '🟡', 'word' => 'Vàng'],
            ['color' => '🟢', 'word' => 'Xanh lá'],
            ['color' => '🟠', 'word' => 'Cam'],
            ['color' => '🟣', 'word' => 'Tím'],
            ['color' => '⚫', 'word' => 'Đen'],
            ['color' => '⚪', 'word' => 'Trắng']
        ];

        $selected = array_rand($colors, $count);
        $pairs = [];

        foreach ($selected as $index) {
            $pairs[] = $colors[$index];
        }

        return $pairs;
    }

    private function generateCalculationPairs($count)
    {
        $calculations = [];
        $usedResults = [];

        for ($i = 0; $i < $count; $i++) {
            do {
                $a = rand(1, 5);
                $b = rand(1, 5);
                $result = $a + $b;
            } while (in_array($result, $usedResults));

            $usedResults[] = $result;
            $calculations[] = [
                'expression' => "{$a} + {$b}",
                'result' => $result
            ];
        }

        return $calculations;
    }

    private function generateWordImagePairs($count)
    {
        $wordImages = [
            ['word' => 'Mèo', 'image' => '🐱'],
            ['word' => 'Chó', 'image' => '🐶'],
            ['word' => 'Cá', 'image' => '🐟'],
            ['word' => 'Chim', 'image' => '🐦'],
            ['word' => 'Bò', 'image' => '🐄'],
            ['word' => 'Heo', 'image' => '🐷'],
            ['word' => 'Gà', 'image' => '🐔'],
            ['word' => 'Vịt', 'image' => '🦆']
        ];

        $selected = array_rand($wordImages, $count);
        $pairs = [];

        foreach ($selected as $index) {
            $pairs[] = $wordImages[$index];
        }

        return $pairs;
    }

    private function shuffleArray($array)
    {
        $shuffled = $array;
        shuffle($shuffled);
        return $shuffled;
    }

    private function generateCorrectMatches($leftItems, $rightItems)
    {
        $matches = [];
        foreach ($leftItems as $index => $leftItem) {
            $rightIndex = array_search($leftItem, $rightItems);
            if ($rightIndex !== false) {
                $matches[] = ['left' => $index, 'right' => $rightIndex];
            }
        }
        return $matches;
    }

    private function generateShapeMatches($leftItems, $rightItems)
    {
        $matches = [];
        foreach ($leftItems as $index => $leftItem) {
            $rightIndex = array_search($leftItem['shape'], $rightItems);
            if ($rightIndex !== false) {
                $matches[] = ['left' => $index, 'right' => $rightIndex];
            }
        }
        return $matches;
    }

    private function generateColorMatches($leftItems, $rightItems)
    {
        $matches = [];
        foreach ($leftItems as $index => $leftItem) {
            $rightIndex = array_search($leftItem['word'], $rightItems);
            if ($rightIndex !== false) {
                $matches[] = ['left' => $index, 'right' => $rightIndex];
            }
        }
        return $matches;
    }

    private function generateCalculationMatches($leftItems, $rightItems)
    {
        $matches = [];
        foreach ($leftItems as $index => $leftItem) {
            $rightIndex = array_search($leftItem['result'], $rightItems);
            if ($rightIndex !== false) {
                $matches[] = ['left' => $index, 'right' => $rightIndex];
            }
        }
        return $matches;
    }

    private function generateWordImageMatches($leftItems, $rightItems)
    {
        $matches = [];
        foreach ($leftItems as $index => $leftItem) {
            $rightIndex = array_search($leftItem['image'], $rightItems);
            if ($rightIndex !== false) {
                $matches[] = ['left' => $index, 'right' => $rightIndex];
            }
        }
        return $matches;
    }

    private function createLeftOptions($question, $leftItems)
    {
        foreach ($leftItems as $index => $item) {
            // Xử lý các loại dữ liệu khác nhau
            if (is_array($item)) {
                if (isset($item['number'])) {
                    $content = $item['number'];
                } elseif (isset($item['expression'])) {
                    $content = $item['expression'];
                } elseif (isset($item['word'])) {
                    $content = $item['word'];
                } elseif (isset($item['color'])) {
                    $content = $item['color'];
                } else {
                    $content = json_encode($item);
                }
            } else {
                $content = $item;
            }

            QuestionOption::create([
                'question_id' => $question->id,
                'content' => (string)$content,
                'is_correct' => false,
                'order_index' => $index + 1,
                'option_data' => [
                    'side' => 'left',
                    'value' => $item,
                    'type' => 'left_item'
                ]
            ]);
        }
    }

    private function createRightOptions($question, $rightItems)
    {
        foreach ($rightItems as $index => $item) {
            QuestionOption::create([
                'question_id' => $question->id,
                'content' => (string)$item,
                'is_correct' => false,
                'order_index' => $index + 1,
                'option_data' => [
                    'side' => 'right',
                    'value' => $item,
                    'type' => 'right_item'
                ]
            ]);
        }
    }
}
