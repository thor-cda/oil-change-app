<?php

use App\Http\Controllers\OilCheckController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OilCheckController::class, 'index'])->name('home');

Route::post('/check', [OilCheckController::class, 'store'])->name('check.store');

Route::get('/result/{id}', [OilCheckController::class, 'show'])->name('check.result');