<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Spatie\FlareClient\Api;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Facades\JWTAuth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        try {
            // SIMPAN USER KE VARIABEL
            $user = JWTAuth::parseToken()->authenticate();

            // Jika tidak ada user
            if (!$user) {
                return ApiResponse::error('User not found', null, 401);
            }
        } catch (Exception $e) {
            if ($e instanceof TokenInvalidException) {
                return ApiResponse::error('Token is Invalid', null, 401);
            } elseif ($e instanceof TokenExpiredException) {
                return ApiResponse::error('Token is Expired', null, 401);
            } else {
                return ApiResponse::error('Authorization Token not found', null, 401);
            }
        }
        $userRoles = $user->roles->pluck('name')->toArray();
        if (!empty($roles) && empty(array_intersect($roles, $userRoles))) {
            return ApiResponse::error('Forbidden', null, 403);
        }

        return $next($request);
    }
}
