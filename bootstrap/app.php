<?php

use App\Http\Responses\ApiJson;
use App\Models\Issue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, Request $request) {
            $modelException = $e instanceof ModelNotFoundException
                ? $e
                : ($e instanceof NotFoundHttpException && $e->getPrevious() instanceof ModelNotFoundException
                    ? $e->getPrevious()
                    : null);

            if (! $modelException instanceof ModelNotFoundException) {
                return null;
            }

            if (! $request->expectsJson() && ! str_starts_with($request->path(), 'api/')) {
                return null;
            }

            if ($modelException->getModel() === Issue::class) {
                return ApiJson::notFound('Issue not found.');
            }

            return ApiJson::notFound();
        });
    })->create();
