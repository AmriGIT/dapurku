<?php

namespace App\DTO;

use App\Models\User;

class UserDTO
{
    public ?string $id;
    public ?string $name;
    public ?string $email;
    public ?string $phone;
    public ?array $roles;
    public ?array $subtypes = null;

    public function __construct(User $user)
    {
        $this->id = (string)$user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->roles = $user->roles?->pluck('name')->toArray() ?? [];

        $subtypeName = $user->roleSubtypes->pluck('subtype')->first();

        $this->subtypes = [
            'type' => $subtypeName,
        ];

        if ($user->dapur) {
            $this->subtypes += [
                'nomor_register' => $user->dapur->nomor_register,
                'lokasi'         => $user->dapur->lokasi,
                'kepala_dapur'   => $user->dapur->kepala_dapur,
                'foto'           => $user->dapur->foto,
                'foto_url'       => $user->dapur->foto_url ?? asset('images/default-dapur.jpg'),
            ];
        } else if ($user->supplierCompanyDetail) {
            $this->subtypes += ['nib' =>$user->supplierCompanyDetail->nib];
        }
    }

    public function toArray(): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'roles' => $this->roles,
            'subtypes' => $this->subtypes,
        ];
    }
}
