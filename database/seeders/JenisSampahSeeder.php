<?php

namespace Database\Seeders;

use App\Models\JenisSampah;
use Illuminate\Database\Seeder;

class JenisSampahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_jenis' => 'Kardus Bekas', 'kategori' => 'Kertas', 'satuan' => 'Kg', 'harga_per_kg' => 2500],
            ['nama_jenis' => 'Kertas HVS / Buku', 'kategori' => 'Kertas', 'satuan' => 'Kg', 'harga_per_kg' => 3000],
            ['nama_jenis' => 'Botol Plastik PET Bersih', 'kategori' => 'Plastik', 'satuan' => 'Kg', 'harga_per_kg' => 4000],
            ['nama_jenis' => 'Kaleng Aluminium', 'kategori' => 'Logam', 'satuan' => 'Kg', 'harga_per_kg' => 12000],
        ];

        foreach ($data as $item) {
            JenisSampah::firstOrCreate(['nama_jenis' => $item['nama_jenis']], $item);
        }
    }
}