<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LinkController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix("file")->name('file.')->group(function () {
    Route::get('/upload', [LinkController::class, 'index'])->name('index');
    Route::post('/upload', [LinkController::class, 'upload'])->name('upload');
});