<?php

namespace App\Enums\Domains\Type;

enum TypeMultimedia: int
{
    case IMAGEN = 6;
    case VIDEO = 7;

    function label(): string
    {
        return match ($this) {
            self::IMAGEN => 'Imagen',
            self::VIDEO => 'Video',
        };
    }
}
