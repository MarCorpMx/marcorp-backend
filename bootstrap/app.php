<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

use App\Exceptions\PlanLimitException;

use App\Http\Middleware\CheckFeature;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Mantienes tu CORS
        $middleware->append(\Illuminate\Http\Middleware\HandleCors::class);

        $middleware->alias([

            'organization' => \App\Http\Middleware\ResolveOrganization::class,
            'branch' => \App\Http\Middleware\ResolveBranch::class,
            'subsystem' => \App\Http\Middleware\ResolveSubsystem::class,

            'feature' => CheckFeature::class,
        ]);


        // IMPORTANTE: Esto es lo que necesita Sanctum
        //$middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (
            PlanLimitException $e
        ) {

            return response()->json([

                'message' => $e->getMessage(),

                'feature' => $e->feature,

            ], 403);
        });
    })->create();
