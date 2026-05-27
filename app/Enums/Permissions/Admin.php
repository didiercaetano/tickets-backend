<?php

namespace App\Enums\Permissions;

enum Admin: string
{
    case ADMIN = 'FICHAS - ADMIN';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Super Administrador',
        };
    }
}
