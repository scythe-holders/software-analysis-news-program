<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('khabarrasan_prototype');
})->name('home');