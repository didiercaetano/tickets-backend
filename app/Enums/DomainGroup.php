<?php

namespace App\Enums;

enum DomainGroup: int
{
    case ADJUNTO = 1;
    case ESTADO_SESION = 2;
    case ESTADO_TICKET = 3;
    case TIPO_MULTIMEDIA = 4;

    public function label(): string
    {
        return match ($this) {
            self::ADJUNTO => 'Tipo:Adjunto',
            self::ESTADO_SESION => 'Estado:Sesión',
            self::ESTADO_TICKET => 'Estado:Ficha',
            self::TIPO_MULTIMEDIA => 'Tipo:Multimedia',
        };
    }
}
