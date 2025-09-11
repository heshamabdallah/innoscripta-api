<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            if ($request->is('api/*')) {
                return true;
            }

            return $request->expectsJson();
        });

        $exceptions->render(fn(NotFoundHttpException|RouteNotFoundException $e) => response()->json([
            'message' => 'The endpoint you are looking for is not found.',
        ], 404));

        $exceptions->render(fn(MethodNotAllowedHttpException $e, Request $request) => response()->json([
            'message' => sprintf(
                'The used %s method is not allowed for this endpoint',
                $request->getMethod(),
            ),
        ], 404));

        // Recommended to have a fallback for unexpected errors specially in production
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*') && ! config('app.debug')) {
                return response()->json([
                    'message' => 'There was an unexpected error, please try again later.',
                ], 500);
            }
        });
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('news:fetch')->daily();
    })
    ->create();
