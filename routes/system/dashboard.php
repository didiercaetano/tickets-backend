<?php

use App\Http\Controllers\Auth\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('roles', [RoleController::class, 'index'])->name('roles');
});

