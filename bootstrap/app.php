<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/shopify.php',
            __DIR__.'/../routes/webhook.php',
            __DIR__.'/../routes/appui.php',
        ],
        api: __DIR__.'/../routes/api.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'verify.shopify.hmac' => \App\Http\Middleware\VerifyShopifyHmac::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'webhooks/*',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
