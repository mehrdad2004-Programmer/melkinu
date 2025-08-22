<?php

use App\Http\Middleware\DeleteSailing;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RegisterSailing;
use App\Http\Middleware\ReferSailing;
use App\Http\Middleware\ReadSailing;
use App\Http\Middleware\UpdateSailing;
use App\Http\Middleware\ReadOfficer;
use App\Http\Middleware\UpdateOfficer;
use App\Http\Middleware\DeleteOfficer;
use App\Http\Middleware\RegisterOfficer;
use App\Http\Middleware\RegisterShopping;
use App\Http\Middleware\DeleteShopping;
use App\Http\Middleware\UpdateShopping;
use App\Http\Middleware\ReadShopping;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            "sailing.delete" => DeleteSailing::class,
            "sailing.register" => RegisterSailing::class,
            "sailing.read" => ReadSailing::class,
            "sailing.update" => UpdateSailing::class,
            "sailing.refer" => ReferSailing::class,
            "officer.register" => RegisterOfficer::class,
            "officer.read" => ReadOfficer::class,
            "officer.update" => UpdateOfficer::class,
            "officer.delete" => DeleteOfficer::class,
            "shopping.register" => RegisterShopping::class,
            "shopping.read" => ReadShopping::class,
            "shopping.delete" => DeleteShopping::class,
            "shopping.update" => UpdateShopping::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
