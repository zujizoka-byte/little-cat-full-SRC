<?php

use App\Http\Controllers\Auth\ImpersonationController;
use App\Http\Controllers\Auth\ProfileVoiceActingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\Community\CommunityQuestionController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameHistoryController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\MathReadingQuestionController;
use App\Http\Controllers\MathsController;
use App\Http\Controllers\MediaRedirectController;
use App\Http\Controllers\NarrationController;
use App\Http\Controllers\PollyController;
use App\Http\Controllers\TranslateController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizResultController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\VideoStepController;
use App\Http\Controllers\VideoStepQuestionController;
use App\Http\Controllers\VoiceActingRecordingController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';
// Admin routes
require __DIR__.'/admin.php';
// Media routes
require __DIR__.'/media.php';
// Payment routes
require __DIR__.'/payment.php';

Route::get('/', [HomePageController::class, 'index'])->name('home.page');

/** Trang chủ người dùng sau đăng nhập (redirect, không trùng admin.dashboard). */
Route::get('/dashboard', function () {
    return redirect()->route('home.page');
})->name('dashboard');

Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{slug}', [BookController::class, 'reading'])->name('books.reading');
Route::get('/books/{slug}/listening', [BookController::class, 'listening'])->name('books.listening');
Route::get('/books/{slug}/print', [BookController::class, 'print'])->name('books.print');
Route::get('/maths', [MathsController::class, 'index'])->name('maths.index');
Route::get('/maths/{game:slug}', [GameController::class, 'show'])->middleware('auth')->name('maths.show');

Route::get('/media/courses/{course:slug}/image', [MediaRedirectController::class, 'courseImage'])
    ->name('media.course-image');

Route::post('/impersonation/leave', [ImpersonationController::class, 'leave'])
    ->middleware('auth')
    ->name('impersonation.leave');

