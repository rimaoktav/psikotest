<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiscTestController;
use App\Http\Controllers\ResultController;

// DISC Test Routes
Route::get('/', [DiscTestController::class, 'intro'])->name('disc.intro');
Route::get('/tes/{no?}', [DiscTestController::class, 'quiz'])->name('disc.quiz')->where('no', '[0-9]+');
Route::post('/submit', [DiscTestController::class, 'submit'])->name('disc.submit');
Route::get('/prev/{current}', [DiscTestController::class, 'prev'])->name('disc.prev');
Route::post('/reset', [DiscTestController::class, 'reset'])->name('disc.reset');
Route::get('/hasil', [ResultController::class, 'show'])->name('disc.result');
Route::get('/hasil/pdf', [ResultController::class, 'pdf'])->name('disc.pdf');
