<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\BatchController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("file")->name('file.')->group(function () {
    Route::get('/upload', [LinkController::class, 'index'])->name('index');
    Route::post('/upload', [LinkController::class, 'upload'])->name('upload');
});

Route::get('/answers', [PostController::class, 'index'])->name('answers');

// Pour visualiser la progression

Route::get('/batch/{id}', [BatchController::class, 'status'])
->where('id', '[A-Za-z0-9\-]+')
->name('batch.status');

Route::get('/batch/{id}/progress', [BatchController::class, 'showProgress'])
    ->where('id', '[A-Za-z0-9\-]+')
    ->name('batch.progress');