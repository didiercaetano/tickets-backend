<?php

namespace App\Enums\Permissions;

enum Query: string
{
    case CONSULTA = 'consulta';

    public function label(): string
    {
        return match ($this) {
            self::CONSULTA => 'Consulta',
        };
    }
}
