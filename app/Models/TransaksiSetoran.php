<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiSetoran extends Model
{
    protected $table = 'trs_setoran';

    protected $fillable = [
        'tanggal',
        'id_nasabah',
        'jenis_sampah_id',
        'berat',
        'harga_per_kg',
        'subtotal',
        'bonus_berat',
        'subsidi_mahasiswa',
        'bonus',
        'total_masuk',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'berat' => 'decimal:2',
        ];
    }

    public function nasabah()
    {
        return $this->belongsTo(ProfilNasabah::class, 'id_nasabah', 'id_nasabah');
    }

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id', 'id');
    }
}
