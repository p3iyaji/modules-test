<?php

use Illuminate\Support\Facades\Route;


Route::name('library.')
    ->prefix('library')
    ->middleware(['auth', 'verified'])
    ->group(function () {
        Route::resource('books', \Modules\Library\Http\Controllers\BookController::class);
        Route::resource('loans', \Modules\Library\Http\Controllers\LoanController::class);
    });
