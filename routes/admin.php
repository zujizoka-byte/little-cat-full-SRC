<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminQuestionController;
use App\Http\Controllers\Admin\Questions\ListQuestionController;
use App\Http\Controllers\Admin\Questions\CreateQuestionController;
use App\Http\Controllers\Admin\Questions\StoreQuestionController;
use App\Http\Controllers\Admin\Questions\EditQuestionController;
use App\Http\Controllers\Admin\Questions\UpdateQuestionController;
use App\Http\Controllers\Admin\Questions\DeleteQuestionController;
use App\Http\Controllers\Admin\Questions\Types\MatchedGroupQuestionController;
use App\Http\Controllers\Admin\AdminSubjectController;
use App\Http\Controllers\Admin\Subjects\ListSubjectController;
use App\Http\Controllers\Admin\Subjects\CreateSubjectController;
use App\Http\Controllers\Admin\Subjects\StoreSubjectController;
use App\Http\Controllers\Admin\Subjects\EditSubjectController as SubjectEditController;
use App\Http\Controllers\Admin\Subjects\UpdateSubjectController as SubjectUpdateController;
use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Admin\Quizs\ListQuizController;
use App\Http\Controllers\Admin\Quizs\CreateQuizController;
use App\Http\Controllers\Admin\Quizs\StoreQuizController;
use App\Http\Controllers\Admin\Quizs\EditQuizController as QuizEditController;
use App\Http\Controllers\Admin\Quizs\UpdateQuizController as QuizUpdateController;
use App\Http\Controllers\Admin\Users\UserController;
use App\Http\Controllers\Admin\Histories\HistoryOfExamController;
use App\Http\Controllers\Admin\AdminQuizAttemptController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\Topics\ListTopicController;
use App\Http\Controllers\Admin\Topics\CreateTopicController;
use App\Http\Controllers\Admin\Topics\StoreTopicController;
use App\Http\Controllers\Admin\Topics\EditTopicController as TopicEditController;
use App\Http\Controllers\Admin\Topics\UpdateTopicController as TopicUpdateController;
use App\Http\Controllers\Admin\Topics\AdminTopicController;
use App\Http\Controllers\Admin\Settings\PageSettingController;
use App\Http\Controllers\Admin\Settings\UpdateSettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Tất cả các route admin sử dụng prefix '/admin' và middleware 'admin'
| để đảm bảo chỉ user có quyền admin mới truy cập được
|
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.report');

    // Question Management
    Route::get('questions', [ListQuestionController::class, 'index'])->name('questions.index');
    Route::get('questions/create', [CreateQuestionController::class, 'create'])->name('questions.create');
    Route::post('questions', [StoreQuestionController::class, 'store'])->name('questions.store');
    Route::get('questions/{question}/edit', [EditQuestionController::class, 'edit'])->name('questions.edit');
    Route::put('questions/{question}', [UpdateQuestionController::class, 'update'])->name('questions.update');
    Route::delete('questions/{question}', [DeleteQuestionController::class, 'destroy'])->name('questions.destroy');
    Route::post('questions/bulk-delete', [DeleteQuestionController::class, 'bulkDelete'])->name('questions.bulk-delete');
    Route::post('questions/{question}/duplicate', [ListQuestionController::class, 'duplicate'])->name('questions.duplicate');

    // Question Type Specific Routes
    Route::get('questions/create/matched_group', [MatchedGroupQuestionController::class, 'create'])->name('questions.create.matched_group');
    Route::post('questions/matched_group', [MatchedGroupQuestionController::class, 'store'])->name('questions.store.matched_group');
    Route::get('questions/{question}/edit/matched_group', [MatchedGroupQuestionController::class, 'edit'])->name('questions.edit.matched_group');
    Route::put('questions/{question}/matched_group', [MatchedGroupQuestionController::class, 'update'])->name('questions.update.matched_group');

    // Subject Management
    // Custom controllers for list/create/edit/update
    Route::get('subjects', [ListSubjectController::class, 'index'])->name('subjects.index');
    Route::get('subjects/create', [CreateSubjectController::class, 'create'])->name('subjects.create');
    Route::post('subjects', [StoreSubjectController::class, 'store'])->name('subjects.store');
    Route::get('subjects/{subject}/edit', [SubjectEditController::class, 'edit'])->name('subjects.edit');
    Route::put('subjects/{subject}', [SubjectUpdateController::class, 'update'])->name('subjects.update');
    // Keep show/destroy/duplicate on AdminSubjectController
    Route::get('subjects/{subject}', [AdminSubjectController::class, 'show'])->name('subjects.show');
    Route::delete('subjects/{subject}', [AdminSubjectController::class, 'destroy'])->name('subjects.destroy');
    Route::post('subjects/bulk-delete', [ListSubjectController::class, 'bulkDelete'])->name('subjects.bulk-delete');
    Route::post('subjects/{subject}/duplicate', [ListSubjectController::class, 'duplicate'])->name('subjects.duplicate');

    // Topic Management
    // Custom controllers for list/create/edit/update
    Route::get('topics', [ListTopicController::class, 'index'])->name('topics.index');
    Route::get('topics/create', [CreateTopicController::class, 'create'])->name('topics.create');
    Route::post('topics', [StoreTopicController::class, 'store'])->name('topics.store');
    Route::get('topics/{topic}/edit', [TopicEditController::class, 'edit'])->name('topics.edit');
    Route::put('topics/{topic}', [TopicUpdateController::class, 'update'])->name('topics.update');
    // Keep show/destroy/duplicate on AdminTopicController
    Route::get('topics/{topic}', [AdminTopicController::class, 'show'])->name('topics.show');
    Route::delete('topics/{topic}', [AdminTopicController::class, 'destroy'])->name('topics.destroy');
    Route::post('topics/bulk-delete', [ListTopicController::class, 'bulkDelete'])->name('topics.bulk-delete');
    Route::post('topics/{topic}/duplicate', [ListTopicController::class, 'duplicate'])->name('topics.duplicate');

    // Quiz Management
    // Custom controllers for list/create/edit/update
    Route::get('quizzes', [ListQuizController::class, 'index'])->name('quizzes.index');
    Route::get('quizzes/create', [CreateQuizController::class, 'create'])->name('quizzes.create');
    Route::post('quizzes', [StoreQuizController::class, 'store'])->name('quizzes.store');
    Route::get('quizzes/{quiz}/edit', [QuizEditController::class, 'edit'])->name('quizzes.edit');
    Route::put('quizzes/{quiz}', [QuizUpdateController::class, 'update'])->name('quizzes.update');
    // Keep show/destroy/duplicate/publish on AdminQuizController
    Route::get('quizzes/{quiz}', [AdminQuizController::class, 'show'])->name('quizzes.show');
    Route::delete('quizzes/{quiz}', [AdminQuizController::class, 'destroy'])->name('quizzes.destroy');
    Route::post('quizzes/{quiz}/duplicate', [AdminQuizController::class, 'duplicate'])->name('quizzes.duplicate');
    Route::post('quizzes/{quiz}/publish', [AdminQuizController::class, 'publish'])->name('quizzes.publish');
    Route::post('quizzes/{quiz}/unpublish', [AdminQuizController::class, 'unpublish'])->name('quizzes.unpublish');

    // User Management
    Route::resource('users', UserController::class);
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    // Exam Results Management
    Route::get('exam-results', [HistoryOfExamController::class, 'index'])->name('exam-results.index');
    Route::get('exam-results/{attempt}', [HistoryOfExamController::class, 'show'])->name('exam-results.show');
    Route::delete('exam-results/{attempt}', [HistoryOfExamController::class, 'destroy'])->name('exam-results.destroy');
    Route::post('exam-results/bulk-delete', [HistoryOfExamController::class, 'bulkDelete'])->name('exam-results.bulk-delete');
    Route::post('exam-results/export', [HistoryOfExamController::class, 'export'])->name('exam-results.export');

    // Quiz Attempts & Results (Legacy - redirect to exam-results)
    Route::get('quiz-attempts', [HistoryOfExamController::class, 'index'])->name('quiz-attempts.index');
    Route::get('quiz-attempts/{attempt}', [HistoryOfExamController::class, 'show'])->name('quiz-attempts.show');
    Route::delete('quiz-attempts/{attempt}', [HistoryOfExamController::class, 'destroy'])->name('quiz-attempts.destroy');

    // System Settings
    Route::get('settings', [PageSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [UpdateSettingController::class, 'update'])->name('settings.update');

    // System Logs
    Route::get('logs', [AdminSettingController::class, 'logs'])->name('logs');
    Route::post('logs/clear', [AdminSettingController::class, 'clearLogs'])->name('logs.clear');

    // Media Upload
    Route::post('media/upload-image', [\App\Http\Controllers\Admin\Media\UploadController::class, 'uploadImage'])->name('media.upload-image');
});
