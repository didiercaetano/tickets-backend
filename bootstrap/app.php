<?php

use App\Http\Middleware\Role;
use App\Http\Middleware\Token;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        channels: __DIR__ . '/../routes/channels.php',
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            /**
             * Auth
             */
            Route::middleware('api')
                ->name('auth.')
                ->prefix('autenticacion/api')
                ->group(base_path('routes/auth.php'));
            /**
             * Admin
             */
            Route::middleware(['api', 'auth:sanctum', 'token:app'])
                ->name('admin.')
                ->prefix('api')
                ->group(function () {
                    foreach (glob(base_path('routes/admin/*.php')) as $routeFile) {
                        require $routeFile;
                    }
                });
            /**
             * Sistemas
             */
            Route::middleware(['auth:system', 'token:system'])
                ->name('system.')
                ->prefix('sistemas/api')
                ->group(function () {
                    foreach (glob(base_path('routes/system/*.php')) as $routeFile) {
                        require $routeFile;
                    }
                });
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'roles' => Role::class,
            'token' => Token::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
