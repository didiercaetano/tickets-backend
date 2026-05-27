<?php

namespace App\Services\Auth;

use App\Enums\Permissions\Autorizador;
use App\Services\Commun\RrhhService;
use Illuminate\Support\Facades\Http;

class MeService
{
    function me()
    {
        return response([
            'abilities' => user()->getPermissionNames()->toArray(),
        ]);
    }
}
