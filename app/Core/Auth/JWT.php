<?php

namespace App\Core\Auth;

use App\Exceptions\Auth\TokenException;

class JWT
{
    static function decodeJwtPayload($token)
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) throw new TokenException();

        $payload = $parts[1];
        $payload = str_replace(['-', '_'], ['+', '/'], $payload);
        $payload = base64_decode($payload);

        if ($payload === false) throw new TokenException();

        return json_decode($payload, true);
    }
}
