<?php

namespace App\Exceptions;

use App\Helpers\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;
use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

class Handler extends ExceptionHandler
{
    /**
     * Tentukan exception yang tidak perlu dilaporkan
     */
    protected $dontReport = [];

    /**
     * Tentukan input yang tidak disertakan dalam validasi
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Render exception ke response JSON API
     */
    public function render($request, Throwable $e)
    {
        // Jika request dari API, kirim JSON, bukan HTML
        if ($request->expectsJson() || $request->is('api/*')) {

            // ⚙️ Khusus error route tidak ditemukan
            if ($e instanceof RouteNotFoundException) {
                return ApiResponse::error('Route not found or unauthorized.', null, 404);
            }

            // ⚙️ Khusus error 404 biasa
            if ($e instanceof NotFoundHttpException) {
                return ApiResponse::error('Endpoint not found.', null, 404);
            }

            // ⚙️ Error autentikasi JWT
            if ($e instanceof AuthenticationException) {
                return ApiResponse::error('Unauthenticated.', null, 401);
            }

            // ⚙️ Error validasi
            if ($e instanceof ValidationException) {
                return ApiResponse::error('Validation failed.', $e->errors(), 422);
            }

            // ⚙️ Error model tidak ditemukan
            if ($e instanceof ModelNotFoundException) {
                return ApiResponse::error('Data not found.', null, 404);
            }

            // ⚙️ Jika sudah berbentuk HttpResponseException (misal custom response)
            if ($e instanceof HttpResponseException) {
                return $e->getResponse();
            }

            if ($e instanceof MethodNotAllowedHttpException) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Method not allowed',
                    'allowed_methods' => $e->getHeaders()['Allow'] ?? [],
                ], 405);
            }

            // ⚙️ Default 500 Internal Server Error
            return ApiResponse::error(
                $e->getMessage() ?: 'Internal Server Error',
                null,
                500
            );
        }

    
        return parent::render($request, $e);
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        return ApiResponse::error('Unauthenticated.', null, 401);
    }
}
