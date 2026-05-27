<?php

namespace App\Services\Auth;

use App\Core\Auth\JWT;
use App\Exceptions\Auth\TokenRecaptchaException;
use App\Exceptions\Auth\TokenException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\UnauthorizedException;
use Symfony\Component\HttpFoundation\Response;

class TokenService
{
    protected string|null $mreAuthUrl;
    protected string|null $googleUrl;

    function __construct()
    {
        $this->mreAuthUrl = config('services.mre.auth.url');
        $this->googleUrl = config('google.recaptcha.url');
    }

    private function credentials()
    {
        return [
            "a" => request()->get('a'),
            "b" => request()->get('b'),
            "c" => request()->get('c'),
            "d" => request()->header('X-Forwarded-For') . '-' . request()->get('d'),
            "e" => request()->get('e'),
        ];
    }

    function requestTokenMre()
    {
        $token = Http::withoutVerifying()
            ->post("{$this->mreAuthUrl}/token", $this->credentials())
            ->throw(fn() => throw new TokenException())
            ->json()['token'];

        if (!$token)
            return new TokenException();


        return $token;
    }

    function getTokenMrePayload(string|null $token)
    {
        return JWT::decodeJwtPayload($token);
    }

    function verifyTokenMre(string $token)
    {
        return Http::withoutVerifying()
            ->post("{$this->mreAuthUrl}/token/verificar", ['token' => $token])
            ->throw(fn() => throw new TokenException())
            ->json()['tipoRespuesta'] == 'Exito';
    }

    function verifyReCaptcha()
    {
        if (app()->environment('testing'))
            return true;

        $response = Http::withoutVerifying()
            ->asForm()
            ->post("{$this->googleUrl}/siteverify", [
                'secret' => config('google.secret'),
                'response' => request()->get('e')
            ])
            ->throw(fn() => throw new TokenRecaptchaException())
            ->object();

        return $response->success == 1 && $response->score > 0.7;
    }
}
