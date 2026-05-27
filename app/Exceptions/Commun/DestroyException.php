<?php

namespace App\Exceptions\Admin;

use Exception;
use Illuminate\Validation\ValidationException;

class DestroyException extends Exception
{
    function render()
    {
        throw ValidationException::withMessages([
            'eliminacion' => 'No es posible eliminar un registro que tiene registros dependientes en sus relaciones.'
        ]);
    }
}
