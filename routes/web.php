<?php

use App\Http\Controllers\FestivalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FestivalController::class, 'index'])->name('home');
Route::get('/lineup/{slug}', [FestivalController::class, 'act'])->name('act');
