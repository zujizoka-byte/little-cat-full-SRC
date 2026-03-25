<?php

use App\Http\Controllers\Community\CommunityQuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizResultController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/auth.php';
// Admin routes
require __DIR__ . '/admin.php';
// Media routes
require __DIR__ . '/media.php';

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [App\Http\Controllers\Auth\ProfileController::class, 'show'])->name('profile.show');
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

    // Bank question˙z≥÷≥¨∆…÷µ√/
    Route::get('/bank-questions', [CommunityQuestionController::class, 'index'])->name('bank-questions.index');
    Route::get('/bank-questions/create', [CommunityQuestionController::class, 'create'])->name('bank-questions.create');
    Route::get('/bank-questions/{question}/edit', [CommunityQuestionController::class, 'edit'])->name('bank-questions.edit');
    Route::post('/bank-questions', [CommunityQuestionController::class, 'store'])->name('bank-questions.store');
    Route::put('/bank-questions/{question}', [CommunityQuestionController::class, 'update'])->name('bank-questions.update');
    Route::get('/test-question/{question}', [CommunityQuestionController::class, 'test'])->name('bank-questions.test');
});
