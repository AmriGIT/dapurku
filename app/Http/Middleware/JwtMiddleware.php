<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     * Pastikan request punya token valid JWT.
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (TokenInvalidException $e) {
            return ApiResponse::error('Token is Invalid', null, 401);
        } catch (TokenExpiredException $e) {
            return ApiResponse::error('Token is Expired', null, 401);
        } catch (\Exception $e) {
            return ApiResponse::error('Authorization Token not found', null, 401);
        }

        return $next($request);
    }
}
