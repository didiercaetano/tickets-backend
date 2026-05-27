<?php

namespace App\Exceptions\Commun;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class BinnacleException extends Exception
{
    function render(Request $request)
    {
        return ValidationException::withMessages([
            'bitacora' => 'No fue posible registrar la bitácora correctamente.'
        ]);
    }
}
