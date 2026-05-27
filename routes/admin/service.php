<?php

use App\Http\Controllers\Admin\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('servicios')
    ->name('service.')
    ->controller(ServiceController::class)
    ->group(function () {
        /**
         * Api
         */
        Route::get('dominio', 'domain')->name('domain');
        Route::apiResource('/', ServiceController::class)->parameters(['' => 'item']);
    });
