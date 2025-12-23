<?php

use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('profiles.index');
});

Route::resource('profiles', ProfileController::class);
