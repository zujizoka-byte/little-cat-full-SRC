<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterPageController;
use App\Http\Controllers\Auth\ZaloAuthController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('login', [LoginController::class, 'show'])->name('login')->middleware('guest');
Route::post('login', [LoginController::class, 'login'])->name('login.submit');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Register routes
Route::get('register', [RegisterPageController::class, 'show'])->name('register')->middleware('guest');
Route::post('register', [RegisterPageController::class, 'register'])->name('register.submit');

// Zalo auth routes
Route::get('auth/zalo-auth/redirect', [ZaloAuthController::class, 'redirect'])->name('zalo-auth.redirect');
Route::get('auth/zalo-auth/callback', [ZaloAuthController::class, 'callback'])->name('zalo-auth.callback');
