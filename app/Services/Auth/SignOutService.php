<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Http;

class SignOutService
{
    function signOut()
    {
        user()->tokens()->delete();

        user()->acceso()->first()->update(['mre_jwt_token' => null, 'cerro_sesion_el' => now()]);

        return response(status: 204);
    }
}
