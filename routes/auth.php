<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\SignInController;

/**
 * Auth
 */
Route::post('token', [SignInController::class, 'signIn'])->name('sign-in');
