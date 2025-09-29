<?php

use App\Http\Controllers\Auth\RegisterPageController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizResultController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->middleware('demo.auth')->name('dashboard');

// Registration routes
Route::get('/register', [RegisterPageController::class, 'show'])->name('register');
Route::post('/register', [RegisterPageController::class, 'register'])->name('register.submit');

Route::middleware('demo.auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Quiz routes
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quizzes.start');
    Route::post('/quizzes/{quiz}/submit', [QuizController::class, 'submit'])->name('quizzes.submit');

    // Quiz results routes
    Route::get('/quiz-results', [QuizResultController::class, 'index'])->name('quiz.results.index');
    Route::get('/quiz-results/{attempt}', [QuizResultController::class, 'show'])->name('quiz.results.show');
    Route::get('/quiz-statistics', [QuizResultController::class, 'statistics'])->name('quiz.statistics');
    Route::get('/quiz-results/{attempt}/detailed', [QuizResultController::class, 'detailedResults'])->name('quiz.results.detailed');
});

require __DIR__.'/auth.php';

// Admin routes
require __DIR__.'/admin.php';
