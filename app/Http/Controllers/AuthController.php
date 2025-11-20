<?php

namespace App\Http\Controllers;

use App\DTO\UserDTO;
use App\Helpers\ApiResponse;
use App\Mail\VerificationCodeMail;
use App\Models\Role;
use App\Models\User;
use App\Models\UserVerificationCode;
use App\Services\RegisterService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    protected $registerService;

    public function __construct(RegisterService $registerService)
    {
        $this->registerService = $registerService;
    }

    // Register
    public function register(Request $request)
    {
        try {
            $result = $this->registerService->register($request->all());
            return ApiResponse::success($result, 'User registered successfully', 201);
        } catch (ValidationException $e) {
            return ApiResponse::error('Validation failed', $e->errors(), 400);
        } catch (Exception $e) {
            return ApiResponse::error('Internal Server Error', $e->getMessage(), 500);
        }
    }

    public function verifyEmail(Request $request, RegisterService $registerService)
    {
        $result = $registerService->verifyEmail($request->only(['email', 'code']));
        return $result;
    }

    public function resendVerificationCode(Request $request, RegisterService $registerService)
    {
        $result = $registerService->resendVerificationCode($request->only(['email']));
        return $result;
    }


    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $user = User::where('email', $credentials['email'])->first();

        if (!$user->is_verified) {
            return ApiResponse::error('Please verify your email first', null, 403);
        }

        if (!$token = JWTAuth::attempt($credentials)) {
            return ApiResponse::error('Invalid credentials', null, 401);
        }

        $userRoles = $user->roles->pluck('name');


        return ApiResponse::success([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60,
            'user' => (new UserDTO($user))->toArray(),
        ], 'Login successful');
    }

    public function me(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return ApiResponse::error('User not found', null, 404);
        }

        $userDTO = new UserDTO($user);

        return ApiResponse::success([
            'user' => $userDTO->toArray()
        ], 'User profile fetched successfully');
    }

    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return ApiResponse::success(null, 'Logged out successfully');
        } catch (JWTException $e) {
            return ApiResponse::error('Failed to logout, token invalid or missing', null, 500);
        } catch (Exception $e) {
            return ApiResponse::error('Internal Server Error', $e->getMessage(), 500);
        }
    }
}
