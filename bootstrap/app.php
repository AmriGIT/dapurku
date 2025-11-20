<?php

use App\Http\Middleware\ForceJson;
use App\Http\Middleware\JwtMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use function Illuminate\Log\log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        // web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        // commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'force.json' => ForceJson::class,
            'role' => RoleMiddleware::class,
            'auth.jwt' => JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (Throwable $e) {
            // LOG KE TERMINAL (via stderr) + FILE
            \Log::channel('stderr')->error('API ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Juga log ke file (single)
            \Log::error($e);
        });
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->expectsJson() || str_starts_with($request->path(), 'api/')) {
                // Exception khusus
                switch (true) {
                    case $e instanceof \Illuminate\Auth\AuthenticationException:
                        $status = 401;
                        $message = 'Unauthenticated';
                        break;
                    case $e instanceof \Illuminate\Validation\ValidationException:
                        $status = 422;
                        $message = 'Validation failed';
                        $errors = $e->errors();
                        return response()->json(['status' => 'error', 'message' => $message, 'errors' => $errors], $status);
                    case $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException:
                        $status = 404;
                        $message = 'Resource not found';
                        break;
                    default:
                        $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
                        $message = $e->getMessage() ?: 'Internal Server Error';
                        break;
                }
                return response()->json(['status' => $status, 'message' => $message], $status);
                log($message);
            }

            // Default Laravel HTML
            return null;
        });
    })
    ->create();
