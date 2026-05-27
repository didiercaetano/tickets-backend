<?php

namespace App\Exceptions\Auth;

use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class AccessVerifyException extends Exception
{
    function render(Request $request)
    {
        throw ValidationException::withMessages([
            'accesso' => 'El acceso fue denegado explícitamente para el usuario.'
        ])->status(Response::HTTP_UNAUTHORIZED);
    }
}
