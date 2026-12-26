<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilNasabah extends Model
{
    protected $table = 'profil_nasabah';
    protected $primaryKey = 'id_nasabah';
    public $timestamps = false;

    protected $fillable = [
        'nama_nasabah',
        'alamat',
        'no_hp',
        'status_nasabah',
        'total_saldo',
    ];
}
