<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserVerificationCode extends Model
{
    protected $fillable = [
        'user_id',
        'code',
        'expires_at',
        'verified_at'
    ];

    protected $dates = ['expires_at', 'verified_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
