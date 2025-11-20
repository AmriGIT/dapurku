<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleSubtype extends Model
{
    protected $fillable = ['subtype', 'role_id'];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
