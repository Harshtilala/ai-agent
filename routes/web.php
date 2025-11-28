<?php

use App\Http\Controllers\GeminiController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/gemini', [GeminiController::class, 'showForm'])->name('gemini.form');
Route::post('/gemini', [GeminiController::class, 'generate'])->name('gemini.generate');
