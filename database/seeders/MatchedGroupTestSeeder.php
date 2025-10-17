<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;

class MatchedGroupTestSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo quiz cho bài test nhóm từ
        $quiz = Quiz::create([
            'title' => 'Bài tập phân nhóm từ theo vần',
            'description' => 'Hãy kéo các từ vào đúng nhóm vần tương ứng',
            'subject_id' => 1, // Giả sử subject_id = 1
            'grade_level' => 1,
            'time_limit' => 300, // 5 phút
            'is_active' => true,
        ]);

        // Danh sách từ đầy đủ
        $allWords = [
            'lên', 'nến', 'ngon', 'ngăn', 'kem', 'sân',
            'mận', 'tên', 'bận', 'dặn', 'nhận', 'nhện',
            'giọt', 'chin', 'mặn', 'lặn'
        ];

        // Mapping từ với nhóm đúng
        $wordToGroup = [
            'ngăn' => 'ăn', 'dặn' => 'ăn', 'mặn' => 'ăn', 'lặn' => 'ăn',
            'sân' => 'ân', 'bận' => 'ân', 'nhận' => 'ân',
            'lên' => 'ên', 'nến' => 'ên', 'tên' => 'ên', 'nhện' => 'ên'
        ];

        // Tạo 5 câu hỏi ngẫu nhiên
        for ($i = 1; $i <= 5; $i++) {
            // Chọn ngẫu nhiên 8-12 từ từ danh sách
            $selectedWords = array_rand(array_flip($allWords), rand(8, 12));
            if (!is_array($selectedWords)) {
                $selectedWords = [$selectedWords];
            }

            // Tạo groups dựa trên các vần duy nhất từ các từ được chọn
            $groups = [];
            $groupIndex = 1;
            $usedGroupNames = [];

            // Lấy danh sách các vần duy nhất từ selectedWords
            $uniqueGroupNames = [];
            foreach ($selectedWords as $word) {
                if (isset($wordToGroup[$word])) {
                    $groupName = $wordToGroup[$word];
                    if (!in_array($groupName, $uniqueGroupNames)) {
                        $uniqueGroupNames[] = $groupName;
                    }
                }
            }

            // Tạo groups cho mỗi vần duy nhất
            foreach ($uniqueGroupNames as $groupName) {
                $fullGroupName = "Có vần \"{$groupName}\"";
                $groups[] = [
                    'id' => "question_{$i}_group_{$groupIndex}",
                    'name' => $fullGroupName,
                    'words' => []
                ];
                $groupIndex++;
            }

            // Phân loại từ vào các nhóm
            foreach ($selectedWords as $word) {
                if (isset($wordToGroup[$word])) {
                    $groupName = $wordToGroup[$word];
                    $fullGroupName = "Có vần \"{$groupName}\"";

                    foreach ($groups as &$group) {
                        if ($group['name'] === $fullGroupName) {
                            $group['words'][] = $word;
                            break;
                        }
                    }
                }
            }

            // Tạo correct_answer mapping
            $correctAnswer = [];
            foreach ($groups as $group) {
                foreach ($group['words'] as $word) {
                    $correctAnswer[$word] = $group['id'];
                }
            }

            // Tạo question
            Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => "Câu {$i}: Hãy kéo các từ vào đúng nhóm vần tương ứng",
                'question_type' => 'matched_group',
                'question_data' => [
                    'words' => $selectedWords,
                    'groups' => $groups
                ],
                'correct_answer' => $correctAnswer,
                'points' => 10,
                'order_index' => $i,
            ]);
        }
    }
}
