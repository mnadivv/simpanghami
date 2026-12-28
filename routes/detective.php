<?php

use App\Http\Controllers\DetectiveGameController;
use Illuminate\Support\Facades\Route;

Route::get('/game-simulasi', [DetectiveGameController::class, 'index'])
    ->middleware('game.access')
    ->name('game-simulasi');

Route::get('/game-simulasi/data', [DetectiveGameController::class, 'data'])
    ->name('game-simulasi.data');

Route::post('/game-simulasi/{case}/result', [DetectiveGameController::class, 'storeResult'])
    ->name('game-simulasi.result');
