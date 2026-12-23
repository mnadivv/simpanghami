<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
    
});

require __DIR__.'/simpanghami.php';
require __DIR__.'/detective.php';
// SIMPANGHAMI Tahap 11
require_once __DIR__.'/tantangan11.php';

// SIMPANGHAMI Tahap 12
require_once __DIR__.'/analitik12.php';

// SIMPANGHAMI Tahap 13
require_once __DIR__.'/konten13.php';
