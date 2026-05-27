<?php

namespace App\Exceptions\Commun;

use Exception;
use Illuminate\Validation\ValidationException;

class MailException extends Exception
{
    function render()
    {
        throw ValidationException::withMessages([
            'correo_electronico' => 'No pudo enviarse el correo electrónico de manera exitosa.'
        ]);
    }
}
