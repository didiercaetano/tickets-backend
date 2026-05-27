<?php

use App\Http\Controllers\Admin\Example\ExampleAttachedController;
use App\Http\Controllers\Admin\Example\ExampleController;
use Illuminate\Support\Facades\Route;

Route::prefix('example')
    ->name('example.')
    ->group(function () {
        /**
         * Api
         */
        Route::apiResource('/', ExampleController::class)->parameters(['' => 'example']);
        /**
         * Attached
         */
        Route::prefix('{example}/adjuntos')
            ->controller(ExampleAttachedController::class)
            ->name('adjuntos.')
            ->group(function () {
                Route::post('archivo', 'archive')->name('archive');
                Route::post('correspondencia', 'correspondence')->name('correspondence');
            });

        Route::prefix('adjuntos')
            ->controller(ExampleAttachedController::class)
            ->name('adjuntos.')
            ->group(function () {
                Route::get('{attached}', 'show')->name('show');
                Route::delete('{attached}', 'destroy')->name('destroy');
            });
    });
