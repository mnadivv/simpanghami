<?php

use App\Http\Controllers\Tantangan11Controller;
use Illuminate\Support\Facades\Route;

Route::post('/mahasiswa/tantangan-60/hasil', Tantangan11Controller::class)
    ->middleware(['auth', 'throttle:20,1'])
    ->name('tantangan11.store');
