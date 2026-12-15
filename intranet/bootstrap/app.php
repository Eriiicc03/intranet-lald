<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // En el servidor (Coolify) la app va detrás de un proxy que pone el HTTPS.
        // Confiar en el proxy hace que asset() y route() generen URLs https://
        // (si no, el navegador bloquea el CSS por "contenido mixto").
        $middleware->trustProxies(at: '*');

        // Alias para comprobar el rol en las rutas: ->middleware('role:medic')
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        // Si alguien sin sesión entra en una página privada, lo mandamos al login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Si alguien con sesión entra en el login, lo mandamos a su página de inicio
        $middleware->redirectUsersTo(fn () => route('app'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
