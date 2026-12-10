<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Trust Render reverse proxy in production
        if (app()->environment('production')) {
            $middleware->trustProxies(at: '*');
        }

        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'verified.contacts' => \App\Http\Middleware\EnsureContactMethodsVerified::class,
        ]);

        // ALLOW RAZORPAY CALLBACK PAYLOADS PASSTHROUGH
        $middleware->validateCsrfTokens(except: [
            'checkout/verify-payment'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
