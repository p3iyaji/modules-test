<?php

use Illuminate\Support\Facades\Route;

Route::name('exams.')
    ->prefix('exams')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Route::resource('exams', \Modules\Exams\Http\Controllers\ExamController::class);
        Route::resource('grades', \Modules\Exams\Http\Controllers\GradeController::class);
    });
