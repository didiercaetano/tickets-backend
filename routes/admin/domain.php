<?php

use App\Http\Controllers\Admin\DomainController;
use Illuminate\Support\Facades\Route;

Route::prefix('dominios')->name('dominio.')->group(function () {
    Route::apiResource('', DomainController::class)
        ->only(['index'])
        ->parameters(['' => 'dominio']);
});
