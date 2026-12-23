<?php

use App\Http\Controllers\DetectiveGameController;
use Illuminate\Support\Facades\Route;

Route::get('/game-simulasi', [DetectiveGameController::class, 'index'])
    ->name('game-simulasi');

Route::post('/game-simulasi/{case}/result', [DetectiveGameController::class, 'storeResult'])
    ->name('game-simulasi.result');