
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

// Halaman utama
Route::get('/', function () {
    return view('quiz.home');
})->name('home');

// Halaman kuis
Route::get('/kuis', [QuizController::class, 'index'])
    ->name('quiz.index');

// Proses jawaban
Route::post('/kuis/hasil', [QuizController::class, 'submit'])
    ->name('quiz.submit');
