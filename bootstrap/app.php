<?php

use App\Http\Middleware\AutoLogoutInactiveSession;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckScope;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            AutoLogoutInactiveSession::class,
        ]);

        $middleware->alias([
            'CheckPermission' => CheckPermission::class,
            'CheckScope' => CheckScope::class,
            'permission.scope' => \App\Http\Middleware\CheckPermissionAndScope::class,
            'auto.logout' => AutoLogoutInactiveSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
