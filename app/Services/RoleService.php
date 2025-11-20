<?php
namespace App\Services;

use App\DTO\RoleDTO;
use App\Models\Role;
use App\Services\Contracts\RoleServiceInterface;

class RoleService implements RoleServiceInterface
{
    // Service related to user registration and email verification can be implemented here.
    public function getAllRoles():array
    {
        // TODO: Implement getAllRoles() method.
        $roles = Role::with('subtypes:id,role_id,subtype')->get(['id', 'name']);
//        return (new RoleDTO($roles))->toArray();
        return $roles
            ->filter(fn($r)=>in_array( $r->name,['supplier','dapur']))
            ->map(fn($r) => (new RoleDTO($r))->toArray())->toArray();
    }

    public function getRoleById($id)
    {
        // TODO: Implement getRoleById() method.
    }

    public function createRole(array $data)
    {
        // TODO: Implement createRole() method.
    }

    public function updateRole($id, array $data)
    {
        // TODO: Implement updateRole() method.
    }

    public function deleteRole($id)
    {
        // TODO: Implement deleteRole() method.
    }
}
