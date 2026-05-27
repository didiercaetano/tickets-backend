<?php

namespace App\Enums\Domains\Attached;

enum TypeAttached: int
{
    case ARCHIVO = 1;
    case CORRESPONDENCIA = 2;

    function label(): string
    {
        return match ($this) {
            self::ARCHIVO => 'Archivo',
            self::CORRESPONDENCIA => 'Correspondencia',
        };
    }
}
