<?php

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class TokenException extends Exception
{
    function render(Request $request)
    {
        throw ValidationException::withMessages([
            'acceso' => 'Hubo un error al momento de obtener o verificar el token.'
        ])->status(Response::HTTP_UNAUTHORIZED);
    }
}
