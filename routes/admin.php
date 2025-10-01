<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminQuestionController;
use App\Http\Controllers\Admin\Questions\ListQuestionController;
use App\Http\Controllers\Admin\Questions\CreateQuestionController;
use App\Http\Controllers\Admin\Questions\StoreQuestionController;
use App\Http\Controllers\Admin\Questions\EditQuestionController;
use App\Http\Controllers\Admin\Questions\UpdateQuestionController;
use App\Http\Controllers\Admin\AdminSubjectController;
use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Admin\Quizs\ListQuizController;
use App\Http\Controllers\Admin\Quizs\CreateQuizController;
use App\Http\Controllers\Admin\Quizs\StoreQuizController;
use App\Http\Controllers\Admin\Quizs\EditQuizController as QuizEditController;
use App\Http\Controllers\Admin\Quizs\UpdateQuizController as QuizUpdateController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminQuizAttemptController;
use App\Http\Controllers\Admin\AdminSettingController;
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
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Question Management
    Route::get('questions', [ListQuestionController::class, 'index'])->name('questions.index');
    Route::get('questions/create', [CreateQuestionController::class, 'create'])->name('questions.create');
    Route::post('questions', [StoreQuestionController::class, 'store'])->name('questions.store');
    Route::get('questions/{question}/edit', [EditQuestionController::class, 'edit'])->name('questions.edit');
    Route::put('questions/{question}', [UpdateQuestionController::class, 'update'])->name('questions.update');
    Route::post('questions/bulk-delete', [ListQuestionController::class, 'bulkDelete'])->name('questions.bulk-delete');
    Route::post('questions/{question}/duplicate', [ListQuestionController::class, 'duplicate'])->name('questions.duplicate');

    // Subject Management
    Route::resource('subjects', AdminSubjectController::class);
    Route::post('subjects/bulk-delete', [AdminSubjectController::class, 'bulkDelete'])->name('subjects.bulk-delete');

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
    Route::resource('users', AdminUserController::class);
    Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('users/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset-password');

    // Quiz Attempts & Results
    Route::get('quiz-attempts', [AdminQuizAttemptController::class, 'index'])->name('quiz-attempts.index');
    Route::get('quiz-attempts/{attempt}', [AdminQuizAttemptController::class, 'show'])->name('quiz-attempts.show');
    Route::delete('quiz-attempts/{attempt}', [AdminQuizAttemptController::class, 'destroy'])->name('quiz-attempts.destroy');

    // System Settings
    Route::get('settings', [AdminSettingController::class, 'index'])->name('settings');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');

    // System Logs
    Route::get('logs', [AdminSettingController::class, 'logs'])->name('logs');
    Route::post('logs/clear', [AdminSettingController::class, 'clearLogs'])->name('logs.clear');
});
