<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckUserType;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\ErpWebhookMiddleware;
use App\Http\Middleware\ValidateErpWebhookSignature;
use App\Http\Middleware\VerifySyncApiKey;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'usertype' => CheckUserType::class,
            'api.key' => ApiKeyMiddleware::class,
            'erp.webhook' => ErpWebhookMiddleware::class,
            'webhook.signature' => ValidateErpWebhookSignature::class,
            'sync.api.key' => VerifySyncApiKey::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
