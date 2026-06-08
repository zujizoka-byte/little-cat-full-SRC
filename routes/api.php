<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\SePayWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/courses', [CourseController::class, 'index'])->name('api.courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('api.courses.show');

// SePay: no CSRF (api middleware). Configure full URL in dashboard: {APP_URL}/api/...
Route::post('/webhooks/sepay', [SePayWebhookController::class, 'handle'])->name('webhooks.sepay');
Route::post('/payment/ipn', [SePayWebhookController::class, 'ipn'])->name('payments.sepay.ipn');
