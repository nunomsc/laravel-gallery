<?php

use App\Http\Controllers\MediaController;

Route::get('/media/upload', [MediaController::class, 'create'])->name('media.upload');
Route::post('/media/upload', [MediaController::class, 'store']);

