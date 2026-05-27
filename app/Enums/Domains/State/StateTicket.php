<?php

namespace App\Enums\Domains\State;

enum StateTicket: int
{
    case REGISTRADO = 3;
    case EN_ATENCION = 4;
    case FINALIZADO = 5;

    function label(): string
    {
        return match ($this) {
            self::REGISTRADO => 'Registrado',
            self::EN_ATENCION => 'En Atención',
            self::FINALIZADO => 'Finalizado',
        };
    }
}
