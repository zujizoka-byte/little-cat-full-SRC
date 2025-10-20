<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use Illuminate\Support\Facades\DB;

class MigrateMatchedGroupQuestionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Bắt đầu migrate dữ liệu matched_group questions...');

        // Lấy tất cả questions có type matched_group
        $questions = Question::where('question_type', 'matched_group')->get();

        $this->command->info("Tìm thấy {$questions->count()} câu hỏi matched_group cần migrate.");

        $migratedCount = 0;
        $errorCount = 0;

        foreach ($questions as $question) {
            try {
                $questionData = $question->question_data;

                // Kiểm tra xem đã được migrate chưa
                if ($this->isAlreadyMigrated($questionData)) {
                    $this->command->info("Question ID {$question->id} đã được migrate, bỏ qua.");
                    continue;
                }

                // Migrate từ format cũ sang format mới
                $newWords = $this->migrateWords($questionData);
                $newGroups = $this->migrateGroups($questionData, $newWords);
                $newCorrectAnswer = $this->migrateCorrectAnswer($questionData, $newWords);

                // Cập nhật question_data
                $newQuestionData = [
                    'data_type' => 'text', // Default to text for old questions
                    'words' => $newWords,
                    'groups' => $newGroups
                ];

                // Cập nhật question
                $question->update([
                    'question_data' => $newQuestionData,
                    'correct_answer' => $newCorrectAnswer
                ]);

                $migratedCount++;
                $this->command->info("✓ Migrated question ID {$question->id}");

            } catch (\Exception $e) {
                $errorCount++;
                $this->command->error("✗ Lỗi khi migrate question ID {$question->id}: " . $e->getMessage());
            }
        }

        $this->command->info("Hoàn thành migrate:");
        $this->command->info("- Thành công: {$migratedCount} câu hỏi");
        $this->command->info("- Lỗi: {$errorCount} câu hỏi");
    }

    /**
     * Kiểm tra xem question data đã được migrate chưa
     */
    private function isAlreadyMigrated($questionData): bool
    {
        if (!isset($questionData['words']) || !isset($questionData['groups'])) {
            return false;
        }

        // Kiểm tra xem words có phải là array of objects không
        $firstWord = $questionData['words'][0] ?? null;
        return is_array($firstWord) && isset($firstWord['id']) && isset($firstWord['type']);
    }

    /**
     * Migrate words từ format cũ sang format mới
     */
    private function migrateWords($oldQuestionData): array
    {
        $newWords = [];

        // Nếu có words riêng biệt (format cũ)
        if (isset($oldQuestionData['words']) && is_array($oldQuestionData['words'])) {
        foreach ($oldQuestionData['words'] as $index => $word) {
            if (is_string($word)) {
                $newWords[] = [
                    'id' => "word_" . ($index + 1),
                    'type' => 'text',
                    'content' => $word
                ];
            } else {
                // Nếu đã là object, cập nhật ID theo thứ tự
                $word['id'] = "word_" . ($index + 1);
                $newWords[] = $word;
            }
        }
        }

        return $newWords;
    }

    /**
     * Migrate groups từ format cũ sang format mới
     */
    private function migrateGroups($oldQuestionData, $newWords): array
    {
        $newGroups = [];

        if (isset($oldQuestionData['groups']) && is_array($oldQuestionData['groups'])) {
            foreach ($oldQuestionData['groups'] as $index => $group) {
                $newGroup = [
                    'id' => "group_" . ($index + 1),
                    'name' => $group['name'],
                    'words' => []
                ];

                // Lấy các words thuộc group này
                if (isset($group['words']) && is_array($group['words'])) {
                    foreach ($group['words'] as $wordRef) {
                        // Tìm word tương ứng trong newWords
                        $word = $this->findWordById($newWords, $wordRef);
                        if ($word) {
                            $newGroup['words'][] = $word;
                        }
                    }
                }

                $newGroups[] = $newGroup;
            }
        }

        return $newGroups;
    }

    /**
     * Migrate correct_answer từ format cũ sang format mới
     */
    private function migrateCorrectAnswer($oldQuestionData, $newWords): array
    {
        $newCorrectAnswer = [];

        if (isset($oldQuestionData['groups']) && is_array($oldQuestionData['groups'])) {
            foreach ($oldQuestionData['groups'] as $group) {
                $groupId = $group['id'];

                if (isset($group['words']) && is_array($group['words'])) {
                    foreach ($group['words'] as $wordRef) {
                        // Tìm word tương ứng trong newWords
                        $word = $this->findWordById($newWords, $wordRef);
                        if ($word) {
                            $newCorrectAnswer[$word['id']] = $groupId;
                        }
                    }
                }
            }
        }

        return $newCorrectAnswer;
    }

    /**
     * Tìm word theo ID trong danh sách words
     */
    private function findWordById($words, $wordRef): ?array
    {
        foreach ($words as $word) {
            if (is_array($word) && isset($word['id']) && $word['id'] === $wordRef) {
                return $word;
            }
            // Nếu wordRef là string và word có content tương ứng
            if (is_string($wordRef) && isset($word['content']) && $word['content'] === $wordRef) {
                return $word;
            }
        }
        return null;
    }
}
