<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\MeController;
use App\Http\Controllers\Auth\RoleController;
use App\Http\Controllers\Auth\SignOutController;

Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('me', MeController::class)->name('me');
    Route::post('sign-out', [SignOutController::class, 'signOut'])->name('signOut');
    Route::get('roles', [RoleController::class, 'index'])->name('roles');
});
