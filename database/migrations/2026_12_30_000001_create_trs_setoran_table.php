<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trs_setoran', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->unsignedBigInteger('id_nasabah');
            $table->unsignedBigInteger('jenis_sampah_id');
            $table->decimal('berat', 10, 2);
            $table->integer('harga_per_kg');
            $table->integer('subtotal');
            $table->integer('bonus_berat')->default(0);
            $table->integer('subsidi_mahasiswa')->default(0);
            $table->integer('bonus')->default(0);
            $table->integer('total_masuk');
            $table->string('keterangan')->nullable();
            $table->timestamps();

            $table->foreign('id_nasabah')
                ->references('id_nasabah')
                ->on('profil_nasabah')
                ->onDelete('cascade');

            $table->foreign('jenis_sampah_id')
                ->references('id')
                ->on('mst_jenis_sampah')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trs_setoran');
    }
};
