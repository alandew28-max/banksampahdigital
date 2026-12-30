<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profil_nasabah', function (Blueprint $table) {
            $table->id('id_nasabah');
            $table->string('nama_nasabah', 100);
            $table->string('alamat', 255)->default('-');
            $table->string('no_hp', 15)->default('-');
            $table->enum('status_nasabah', ['Mahasiswa', 'Umum'])->default('Mahasiswa');
            $table->decimal('total_saldo', 15, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_nasabah');
    }
};
