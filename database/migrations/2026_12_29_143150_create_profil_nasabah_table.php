<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_nasabah', function (Blueprint $table) {
            $table->id('id_nasabah');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('nama_nasabah');
            $table->text('alamat')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('status_nasabah')->nullable();
            $table->decimal('total_saldo', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_nasabah');
    }
};
