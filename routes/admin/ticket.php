<?php

use App\Http\Controllers\Admin\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('fichas')
    ->name('ticket.')
    ->controller(TicketController::class)
    ->group(function () {
        /**
         * Api
         */
        Route::get('siguiente', 'next')->name('next');
        Route::get('pendientes', 'pending')->name('pending');
        Route::get('actual', 'current')->name('current');
        Route::get('{item}/volver-a-llamar', 'recall')->name('recall');
        Route::put('{item}/finalizar', 'finish')->name('finish');
        Route::apiResource('/', TicketController::class)->parameters(['' => 'item']);
    });
