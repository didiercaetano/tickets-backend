<?php

namespace App\Enums\Permissions;

enum SuperAdmin: string
{
    case SUPER_ADMIN = 'FICHAS - SUPERADMIN';

    public function label(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Administrador',
        };
    }
}
