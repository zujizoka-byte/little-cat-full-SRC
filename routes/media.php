<?php

use App\Http\Controllers\Admin\Media\ListMediaController;
use App\Http\Controllers\Admin\Media\UploadController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Media Routes
|--------------------------------------------------------------------------
*/

Route::prefix('media-file')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Media List
    Route::get('list', [ListMediaController::class, 'index'])->name('media.list');
    // Media Upload
    Route::post('upload-image', [UploadController::class, 'uploadImage'])->name('media.upload-image');
});

