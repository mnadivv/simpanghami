<?php

use App\Http\Controllers\Konten13Controller;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin/konten')->name('konten13.')->group(function () {
    Route::get('/', [Konten13Controller::class, 'index'])->name('index');
    Route::get('/{kind}/{id}', [Konten13Controller::class, 'edit'])->whereNumber('id')->name('edit');
    Route::post('/{kind}/{id}', [Konten13Controller::class, 'save'])->whereNumber('id')->name('save');
    Route::post('/{kind}/{id}/pulihkan/{revision}', [Konten13Controller::class, 'restore'])
        ->whereNumber('id')->whereNumber('revision')->name('restore');
});
