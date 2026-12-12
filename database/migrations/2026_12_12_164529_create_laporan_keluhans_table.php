<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_keluhans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->constrained('laporans')->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('id_pengguna')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->string('kategori_kondisi', 255);
            $table->string('sisi_jalan', 30)->nullable();
            $table->string('patokan_lokasi', 255)->nullable();
            $table->text('keterangan');
            $table->string('foto_bukti', 255)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('akurasi_gps', 8, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_keluhans');
    }
};
