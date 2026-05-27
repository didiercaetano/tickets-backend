<?php

use App\Models\Commun\User;
use Illuminate\Support\Facades\Auth;

if (!function_exists('user')) {
    function user($guard = null): User
    {
        return Auth::guard($guard)->user();
    }
}
