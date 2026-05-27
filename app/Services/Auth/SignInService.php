<?php

namespace App\Services\Auth;

use App\Exceptions\Auth\AccessVerifyException;
use App\Http\Requests\Auth\SignInRequest;
use App\Models\Commun\User;
use App\Core\Auth\JWT;
use App\Services\Commun\RrhhService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;

class SignInService
{
    protected User|null $user;
    protected $tokenPayload;
    protected string|null $tokenMre;

    function __construct(public TokenService $tokenService, public RrhhService $rrhhService) {}

    function signIn(SignInRequest $request)
    {
        $this->requestTokenMre();

        $this->findUser();

        $this->verifyAccess();

        return $this->user;
    }

    private function verifyAccess()
    {
        if (
            !$this->user ||
            !$this->tokenMre ||
            !$this->user->activo ||
            !$this->tokenService->verifyTokenMre($this->tokenMre)
        ) {
            throw new AccessVerifyException();
        }

        $this->setAccess();

        $this->setRoles();
    }

    private function requestTokenMre()
    {
        $this->tokenMre = $this->tokenService->requestTokenMre();

        $this->tokenPayload = $this->tokenService->getTokenMrePayload($this->tokenMre);
    }

    private function findUser()
    {
        $user = $this->rrhhService->getPersonByPortalCode($this->tokenPayload['nameid']);
        $person = $this->rrhhService->getPersonById($user['id']);

        $user = User::firstWhere('pers_id', $person['id']);

        if ($user && !$user->usuario) {
            $user->update(['usuario' => $this->tokenPayload['unique_name']]);
        }

        $this->user = $user?->fresh();
    }

    private function setAccess()
    {
        $this->user->accesos()->create([
            'mre_jwt_token' => $this->tokenMre,
            'inicio_sesion_el' => now(),
        ]);
    }

    private function setRoles()
    {
        $payload = JWT::decodeJwtPayload($this->user->acceso->mre_jwt_token);

        $this->user->syncPermissions($payload['role']);
    }
}
