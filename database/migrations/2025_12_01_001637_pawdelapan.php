<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
    {
        Schema::create('praktikums', function (Blueprint $table) {
            $table->id();
            
            // --- Kolom Lama (Data Mahasiswa) ---
            $table->string('nama');
            $table->string('nbi')->nullable(); // Nullable agar tidak error
            $table->string('kelas')->nullable();
            $table->string('praktikum')->nullable();
            $table->string('sesi')->nullable();
            
            // --- Kolom Baru (Data Tiket Bromo) ---
            $table->string('hp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('bank')->nullable();
            $table->string('jenis_tiket')->nullable();
            $table->integer('harga')->nullable();
            $table->string('status')->default('Belum Bayar');
            $table->string('bukti_bayar')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('praktikums');
    }
};