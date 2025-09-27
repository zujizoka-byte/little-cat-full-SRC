<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Quiz;
use App\Models\Subject;

class FinalExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Read the JSON file
        $jsonData = file_get_contents(database_path('final_exams_with_images.json'));
        $exams = json_decode($jsonData, true);

        if (!$exams) {
            $this->command->error('Could not parse JSON file');
            return;
        }

        $this->command->info('Starting to seed final exams data...');

        // Create single category "Trang Nguyên Tiếng Việt"
        $subjectId = Subject::updateOrCreate(['name' => 'Trang Nguyên Tiếng Việt'], [
            'name' => 'Trang Nguyên Tiếng Việt',
            'slug' => Str::slug('Trang Nguyên Tiếng Việt'),
            'is_draft' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ])->id;

        $this->command->info("Created category: Trang Nguyên Tiếng Việt");

        foreach ($exams as $examIndex => $exam) {
            $this->command->info("Processing exam: {$exam['name']}");

            // Create quiz for this exam (using exam name as quiz title)
            $quizId = Quiz::updateOrCreate(['title' => $exam['name']], [
                'title' => $exam['name'],
                'description' => "Đề ôn tập: {$exam['name']}",
                'topic' => 'Trang Nguyên Tiếng Việt',
                'subject_id' => $subjectId, // All quizzes belong to the same category
                'grade_level' => 'grade_1', // Default to grade 1, can be adjusted
                'difficulty' => 1,
                'time_limit' => 60, // 60 minutes default
                'total_questions' => count($exam['questions']),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ])->id;

            // Process questions
            foreach ($exam['questions'] as $questionIndex => $question) {
                // Remove "Câu X:" prefix from question content (comprehensive regex)
                $cleanQuestionText = preg_replace('/^Câu\s*\d+\s*:\s*/u', '', $question['content']);

                // Additional cleanup for any remaining patterns
                $cleanQuestionText = preg_replace('/^Câu\s*\d+\s*:\s*/', '', $cleanQuestionText);

                // Create question
                $questionId = Question::updateOrCreate(
                [
                    'question_text' => $cleanQuestionText,
                    'quiz_id' => $quizId,
                    'subject_id' => $subjectId,
                ],
                [
                    'quiz_id' => $quizId,
                    'subject_id' => $subjectId,
                    'question_text' => $cleanQuestionText,
                    'question_type' => 'multiple_choice',
                    'question_data' => null,
                    'correct_answer' => json_encode(['option_id' => 1]), // Temporary: first option as correct
                    'points' => 1,
                    'order_index' => $questionIndex + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->id;

                DB::table('question_options')->where('question_id', $questionId)->delete();

                // Process question options
                foreach ($question['question_options'] as $optionIndex => $option) {
                    // Remove A., B., C., D. prefixes from content
                    $cleanContent = preg_replace('/^[A-D]\.\s*/', '', $option['content']);

                    DB::table('question_options')->insert([
                        'question_id' => $questionId,
                        'option_type' => 'text',
                        'content' => $cleanContent,
                        'option_data' => null,
                        'is_correct' => false, // All set to false as requested
                        'order_index' => $optionIndex + 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            $this->command->info("Completed exam: {$exam['name']} with " . count($exam['questions']) . " questions");
        }

        $this->command->info('Final exams seeding completed!');
    }
}
