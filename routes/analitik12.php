<?php

use App\Http\Controllers\Analitik12Controller;
use Illuminate\Support\Facades\Route;

Route::get('/admin/analitik', Analitik12Controller::class)
    ->middleware('auth')->name('admin.analitik12');
