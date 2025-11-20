<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Services\Contracts\RoleServiceInterface;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function getAllRoles(RoleServiceInterface $roleService)
    {
        $rolesALl = $roleService->getAllRoles();
        return ApiResponse::success($rolesALl,"success");
    }
}
