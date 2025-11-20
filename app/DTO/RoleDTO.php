<?php
namespace App\DTO;

use App\Models\Role;

class RoleDTO
{
    public ?string $roleName;
    public ?array $subtypes = [];

    public function __construct(Role $role)
    {
        $this->roleName = $role->name;
        $this->subtypes = $role->subtypes->pluck('subtype')->toArray();
    }

    public function toArray():array
    {
        return [
            'roleName' => $this->roleName,
            'subtypes'=>$this->subtypes,
        ];
    }
}
