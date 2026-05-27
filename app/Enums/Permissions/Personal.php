<?php

namespace App\Enums\Permissions;

enum Personal: string
{
    case PERSONAL = 'personal';

    public function label(): string
    {
        return match ($this) {
            self::PERSONAL => 'Personal',
        };
    }
}
