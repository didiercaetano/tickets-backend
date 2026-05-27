<?php

use App\Http\Controllers\Admin\SucursalController;
use Illuminate\Support\Facades\Route;

Route::prefix('sucursales')
    ->name('sucursal.')
    ->controller(SucursalController::class)
    ->group(function () {
        /**
         * Api
         */
        Route::get('dominio', 'domain')->name('domain');
        // Route::apiResource('/', ServiceController::class)->parameters(['' => 'item']);
    });