Route::middleware('auth')->group(function () {
    Route::patch('/api/narrations/{narration}', [NarrationController::class, 'update']);
    Route::post('/api/polly/synthesize', [PollyController::class, 'synthesize']);
    Route::post('/api/translate', [TranslateController::class, 'translate'])->name('api.translate');

    Route::get('/stories', [StoryController::class, 'index'])->name('stories.index');
    Route::get('/stories/{course:slug}', [StoryController::class, 'show'])->name('stories.show');
    Route::get('/stories/{course:slug}/{lesson:id}', [StoryController::class, 'listening'])->name('stories.listening');
    Route::get('/stories/{course:slug}/{lesson:id}/reading', [StoryController::class, 'reading'])->name('stories.reading');
    Route::get('/stories/{course:slug}/{lesson:id}/voice-acting', [StoryController::class, 'voiceActing'])->name('stories.voice-acting');
    Route::post('/stories/{course:slug}/{lesson:id}/voice-acting/recordings', [VoiceActingRecordingController::class, 'store'])
        ->name('stories.voice-acting.recordings.store');
    Route::match(
        ['get', 'head'],
        '/stories/{course:slug}/{lesson:id}/voice-acting/recordings/{recording}/view',
        [VoiceActingRecordingController::class, 'view']
    )->name('stories.voice-acting.recordings.view');
    Route::get('/stories/{course:slug}/{lesson:id}/voice-acting/recordings/{recording}', [VoiceActingRecordingController::class, 'status'])
        ->name('stories.voice-acting.recordings.status');
    Route::get('/stories/{course:slug}/{lesson:id}/quiz', [StoryController::class, 'quiz'])->name('stories.quiz');
    Route::get('/stories/{course:slug}/{lesson:id}/math', [StoryController::class, 'math'])->name('stories.math');
    Route::put('/stories/{course:slug}/{lesson:id}/history', [StoryController::class, 'updateStoryHistory'])->name('stories.history.update');
    Route::put('/stories/{course:slug}/lesson-order', [StoryController::class, 'updateLessonOrder'])->name('stories.lesson-order.update');

    Route::get('/media/videos/{video}', [MediaRedirectController::class, 'video'])->name('media.video');
    Route::get('/media/videos/{video}/voice-acting', [MediaRedirectController::class, 'voiceActingVideo'])->name('media.video-voice-acting');
    Route::get('/media/videos/{video}/subtitle-vtt', [MediaRedirectController::class, 'videoSubtitleVtt'])->name('media.video-subtitle-vtt');
    Route::post('/media/videos/{video}/steps/bulk-update', [VideoStepController::class, 'bulkUpdate'])
        ->middleware('admin_or_mod')
        ->name('media.video-steps.bulk-update');
    Route::get('/media/videos/{video}/steps/{step}/questions', [VideoStepQuestionController::class, 'index'])
        ->middleware('admin_or_mod')
        ->name('media.video-steps.questions.index');
    Route::put('/media/videos/{video}/steps/{step}/questions/{question}', [VideoStepQuestionController::class, 'update'])
        ->middleware('admin_or_mod')
        ->name('media.video-steps.questions.update');
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\Auth\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/orders', [App\Http\Controllers\Auth\ProfileController::class, 'orders'])->name('profile.orders');
    Route::post('/profile/update', [App\Http\Controllers\Auth\ProfileController::class, 'updateProfile'])->name('profile.updateProfile');

    // Password setting routes
    Route::get('/password-setting', [App\Http\Controllers\Auth\PasswordSettingController::class, 'show'])->name('password.setting.show');
    Route::post('/password-setting/update', [App\Http\Controllers\Auth\PasswordSettingController::class, 'updatePassword'])->name('password.setting.update');

    // Quiz routes
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');

    // Quiz results routes
    Route::get('/quiz-results', [QuizResultController::class, 'index'])->name('quiz.results.index');
    Route::get('/quiz-results/{attempt}', [QuizResultController::class, 'show'])->name('quiz.results.show');
    Route::get('/quiz-statistics', [QuizResultController::class, 'statistics'])->name('quiz.statistics');
    // Profile report routes
    Route::get('/profile-report', [App\Http\Controllers\Reports\ProfileReportController::class, 'index'])->name('profile.report');

    Route::get('/profile/voice-actings', [ProfileVoiceActingController::class, 'index'])->name('profile.voice-actings');

    Route::get('/bank-questions', [CommunityQuestionController::class, 'index'])->name('bank-questions.index');
    Route::get('/bank-questions/create', [CommunityQuestionController::class, 'create'])->name('bank-questions.create');
    Route::get('/bank-questions/{question}/edit', [CommunityQuestionController::class, 'edit'])->name('bank-questions.edit');
    Route::post('/bank-questions', [CommunityQuestionController::class, 'store'])->name('bank-questions.store');
    Route::put('/bank-questions/{question}', [CommunityQuestionController::class, 'update'])->name('bank-questions.update');
    Route::get('/test-question/{question}', [CommunityQuestionController::class, 'test'])->name('bank-questions.test');

    Route::get('/games/{game:slug}/histories', [GameHistoryController::class, 'index'])
        ->name('games.histories.index');

    Route::get('/games/{game:slug}/leaderboard-top10', [GameHistoryController::class, 'topUsers'])
        ->name('games.histories.top-users');

    Route::post('/games/{game:slug}/histories', [GameHistoryController::class, 'store'])
        ->name('games.histories.store');

    Route::get('/games/{game:slug}/reading-questions', [MathReadingQuestionController::class, 'index'])
        ->name('games.reading-questions.index');

    Route::post('/games/{game:slug}/reading-questions/{question}/audio', [MathReadingQuestionController::class, 'ensureAudio'])
        ->name('games.reading-questions.ensure-audio');

    // Bug report routes
    Route::post('/bug-reports', [App\Http\Controllers\BugReportController::class, 'store'])->name('bug-reports.store');
});
