<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    protected $table = 'mst_jenis_sampah';

    protected $fillable = [
        'nama_jenis',
        'kategori',
        'satuan',
        'harga_per_kg',
    ];
}