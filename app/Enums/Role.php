<?php

namespace App\Enums;

enum Role: string
{
    case PERSONAL = 'Personal';
    case SUPER_ADMIN = 'FICHAS - SUPERADMIN';
    case ADMIN = 'FICHAS - ADMIN';
    case CONSULTA = 'consulta';
    public function label(): string
    {
        return match ($this) {
            self::PERSONAL => 'Personal',
            self::SUPER_ADMIN => 'Super Administrador',
            self::ADMIN => 'Administrador',
            self::CONSULTA => 'Consulta',
        };
    }
}
