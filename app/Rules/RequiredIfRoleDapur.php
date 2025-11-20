<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Role;
use App\Models\RoleSubtype;

class RequiredIfRoleDapur implements ValidationRule
{
    protected $dapurRoles = ['kepala_dapur', 'gudang', 'admin_dapur'];
    
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $roles = request()->input('roles', []);

        // Cek apakah ada role dapur di array roles
        $hasDapurRole = is_array($roles) && count(array_intersect($roles, $this->dapurRoles)) > 0;

        if ($hasDapurRole && empty(trim($value ?? ''))) {
            $fail('Nomor Register wajib diisi untuk staff dapur (Kepala Dapur / Gudang / Admin Dapur).');
        }
    }
}
