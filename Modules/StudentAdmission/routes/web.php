<?php

use Illuminate\Support\Facades\Route;


Route::name('studentadmission.')
    ->prefix('studentadmission')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Route::resource('applications', \Modules\StudentAdmission\Http\Controllers\ApplicationController::class);
        Route::resource('students', \Modules\StudentAdmission\Http\Controllers\StudentController::class);
        Route::resource('courses', \Modules\StudentAdmission\Http\Controllers\CourseController::class);
    });
