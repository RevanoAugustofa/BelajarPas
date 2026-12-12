<?php

use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landingpage');
});

Route::get('/landingpage', function () {
    return view('landingpage');
});

Route::get('/kuis', [QuizController::class, 'index'])->name('quiz.index');
Route::post('/kuis', [QuizController::class, 'submit'])->name('quiz.submit');
