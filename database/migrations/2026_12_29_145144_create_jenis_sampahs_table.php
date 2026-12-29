<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mst_jenis_sampah', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis');
            $table->string('kategori'); // Kertas, Plastik, Logam, dll
            $table->string('satuan')->default('Kg');
            $table->integer('harga_per_kg');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mst_jenis_sampah');
    }
};