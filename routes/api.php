<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['force.json'])->group(function() {

    Route::post('/register', [AuthController::class,'register']);
    Route::post('/login', [AuthController::class,'login']);
    Route::get('/verify-email', [AuthController::class,'verifyEmail']);
    Route::post('/resend-verification-code', [AuthController::class,'resendVerificationCode']);
    Route::get('/roles',[RoleController::class,'getAllRoles']);

    Route::middleware(['auth.jwt'])->group(function() {
        Route::post('/logout',[AuthController::class,'logout']);
        Route::get('/me',[AuthController::class,'me']);

        // Route admin
        Route::middleware(['role:admin'])->group(function() {
            Route::get('/admin-only', function() { return ['status'=>'success','message'=>'Hello Admin']; });
        });
    });
});
