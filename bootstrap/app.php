<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn() => route('admin.login'));
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Laravel skips "password" when flashing old input. Re-flash the full
        // input so Add/Edit Student modals can prefill the password again.
        $exceptions->render(function (ValidationException $exception, Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            $errorBag = $request->input('_error_bag');

            return redirect($exception->redirectTo ?? url()->previous())
                ->withInput($request->input())
                ->withErrors(
                    $exception->errors(),
                    is_string($errorBag) ? $errorBag : $exception->errorBag,
                );
        });
    })->create();
