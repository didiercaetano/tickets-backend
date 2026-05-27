<?php

namespace App\Exceptions\Commun;

use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class NotFoundException extends Exception
{
    function render(Request $request)
    {
        return ValidationException::withMessages([
            'not-found' => 'El recurso solicitado no fue encontrado.'
        ]);
    }
}
