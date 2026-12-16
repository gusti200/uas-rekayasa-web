<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tanaman', function (Blueprint $table) {
            $table->id();                                  // ID Tanaman
            $table->string('gambar')->nullable();          // Gambar
            $table->string('nama_tanaman');                // Nama Tanaman
            $table->string('jenis');                       // Jenis
            $table->unsignedInteger('umur');               // Umur (bulan)
            $table->string('lokasi_penanaman');            // Lokasi Penanaman
            $table->string('jenis_perawatan');             // Jenis Perawatan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanaman');
    }
};
