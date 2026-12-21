<?php

use App\Http\Controllers\SimpanghamiAuthController as Account;
use App\Http\Controllers\MisiController;
use App\Http\Controllers\AssessmentController;
use App\Http\Middleware\SimpanghamiRole;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'simpanghami.account', ['register' => false])->name('login');
    Route::view('/register', 'simpanghami.account', ['register' => true])->name('register');
    Route::post('/login', [Account::class, 'login'])->middleware('throttle:8,1');
    Route::post('/register', [Account::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [Account::class, 'dashboard'])->name('dashboard');
    Route::get('/mahasiswa', [MisiController::class, 'index'])
        ->middleware(SimpanghamiRole::class.':mahasiswa')->name('mahasiswa.dashboard');
    Route::view('/admin', 'simpanghami.dashboard', ['admin' => true])
        ->middleware(SimpanghamiRole::class.':admin')->name('admin.dashboard');
    Route::post('/logout', [Account::class, 'logout'])->name('logout');
});

Route::middleware(['auth', SimpanghamiRole::class.':mahasiswa'])->group(function () {
    Route::post('/misi/{mission}/mulai', [MisiController::class, 'start'])->name('misi.start');
    Route::get('/latihan/{id}', [MisiController::class, 'show'])->whereNumber('id')->name('misi.show');
    Route::post('/latihan/{id}', [MisiController::class, 'answer'])->whereNumber('id')->name('misi.answer');
    Route::get('/asesmen/laporan', [AssessmentController::class, 'report'])->name('asesmen.report');
    Route::get('/asesmen/{type}', [AssessmentController::class, 'show'])->whereIn('type', ['pre','post'])->name('asesmen.show');
    Route::post('/asesmen/{type}', [AssessmentController::class, 'save'])->whereIn('type', ['pre','post'])->name('asesmen.save');
});
