<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\SePayWebhookController;
use Illuminate\Support\Facades\Route;

// Auth
Route::post('/auth/login', [AuthController::class, 'login'])->name('api.auth.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('api.auth.logout');
    Route::get('/auth/me', [AuthController::class, 'me'])->name('api.auth.me');
    // Courses
    Route::get('/courses', [CourseController::class, 'index'])->name('api.courses.index');
    Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('api.courses.show');
});

// SePay: no CSRF (api middleware). Configure full URL in dashboard: {APP_URL}/api/...
Route::post('/webhooks/sepay', [SePayWebhookController::class, 'handle'])->name('webhooks.sepay');
Route::post('/payment/ipn', [SePayWebhookController::class, 'ipn'])->name('payments.sepay.ipn');
