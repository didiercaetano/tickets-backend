<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SignInRequest;
use App\Services\Auth\SignInService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SignInController extends Controller
{
    public function __construct(public SignInService $signInService)
    {
    }

    function signIn(SignInRequest $request)
    {
        $user = $this->signInService->signIn($request);
        $api_key = $user->accesos()->latest('inicio_sesion_el')->first()->mre_jwt_token;
        $token = $user->createToken($request->input('a'), ['app'])->plainTextToken;

        return response(compact('token', 'api_key'));
    }
}
