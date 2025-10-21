<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptAnswer;
use App\Models\Question;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizController extends Controller
{
    public function show(Quiz $quiz)
    {
        // Load all questions randomly, limit to 10
        // Force fresh query to avoid caching
        $questions = Question::where('quiz_id', $quiz->id)
            ->with(['options' => function($query) {
                // Only load options for questions that have them (not matched_group)
                $query->whereHas('question', function($q) {
                    $q->where('question_type', '!=', 'matched_group');
                });
            }])
            ->inRandomOrder()
            ->limit(30)
            ->get();

        return Inertia::render('Quiz/Show', [
            'quiz' => $quiz->load('topic', 'subject'),
            'questions' => $questions,
        ]);
    }

    public function start(Quiz $quiz)
    {
        // Load questions randomly with fresh query
        $questions = Question::where('quiz_id', $quiz->id)
            ->with(['options' => function($query) {
                // Only load options for questions that have them (not matched_group)
                $query->whereHas('question', function($q) {
                    $q->where('question_type', '!=', 'matched_group');
                });
            }])
            ->inRandomOrder()
            ->get();

        // Create a new attempt
        $attempt = QuizAttempt::create([
            'user_id' => auth()->user()->id,
            'quiz_id' => $quiz->id,
            'total_questions' => $questions->count(),
            'started_at' => now(),
        ]);

        return Inertia::render('Quiz/Start', [
            'quiz' => $quiz->load('questions', 'topic', 'subject'),
            'questions' => $questions,
            'attempt' => $attempt,
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $answers = $request->answers;

        // Load questions for this attempt (random order) with options
        $questions = Question::whereIn('id', array_keys($answers))
            ->with(['options' => function($query) {
                // Only load options for questions that have them (not matched_group)
                $query->whereHas('question', function($q) {
                    $q->where('question_type', '!=', 'matched_group');
                });
            }])
            ->get();

        // Get all question IDs that were loaded for this attempt
        $attemptQuestionIds = $questions->pluck('id')->toArray();
        $totalQuestions = count($attemptQuestionIds);

        // Create a new quiz attempt
        $attempt = QuizAttempt::create([
            'user_id' => auth()->user()->id,
            'quiz_id' => $quiz->id,
            'total_questions' => $totalQuestions,
            'started_at' => now(),
        ]);

        $correctCount = 0;
        $totalAnswered = 0;

        foreach ($questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            $isCorrect = $this->checkAnswer($question, $userAnswer);
            $totalAnswered++;

            if ($isCorrect) {
                $correctCount++;
            }

            // Store user answer (old structure for compatibility)
            $attempt->userAnswers()->create([
                'question_id' => $question->id,
                'answer_data' => $userAnswer,
                'is_correct' => $isCorrect,
                'points_earned' => $isCorrect ? 1 : 0, // Each correct answer = 1 point
            ]);

            // Store detailed answer for reporting
            $this->storeDetailedAnswer($attempt, $question, $userAnswer, $isCorrect);
        }

        // Handle questions that were not answered (set as incorrect)
        $answeredQuestionIds = array_keys($answers);
        $unansweredQuestionIds = array_diff($attemptQuestionIds, $answeredQuestionIds);

        foreach ($unansweredQuestionIds as $questionId) {
            $question = Question::find($questionId);
            if ($question) {
                // Store unanswered question as incorrect
                $attempt->userAnswers()->create([
                    'question_id' => $question->id,
                    'answer_data' => null,
                    'is_correct' => false,
                    'points_earned' => 0,
                ]);

                // Store detailed answer for reporting
                $this->storeDetailedAnswer($attempt, $question, null, false);
            }
        }

        // Calculate time taken
        $timeTaken = $attempt->started_at ? now()->diffInSeconds($attempt->started_at) : 0;

        // Calculate score as number of correct answers
        $score = $correctCount;

        // Update attempt
        $attempt->update([
            'score' => $score,
            'total_questions' => $totalQuestions,
            'time_taken' => $timeTaken,
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        return redirect()->route('quiz.results.show', $attempt->id);
    }

    private function checkAnswer($question, $userAnswer)
    {
        $correctAnswer = $question->correct_answer;

        switch ($question->question_type) {
            case 'multiple_choice':
            case 'image_selection':
                // Handle both single choice and multi choice
                if (is_array($userAnswer)) {
                    // Multi choice: userAnswer is array of option IDs
                    $userOptionIds = $userAnswer;
                    $correctOptionIds = $question->options()
                        ->where('is_correct', true)
                        ->pluck('id')
                        ->toArray();

                    // Sort both arrays for comparison
                    sort($userOptionIds);
                    sort($correctOptionIds);

                    return $userOptionIds === $correctOptionIds;
                } else {
                    // Single choice: userAnswer is single option ID
                    $correctOption = $question->options()
                        ->where('is_correct', true)
                        ->first();

                    return $userAnswer === $correctOption?->id;
                }

            case 'fill_blank':
                // Sử dụng question_options để kiểm tra từng vị trí input
                if (is_array($userAnswer)) {
                    // Multiple blanks: kiểm tra từng câu trả lời với options tương ứng
                    $options = $question->options()->orderBy('order_index')->get();

                    if (count($userAnswer) !== $options->count()) {
                        return false;
                    }

                    foreach ($userAnswer as $index => $answer) {
                        $option = $options->get($index);
                        if (!$option || trim($answer) !== trim($option->content)) {
                            return false;
                        }
                    }
                    return true;
                } else {
                    // Single answer: giữ nguyên logic cũ
                    return (int)$userAnswer === (int)$correctAnswer['value'];
                }

            case 'drag_drop':
            case 'ordering':
                return json_encode($userAnswer) === json_encode($correctAnswer['value']);

            case 'true_false':
                return $userAnswer === $correctAnswer['value'];

            case 'comparison':
                return $userAnswer === $correctAnswer['value'];

            case 'calculation':
                return (int)$userAnswer === (int)$correctAnswer['value'];

            case 'fill_sequence':
                // For fill_sequence, userAnswer should be comma-separated values
                $userAnswers = is_array($userAnswer) ? $userAnswer : explode(',', $userAnswer);
                $correctAnswers = explode(',', $correctAnswer['value']);
                sort($userAnswers);
                sort($correctAnswers);
                return $userAnswers === $correctAnswers;

            case 'select_number':
                // For select_number, userAnswer is an array of selected numbers
                $userAnswers = is_array($userAnswer) ? $userAnswer : explode(',', $userAnswer);
                $correctAnswers = explode(',', $correctAnswer['value']);

                // Convert to strings and sort for comparison
                $userAnswers = array_map('strval', $userAnswers);
                $correctAnswers = array_map('strval', $correctAnswers);
                sort($userAnswers);
                sort($correctAnswers);

                return $userAnswers === $correctAnswers;

            case 'sort_numbers':
                // For sort_numbers, userAnswer is an array of numbers in order
                $userAnswers = is_array($userAnswer) ? $userAnswer : explode(',', $userAnswer);
                $correctAnswers = is_array($correctAnswer['value']) ? $correctAnswer['value'] : explode(',', $correctAnswer['value']);

                // Convert to integers for comparison
                $userAnswers = array_map('intval', $userAnswers);
                $correctAnswers = array_map('intval', $correctAnswers);

                return $userAnswers === $correctAnswers;

            case 'matched_group':
                // For matched_group, userAnswer is an object mapping words to group IDs
                // Correct answers are stored in question_data.groups
                if (!is_array($userAnswer)) {
                    return false;
                }

                // Extract correct answers from question_data.groups
                $questionData = $question->question_data;
                if (!is_array($questionData) || !isset($questionData['groups'])) {
                    return false;
                }

                $correctAnswerValue = [];
                foreach ($questionData['groups'] as $group) {
                    if (isset($group['words']) && is_array($group['words'])) {
                        foreach ($group['words'] as $word) {
                            $wordId = is_array($word) ? $word['id'] : $word;
                            $correctAnswerValue[$wordId] = $group['id'];
                        }
                    }
                }

                if (empty($correctAnswerValue)) {
                    return false;
                }

                // If user didn't drag any words, return false
                if (empty($userAnswer)) {
                    return false;
                }

                // Check that ALL words in correct answer are present and correct
                // First, check that all correct words are present in user answer
                foreach ($correctAnswerValue as $word => $correctGroupId) {
                    if (!isset($userAnswer[$word])) {
                        return false;
                    }

                    // Convert both values to string for comparison to handle type mismatches
                    $userGroupId = (string) $userAnswer[$word];
                    $correctGroupIdStr = (string) $correctGroupId;

                    if ($userGroupId !== $correctGroupIdStr) {
                        return false;
                    }
                }

                // Also check that user didn't add extra words that aren't in correct answer
                foreach ($userAnswer as $word => $userGroupId) {
                    if (!isset($correctAnswerValue[$word])) {
                        return false;
                    }
                }

                return true;

            default:
                return false;
        }
    }

    private function storeDetailedAnswer($attempt, $question, $userAnswer, $isCorrect)
    {
        $questionOptionId = null;
        $answerText = null;
        $answerData = null;

        // Xác định loại câu trả lời và lưu phù hợp
        switch ($question->question_type) {
            case 'multiple_choice':
            case 'image_selection':
                // Handle both single choice and multi choice
                if (is_array($userAnswer)) {
                    // Multi choice: userAnswer is array of option IDs
                    $selectedOptions = $question->options()
                        ->whereIn('id', $userAnswer)
                        ->get();

                    $answerText = $selectedOptions->pluck('content')->implode(', ');
                    $answerData = $userAnswer; // Store as JSON for detailed analysis
                } else {
                    // Single choice: userAnswer is single option ID
                    $option = $question->options()->find($userAnswer);
                    $questionOptionId = $option?->id;
                    $answerText = $option?->content;
                }
                break;

            case 'true_false':
            case 'comparison':
                // Tìm question_option_id nếu có
                if (is_string($userAnswer)) {
                    $option = $question->options()
                        ->where('content', $userAnswer)
                        ->first();
                    $questionOptionId = $option?->id;
                }
                $answerText = $userAnswer;
                break;

            case 'fill_blank':
                if (is_array($userAnswer)) {
                    // Multiple blanks: lưu dưới dạng text và data
                    $answerText = implode(', ', array_filter($userAnswer, function($answer) {
                        return !empty(trim($answer));
                    }));
                    $answerData = $userAnswer;
                } else {
                    // Single answer: giữ nguyên logic cũ
                    $answerText = $userAnswer;
                }
                break;

            case 'calculation':
                $answerText = $userAnswer;
                break;

            case 'fill_sequence':
                $answerText = is_array($userAnswer) ? implode(',', $userAnswer) : $userAnswer;
                break;

            case 'select_number':
                // For select_number, userAnswer is an array of selected numbers
                $answerText = is_array($userAnswer) ? implode(',', $userAnswer) : $userAnswer;
                $answerData = $userAnswer; // Store as JSON for detailed analysis
                break;

            case 'sort_numbers':
                // For sort_numbers, userAnswer is an array of numbers in order
                $answerText = is_array($userAnswer) ? implode(',', $userAnswer) : $userAnswer;
                $answerData = $userAnswer; // Store as JSON for detailed analysis
                break;

            case 'drag_drop':
            case 'ordering':
                $answerData = $userAnswer;
                break;

            case 'matched_group':
                // For matched_group, userAnswer is an object mapping words to group IDs
                // matched_group questions don't have question_options, so questionOptionId stays null
                if (is_array($userAnswer)) {
                    // Create a readable text representation
                    $groupMappings = [];
                    foreach ($userAnswer as $word => $groupId) {
                        $groupMappings[] = "{$word} → {$groupId}";
                    }
                    $answerText = implode(', ', $groupMappings);
                    $answerData = $userAnswer; // Store as JSON for detailed analysis
                } else {
                    $answerText = $userAnswer;
                }
                break;

            default:
                $answerText = $userAnswer;
                break;
        }

        // Lưu vào bảng quiz_attempt_answers
        QuizAttemptAnswer::create([
            'quiz_attempt_id' => $attempt->id,
            'user_id' => auth()->user()->id,
            'quiz_id' => $attempt->quiz_id,
            'question_id' => $question->id,
            'question_option_id' => $questionOptionId,
            'answer_text' => $answerText,
            'answer_data' => $answerData,
            'is_correct' => $isCorrect,
            'points_earned' => $isCorrect ? 1 : 0, // Each correct answer = 1 point
            'answered_at' => now(),
        ]);
    }
}

