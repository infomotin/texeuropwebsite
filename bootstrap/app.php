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
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
            'permission' => \App\Http\Middleware\AuthorizePermission::class,
            'detect.language' => \App\Http\Middleware\DetectLanguage::class,
            'security.guard' => \App\Http\Middleware\SecurityGuard::class,
            'security.headers' => \App\Http\Middleware\SecurityHeaders::class,
            'honeypot' => \App\Http\Middleware\HoneypotGuard::class,
            'throttle' => \App\Http\Middleware\LocalBypassThrottle::class,
            'log.visitor' => \App\Http\Middleware\LogVisitor::class,
            'block.ip' => \App\Http\Middleware\BlockIp::class,
        ]);
        $middleware->web(append: [
            \App\Http\Middleware\DetectLanguage::class,
            \App\Http\Middleware\RequestLogger::class,
            \App\Http\Middleware\SecurityGuard::class,
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\CspGuard::class,
            \App\Http\Middleware\LogVisitor::class,
            \App\Http\Middleware\BlockIp::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
