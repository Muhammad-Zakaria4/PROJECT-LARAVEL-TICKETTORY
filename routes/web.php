<?php

use Illuminate\Support\Facades\Route;
use Filament\Facades\Filament;

// Arahkan /login ke halaman login Filament
Route::get('/login', function () {
    return redirect(Filament::getLoginUrl());
})->name('login');

// Arahkan halaman utama ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});