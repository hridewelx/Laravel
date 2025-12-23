<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdmissionSlipController;

Route::redirect('/', '/students');

Route::resource('students', StudentController::class);

Route::prefix('admission-slip')->group(function () {
    Route::get('{student}/view', [AdmissionSlipController::class, 'view'])->name('admission-slip.view');
    Route::get('{student}/download', [AdmissionSlipController::class, 'downloadPdf'])->name('admission-slip.download');
    Route::get('{student}/print', [AdmissionSlipController::class, 'print'])->name('admission-slip.print');
});
