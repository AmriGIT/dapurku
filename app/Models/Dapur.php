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
        'foto',
        'nik',
        'alamat',
        'foto_ktp',
        'foto_dapur',
    ];

    public function dapurUser()
    {
        return $this->hasOne(Dapur::class);
    }
}
