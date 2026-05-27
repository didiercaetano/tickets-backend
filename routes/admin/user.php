<?php

use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('usuarios')
    ->name('user.')
    ->controller(UserController::class)
    ->group(function () {
        /**
         * Api
         */
        Route::get('{item}/editar', 'edit')->name('edit');
        Route::apiResource('/', UserController::class)->parameters(['' => 'item']);
    });
