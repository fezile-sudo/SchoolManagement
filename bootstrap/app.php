<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })

->withExceptions(function (Exceptions $exceptions): void {

    // Return JSON responses for API requests
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) =>
            $request->is('api/*') || $request->expectsJson(),
    );

    // Handle 404 errors centrally
    $exceptions->render(function (
        \Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e,
        Request $request
    ) {
        if ($request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'The requested resource was not found.',
                'status' => 404
            ], 404);
        }
    });

    // Handle validation errors centrally
    $exceptions->render(function (
        ValidationException $e,
        Request $request
    ) {
        if ($request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'status' => 422,
                'errors' => $e->errors()
            ], 422);
        }
    });

    
$exceptions->render(function (
    Throwable $e,
    Request $request
) {

    // Only handle API requests
    if (! $request->is('api/*')) {
        return null;
    }

    // Preserve validation exceptions
    if ($e instanceof ValidationException) {
        return null;
    }

    // Preserve missing model exceptions
    if ($e instanceof ModelNotFoundException) {
        return null;
    }

    // Preserve other HTTP exceptions
    if ($e instanceof HttpExceptionInterface) {
        return null;
    }

    // Handle unexpected errors
    return response()->json([
        'success' => false,
        'message' => 'An unexpected server error occurred.',
        'status' => 500,
    ], 500);

});


})->create();

