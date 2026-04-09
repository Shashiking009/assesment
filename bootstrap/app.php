<?php

use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Application;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php')
    ->withMiddleware(function ($middleware): void {
        $middleware->alias(['role' => EnsureRole::class]);
    })
    ->create();
