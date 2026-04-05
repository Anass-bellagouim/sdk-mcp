<?php

use App\Http\Controllers\AiController;

Route::get('/ask', [AiController::class, 'showForm'])->name('ask.form');
Route::post('/ask', [AiController::class, 'submitForm'])->name('ask.submit');