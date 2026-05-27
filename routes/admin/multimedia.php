<?php

use App\Http\Controllers\Admin\MultimediaController;
use Illuminate\Support\Facades\Route;

Route::prefix('multimedias')
    ->name('multimedia.')
    ->controller(MultimediaController::class)
    ->group(function () {
        /**
         * Api
         */
        Route::get('actual', 'current')->name('current');
        Route::apiResource('/', MultimediaController::class)->parameters(['' => 'item']);
    });
