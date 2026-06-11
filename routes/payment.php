<?php

use App\Http\Controllers\GamePaymentController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

/*
| SePay redirect pages after Payment Gateway checkout (success_url / error_url / cancel_url).
| Webhooks: routes/api.php → /api/webhooks/sepay, /api/payment/ipn
| Game payment (session + auth): /api/games/.../access, POST /api/orders/checkout, GET /api/orders/.../status
*/

Route::view('/payments/success', 'payments.success')->name('payments.success');
Route::view('/payments/error', 'payments.error')->name('payments.error');
Route::view('/payments/cancel', 'payments.cancel')->name('payments.cancel');
Route::redirect('/payment/success', '/payments/success', 301);
Route::redirect('/payment/error', '/payments/error', 301);
Route::redirect('/payment/cancel', '/payments/cancel', 301);

Route::middleware('auth')->prefix('api')->group(function () {
    Route::post('/orders/checkout', [OrderController::class, 'checkout'])
        ->name('api.orders.checkout');

    Route::get('/games/{game:slug}/access', [GamePaymentController::class, 'access'])
        ->name('api.games.access');

    Route::get('/orders/{order}/status', [OrderController::class, 'status'])
        ->name('api.orders.status');
});

