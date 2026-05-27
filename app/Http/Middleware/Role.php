<?php

namespace App\Http\Middleware;

use App\Core\Auth\JWT;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Role
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!app()->environment('testing') && Auth::check()) {
            $payload = JWT::decodeJwtPayload(user()->acceso->mre_jwt_token);

            user()->syncPermissions($payload['role']);
        }

        return $next($request);
    }
}
