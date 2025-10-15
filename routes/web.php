<?php

use Illuminate\Support\Facades\Route;
use Filament\Facades\Filament;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini kamu dapat mendefinisikan semua route web aplikasi kamu.
| Secara default, root (/) akan diarahkan ke halaman login Filament.
|
*/

Route::get('/login', function () {
    return redirect(Filament::getLoginUrl());
})->name('login');

Route::get('/', function () {
    return redirect()->route('login');
});