<?php

use App\Http\Controllers\Admin\BoxController;
use Illuminate\Support\Facades\Route;

Route::prefix('ventanillas')
    ->name('box.')
    ->controller(BoxController::class)
    ->group(function () {
        /**
         * Api
         */
        Route::get('dominio', 'domain')->name('domain');
        // Route::apiResource('/', BoxController::class)->parameters(['' => 'item']);
    });
