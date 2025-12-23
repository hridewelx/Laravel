<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductClientController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('products')->name('client.')->group(function () {
    Route::get('/', [ProductClientController::class, 'index'])->name('index');
    Route::get('/create', [ProductClientController::class, 'create'])->name('create');
    Route::get('/{id}/edit', [ProductClientController::class, 'edit'])->name('edit');
});
