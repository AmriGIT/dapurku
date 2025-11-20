<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dapur extends Model
{
    protected $table = 'dapurs';
    protected $fillable = [
        'user_id',
        'nomor_register',
        'lokasi',
        'kepala_dapur',
        'foto'
    ];

    public function dapurUser()
    {
        return $this->hasOne(Dapur::class);
    }
}
