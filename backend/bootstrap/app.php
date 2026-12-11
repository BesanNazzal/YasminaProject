<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'manager' => \App\Http\Middleware\checkRole::class,
        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(function (Request $request, \Throwable $e) {
            return $request->is('api/*') || $request->expectsJson();
        });

        $exceptions->render(function (\Throwable $e, Request $request) {

            if (!$request->is('api/*')) {
                return null;
            }

            $status = 500;
            $message = 'Something went wrong.';
            $errors = [];

            if ($e instanceof ValidationException) {

                $status = 422;
                $message = 'Validation failed.';
                $errors = $e->errors();

            } elseif ($e instanceof AuthenticationException) {

                $status = 401;
                $message = 'Unauthenticated.';

            } elseif ($e instanceof HttpExceptionInterface) {

                $status = $e->getStatusCode();

                if ($status == 401) {

                    $message = $e->getMessage() ?: 'Unauthenticated.';

                } elseif ($status == 403) {

                    $message = 'Access denied.';

                } elseif ($status == 404) {

                    $message = 'Resource not found.';

                } elseif ($status == 502 || $status == 503) {

                    $message = $e->getMessage();

                } elseif ($status < 500) {

                    $message = 'Request failed.';
                }
            }

            return response()->json([
                'message' => $message,
                'errors' => (object) $errors,
            ], $status);

        });

    })

    ->create();