<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Simple auth routes for now
Route::get('login', function () {
    return Inertia::render('Auth/Login');
})->name('login');

Route::get('register', function () {
    return Inertia::render('Auth/Register');
})->name('register');
