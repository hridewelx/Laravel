<?php

use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return redirect()->route('register');
});

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
