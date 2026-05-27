<?php

namespace App\Services\Commun;

use App\Exceptions\Commun\NotFoundException;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Http;

class RrhhService
{
    protected string $rrhhInteropUrl;
    protected string $rrhhInteropApp;
    protected string $rrhhInteropApiKey;
    protected string $rrhhHighestAuthorityApp;
    protected string $rrhhHighestAuthorityApiKey;
    protected string $rrhhPersonApp;
    protected string $rrhhPersonApiKey;

    function __construct()
    {
        $this->rrhhInteropUrl = config('mre.rrhh.interop.url');
        $this->rrhhInteropApp = config('mre.rrhh.interop.app');
        $this->rrhhInteropApiKey = config('mre.rrhh.interop.secret');

        $this->rrhhHighestAuthorityApp = config('mre.rrhh.highest_authority.app');
        $this->rrhhHighestAuthorityApiKey = config('mre.rrhh.highest_authority.secret');

        $this->rrhhPersonApp = config('mre.rrhh.person.app');
        $this->rrhhPersonApiKey = config('mre.rrhh.person.secret');
    }

    function getPersonById(int $id)
    {
        return Http::withoutVerifying()
            ->withHeaders([
                'RREE-ApiKey' => $this->rrhhPersonApiKey,
                'RREE-Aplicacion' => $this->rrhhPersonApp,
            ])
            ->get("{$this->rrhhInteropUrl}/personas/{$id}")
            ->throw(fn() => throw new NotFoundException())
            ->json()['objeto'];
    }

    function getPersonByPortalCode(int $portalCode)
    {
        return Http::withoutVerifying()
            ->withHeaders([
                'RREE-ApiKey' => $this->rrhhInteropApiKey,
                'RREE-Aplicacion' => $this->rrhhInteropApp,
            ])
            ->get("{$this->rrhhInteropUrl}/personas/autenticacion/{$portalCode}")
            ->throw(fn() => throw new NotFoundException())
            ->json()['objeto'];
    }

    function getHighestAuthorityByUniOrgId(int $uniOrgId)
    {
        return Http::withoutVerifying()
            ->withHeaders([
                'RREE-ApiKey' => $this->rrhhHighestAuthorityApiKey,
                'RREE-Aplicacion' => $this->rrhhHighestAuthorityApp,
            ])
            ->get("{$this->rrhhInteropUrl}/personas/ObtenerMaxAutoridadPorUniOrganizacional/{$uniOrgId}")
            ->throw(fn() => throw new NotFoundException())
            ->json()['objeto'];
    }
}
